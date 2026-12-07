<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'in:Dipinjam,Dikembalikan'
            ],
            'tanggal_kembali' => [
                'required_if:status,Dikembalikan',
                'nullable',
                'date'
            ],
        ];
    }
}