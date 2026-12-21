<?php

namespace App\Http\Requests;

use App\Models\Loan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreLoanRequest extends FormRequest
{
    public const MAKS_PINJAMAN_AKTIF = 3;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_id'  => ['required', 'exists:members,id'],
            'book_ids'   => ['required', 'array', 'min:1', 'max:3'],
            'book_ids.*' => ['integer', 'distinct', 'exists:books,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'book_ids.required' => 'Pilih minimal satu buku.',
            'book_ids.min'      => 'Pilih minimal satu buku.',
            'book_ids.max'      => 'Maksimal 3 buku per peminjaman.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $aktif = Loan::where('member_id', $this->member_id)
                    ->where('status', 'dipinjam')
                    ->count();

                if ($aktif >= self::MAKS_PINJAMAN_AKTIF) {
                    $validator->errors()->add(
                        'member_id',
                        'Anggota sudah memiliki '.self::MAKS_PINJAMAN_AKTIF.' peminjaman aktif.'
                    );
                }
            },
        ];
    }
}