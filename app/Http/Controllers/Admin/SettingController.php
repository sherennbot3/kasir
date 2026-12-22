<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'values' => [
                'store_name'     => Setting::get('store_name', config('app.name')),
                'store_address'  => Setting::get('store_address', ''),
                'store_phone'    => Setting::get('store_phone', ''),
                'receipt_footer' => Setting::get('receipt_footer', 'Terima kasih atas kunjungan Anda'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'store_name'     => ['required', 'string', 'max:100'],
            'store_address'  => ['nullable', 'string', 'max:255'],
            'store_phone'    => ['nullable', 'string', 'max:30'],
            'receipt_footer' => ['nullable', 'string', 'max:200'],
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value ?? '');
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan toko disimpan. Struk berikutnya memakai data ini.');
    }
}
