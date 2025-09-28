<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaleRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ];
    }

    public function messages()
    {
        return [
            'customer_id.required' => 'Pelanggan harus dipilih',
            'customer_id.exists' => 'Pelanggan tidak ditemukan',
            'sale_date.required' => 'Tanggal penjualan harus diisi',
            'sale_date.date' => 'Format tanggal tidak valid',
            'products.required' => 'Produk harus dipilih',
            'products.min' => 'Minimal satu produk harus dipilih',
            'products.*.product_id.required' => 'Produk harus dipilih',
            'products.*.product_id.exists' => 'Produk tidak ditemukan',
            'products.*.quantity.required' => 'Jumlah produk harus diisi',
            'products.*.quantity.integer' => 'Jumlah produk harus berupa angka',
            'products.*.quantity.min' => 'Jumlah produk minimal 1',
        ];
    }
}