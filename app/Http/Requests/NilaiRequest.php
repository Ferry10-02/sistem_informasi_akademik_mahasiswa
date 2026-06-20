<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NilaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mahasiswa_id' => ['required', 'exists:mahasiswa,id'],
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'nilai' => ['required', 'numeric', 'between:0,100'],
        ];
    }
}
