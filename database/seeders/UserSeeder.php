<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // PENTING: ganti password ini sebelum aplikasi dipakai sungguhan.
        $accounts = [
            ['name' => 'Administrator', 'email' => 'admin@toko.test', 'password' => 'Admin#12345', 'role' => 'admin'],
            ['name' => 'Kasir 1',       'email' => 'kasir@toko.test', 'password' => 'Kasir#12345', 'role' => 'kasir'],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);

            // forceFill: kolom role dan is_active tidak ada di $fillable bawaan User
            $user->forceFill([
                'name'              => $account['name'],
                'password'          => Hash::make($account['password']),
                'role'              => $account['role'],
                'is_active'         => true,
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
