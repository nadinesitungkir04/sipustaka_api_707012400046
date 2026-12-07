<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['sometimes', 'required', 'string', 'max:200'],
            'penulis' => ['sometimes', 'required', 'string', 'max:255'],
            'penerbit' => ['sometimes', 'required', 'string', 'max:255'],
            'tahun_terbit' => ['sometimes', 'required', 'integer', 'min:1901', 'max:' . date('Y')],
            'stok' => ['sometimes', 'required', 'integer', 'min:0'],
            'cover' => [
                'nullable', 'file', 'image',
                'mimes:jpg,jpeg,png',
                'extensions:jpg,jpeg,png',
                'max:2048'
            ],
        ];
    }
}