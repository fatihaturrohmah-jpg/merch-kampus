<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('products', 'name')->ignore($productId),
            ],
            'category'    => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'price'       => ['required', 'integer', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Nama produk wajib diisi.',
            'name.unique'       => 'Nama produk sudah terdaftar, silakan gunakan nama lain.',
            'name.max'          => 'Nama produk maksimal 120 karakter.',
            'category.required' => 'Kategori produk wajib dipilih.',
            'category.in'       => 'Kategori yang dipilih tidak valid.',
            'price.required'    => 'Harga produk wajib diisi.',
            'price.integer'     => 'Harga produk harus berupa angka bulat.',
            'price.min'         => 'Harga produk minimal Rp 0 (tidak boleh negatif).',
            'stock.required'    => 'Jumlah stok wajib diisi.',
            'stock.integer'     => 'Jumlah stok harus berupa angka bulat.',
            'stock.min'         => 'Jumlah stok minimal 0 (tidak boleh negatif).',
        ];
    }
}