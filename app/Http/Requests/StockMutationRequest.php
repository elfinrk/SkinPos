<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockMutationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'sku' => ['required', 'string', 'exists:items,sku'],
            'type' => ['required', 'string', Rule::in(['masuk', 'keluar', 'opname'])],
            'qty' => ['required_unless:type,opname', 'nullable', 'integer', 'min:1'],
            'physical_stock' => ['required_if:type,opname', 'nullable', 'integer', 'min:0'],
            'reason' => ['nullable', 'string', 'max:255'],
            'supplier_name' => ['nullable', 'string', 'max:100'],
            'exp_date' => ['nullable', 'string', 'max:20'],
            'user_name' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'sku.required' => 'Item produk wajib dipilih.',
            'sku.exists' => 'SKU produk tidak ditemukan.',
            'qty.required_unless' => 'Jumlah produk wajib diisi.',
            'qty.min' => 'Jumlah minimal 1 unit.',
            'physical_stock.required_if' => 'Stok fisik aktual wajib diisi untuk Stok Opname.',
        ];
    }
}
