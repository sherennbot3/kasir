<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('unit', [
            'name' => ['required', 'string', 'max:50', Rule::unique('units', 'name')],
        ]);

        Unit::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Satuan ditambahkan.');
    }

    public function update(Request $request, Unit $unit): RedirectResponse
    {
        $data = $request->validateWithBag('unit', [
            'name' => ['required', 'string', 'max:50', Rule::unique('units', 'name')->ignore($unit)],
        ]);

        $unit->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Satuan diperbarui.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        $used = $unit->products()->withTrashed()->count();

        if ($used > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', "Satuan \"{$unit->name}\" masih dipakai {$used} produk, jadi tidak bisa dihapus.");
        }

        $unit->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Satuan dihapus.');
    }
}
