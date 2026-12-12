<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'existing_order_number' => ['nullable', 'string', 'exists:orders,order_number'],
            'status' => ['nullable', 'string', Rule::in(['completed', 'pending'])],
            'bill_label' => ['nullable', 'string', 'max:100'],
            'therapist_name' => ['nullable', 'string', 'max:100'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'string', 'exists:items,sku'],
            'items.*.name' => ['required', 'string'],
            'items.*.price' => ['required', 'integer', 'min:0'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.variant' => ['nullable', 'string'],
            'items.*.note' => ['nullable', 'string', 'max:255'],
            'member_phone' => ['nullable', 'string', 'exists:members,phone'],
            'voucher_code' => ['nullable', 'string', 'exists:promotions,code'],
            'manual_discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'manual_discount_amount' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['nullable', 'string', Rule::in(['Cash', 'QRIS', 'Debit', 'Lainnya', 'Split'])],
            'payments' => ['nullable', 'array'],
            'payments.*.method' => ['required_with:payments', 'string', Rule::in(['Cash', 'QRIS', 'Debit', 'Lainnya'])],
            'payments.*.amount' => ['required_with:payments', 'integer', 'min:1'],
            'amount_paid' => ['nullable', 'integer', 'min:0'],
            'cashier_name' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang tidak boleh kosong.',
            'items.min' => 'Minimal harus ada 1 item di keranjang.',
            'items.*.id.exists' => 'Item produk tidak ditemukan di inventaris.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ];
    }
}
