<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockOpnameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware role di route
    }

    public function rules(): array
    {
        return [
            'opname_at' => ['required', 'date'],
            'note'      => ['nullable', 'string', 'max:1000'],
            'counts'    => ['required', 'array'],
            // kunci = id produk, nilai = stok fisik; kosong berarti tidak dihitung
            'counts.*'  => ['nullable', 'numeric', 'min:0', 'max:9999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'counts.required'  => 'Isi stok fisik minimal satu produk.',
            'counts.*.numeric' => 'Stok fisik harus berupa angka.',
            'counts.*.min'     => 'Stok fisik tidak boleh minus.',
            'counts.*.max'     => 'Stok fisik terlalu besar.',
        ];
    }
}
