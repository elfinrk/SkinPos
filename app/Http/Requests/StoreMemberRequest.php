<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', 'min:10', 'max:20', 'unique:members,phone'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'dob' => ['required', 'date'],
            'discount' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.min' => 'Nomor HP minimal 10 digit.',
            'phone.unique' => 'Nomor HP sudah terdaftar sebagai Anggota VIP.',
            'name.required' => 'Nama Anggota wajib diisi.',
            'dob.required' => 'Tanggal lahir wajib diisi.',
            'dob.date' => 'Format tanggal lahir tidak valid.',
            'discount.required' => 'Diskon standar wajib diisi.',
        ];
    }
}
