<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_anggota' => ['required', 'string', 'max:50',
                Rule::unique('members', 'no_anggota')->ignore($this->route('member'))],
            'nama'    => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:20'],
        ];
    }
}