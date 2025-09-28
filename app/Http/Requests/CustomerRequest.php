<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:15',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Nama pelanggan harus diisi',
            'name.max' => 'Nama pelanggan maksimal 255 karakter',
            'phone.max' => 'Nomor telepon maksimal 15 karakter',
        ];
    }
}