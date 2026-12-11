<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'sku' => ['required', 'string', 'max:20', 'unique:items,sku'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'type' => ['required', 'string', Rule::in(['Produk', 'Layanan'])],
            'price' => ['required', 'integer', 'min:0'],
            'cost_price' => ['nullable', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'exp' => ['nullable', 'string', 'max:20'],
            'variants' => ['nullable', 'array'],
            'variants.*.name' => ['required_with:variants', 'string', 'max:50'],
            'variants.*.price' => ['required_with:variants', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'sku.required' => 'SKU wajib diisi.',
            'sku.unique' => 'SKU sudah terdaftar.',
            'name.required' => 'Nama item wajib diisi.',
            'price.required' => 'Harga jual wajib diisi.',
            'stock.required' => 'Stok awal wajib diisi.',
        ];
    }
}
