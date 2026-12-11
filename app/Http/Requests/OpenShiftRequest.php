<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpenShiftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'cashier_name' => ['required', 'string', 'min:2', 'max:100'],
            'starting_cash' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'cashier_name.required' => 'Nama kasir wajib diisi.',
            'starting_cash.required' => 'Uang kas awal wajib diisi.',
        ];
    }
}
