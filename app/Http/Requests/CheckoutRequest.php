<?php

namespace App\Http\Requests;

use App\Models\Sale;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware role di route
    }

    public function rules(): array
    {
        return [
            // Token unik per keranjang: mencegah transaksi tercatat dua kali jika tombol bayar terkirim ulang
            'client_token'       => ['required', 'string', 'max:64'],
            'items'              => ['required', 'array', 'min:1', 'max:200'],
            'items.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'items.*.qty'        => ['required', 'numeric', 'min:0.001', 'max:99999'],
            'discount'           => ['nullable', 'integer', 'min:0', 'max:999999999'],
            'payment_method'     => ['required', Rule::in(array_keys(Sale::PAYMENT_METHODS))],
            'paid_amount'        => [Rule::requiredIf(fn () => $this->input('payment_method') === 'cash'), 'nullable', 'integer', 'min:0', 'max:9999999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required'                => 'Keranjang masih kosong.',
            'items.min'                     => 'Keranjang masih kosong.',
            'items.*.product_id.exists'     => 'Ada produk yang sudah dihapus. Muat ulang halaman kasir.',
            'items.*.qty.min'               => 'Jumlah barang harus lebih dari 0.',
            'paid_amount.required'          => 'Isi uang yang diterima.',
        ];
    }

    public function attributes(): array
    {
        return [
            'discount'       => 'Diskon',
            'payment_method' => 'Metode pembayaran',
            'paid_amount'    => 'Uang diterima',
        ];
    }
}
