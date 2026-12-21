<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware role
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'judul'       => ['required', 'string', 'max:255'],
            'penulis'     => ['required', 'string', 'max:255'],
            'stok'        => ['required', 'integer', 'min:0'],
        ];
    }
}