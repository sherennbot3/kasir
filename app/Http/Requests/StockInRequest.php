<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware role di route
    }

    public function rules(): array
    {
        return [
            'received_at'        => ['required', 'date'],
            'supplier_name'      => ['nullable', 'string', 'max:150'],
            'note'               => ['nullable', 'string', 'max:1000'],
            'items'              => ['required', 'array', 'min:1', 'max:200'],
            'items.*.product_id' => ['required', 'distinct', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'items.*.qty'        => ['required', 'numeric', 'min:0.001', 'max:9999999'],
            'items.*.cost_price' => ['required', 'integer', 'min:0', 'max:999999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required'                => 'Tambahkan minimal satu produk.',
            'items.min'                     => 'Tambahkan minimal satu produk.',
            'items.*.product_id.required'   => 'Produk pada baris :position belum dipilih.',
            'items.*.product_id.exists'     => 'Produk pada baris :position tidak ditemukan atau sudah dihapus.',
            'items.*.product_id.distinct'   => 'Produk pada baris :position dipilih lebih dari sekali.',
            'items.*.qty.required'          => 'Jumlah pada baris :position wajib diisi.',
            'items.*.qty.numeric'           => 'Jumlah pada baris :position harus berupa angka.',
            'items.*.qty.min'               => 'Jumlah pada baris :position harus lebih dari 0.',
            'items.*.cost_price.required'   => 'Harga beli pada baris :position wajib diisi.',
            'items.*.cost_price.integer'    => 'Harga beli pada baris :position harus berupa bilangan bulat.',
            'items.*.cost_price.min'        => 'Harga beli pada baris :position tidak boleh minus.',
        ];
    }
}
