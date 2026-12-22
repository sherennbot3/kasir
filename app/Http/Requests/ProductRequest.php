<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware role di route
    }

    public function rules(): array
    {
        $product = $this->route('product');

        $barcode = Rule::unique('products', 'barcode');
        if ($product) {
            $barcode->ignore($product);
        }

        $rules = [
            'category_id'   => ['required', 'exists:categories,id'],
            'unit_id'       => ['required', 'exists:units,id'],
            'barcode'       => ['nullable', 'string', 'max:64', $barcode],
            'name'          => ['required', 'string', 'max:150'],
            'cost_price'    => ['required', 'integer', 'min:0', 'max:999999999'],
            'selling_price' => ['required', 'integer', 'min:0', 'max:999999999'],
            'min_stock'     => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        // Stok awal hanya saat membuat produk. Setelahnya stok berubah lewat Stok Masuk / Opname.
        if ($this->isMethod('post')) {
            $rules['stock'] = ['nullable', 'numeric', 'min:0', 'max:9999999'];
        }

        return $rules;
    }
}
