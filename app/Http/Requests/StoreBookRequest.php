<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1901', 'max:' . date('Y')],
            'stok' => ['required', 'integer', 'min:0'],
            'cover' => [
                'nullable', 'file', 'image',
                'mimes:jpg,jpeg,png',
                'extensions:jpg,jpeg,png',
                'max:2048'
            ],
        ];
    }
}