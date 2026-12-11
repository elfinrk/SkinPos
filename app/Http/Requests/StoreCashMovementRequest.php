<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCashMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::in(['in', 'out'])],
            'amount' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'min:2', 'max:255'],
            'cashier_name' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Jenis mutasi kas wajib dipilih.',
            'amount.required' => 'Nominal kas wajib diisi.',
            'amount.min' => 'Nominal minimal Rp1.',
            'reason.required' => 'Keterangan kas wajib diisi.',
        ];
    }
}
