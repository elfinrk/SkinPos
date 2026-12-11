<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'type' => ['required', 'string', Rule::in(['Discount', 'Package'])],
            'discount_type' => ['nullable', 'string', Rule::in(['percent', 'nominal'])],
            'value' => ['required', 'string', 'max:50'],
            'min_purchase' => ['nullable', 'integer', 'min:0'],
            'valid_until' => ['nullable', 'date'],
            'quota' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kampanye wajib diisi.',
            'type.required' => 'Jenis promosi wajib dipilih.',
            'value.required' => 'Nilai diskon atau potongan wajib diisi.',
        ];
    }
}
