<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->string('q')->toString(), function ($query, $term) {
                $query->where(function ($w) use ($term) {
                    $w->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->when($request->string('role')->toString(), fn ($q, $role) => $q->where('role', $role))
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('is_active', $status === 'active'))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $user = new User();
        $user->role = User::ROLE_KASIR;

        return view('admin.users.create', compact('user'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // forceFill: kolom role dan is_active tidak ada di $fillable bawaan User
        $user = new User();
        $user->forceFill([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'password'          => Hash::make($data['password']),
            'role'              => $data['role'],
            'is_active'         => true,
            'email_verified_at' => now(),
        ])->save();

        return redirect()->route('admin.users.index')->with('success', "Akun {$user->name} dibuat.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $isSelf = $user->is($request->user());

        // Admin tidak bisa mengubah peran akunnya sendiri (mencegah terkunci dari sistem)
        $role = $isSelf ? $user->role : $data['role'];

        if ($this->wouldRemoveLastAdmin($user, $role, $user->isActive())) {
            throw ValidationException::withMessages(['role' => 'Minimal harus ada satu admin aktif.']);
        }

        $attributes = ['name' => $data['name'], 'email' => $data['email'], 'role' => $role];

        $passwordChanged = ! empty($data['password']);
        if ($passwordChanged) {
            $attributes['password'] = Hash::make($data['password']);
        }

        $user->forceFill($attributes)->save();

        // Password diganti admin: paksa perangkat lain milik akun itu masuk ulang
        if ($passwordChanged && ! $isSelf) {
            $this->forgetSessions($user);
        }

        return redirect()->route('admin.users.index')->with('success', "Akun {$user->name} diperbarui.");
    }

    public function toggle(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $activate = ! $user->isActive();

        if (! $activate && $this->wouldRemoveLastAdmin($user, $user->role, false)) {
            return back()->with('error', 'Minimal harus ada satu admin aktif.');
        }

        $user->forceFill(['is_active' => $activate])->save();

        if (! $activate) {
            $this->forgetSessions($user); // langsung keluar dari semua perangkat
        }

        return back()->with('success', $activate ? "Akun {$user->name} diaktifkan." : "Akun {$user->name} dinonaktifkan.");
    }

    /**
     * Apakah perubahan ini membuat sistem tidak punya admin aktif sama sekali?
     */
    private function wouldRemoveLastAdmin(User $user, string $newRole, bool $newActive): bool
    {
        $staysActiveAdmin = $newRole === User::ROLE_ADMIN && $newActive;

        if ($staysActiveAdmin || ! ($user->isAdmin() && $user->isActive())) {
            return false;
        }

        return User::query()
            ->where('role', User::ROLE_ADMIN)
            ->where('is_active', true)
            ->whereKeyNot($user->id)
            ->doesntExist();
    }

    private function forgetSessions(User $user): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
    }
}
