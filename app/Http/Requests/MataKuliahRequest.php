<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MataKuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mataKuliahId = $this->route('mata_kuliah')?->id;

        return [
            'kode_mk' => ['required', 'string', 'max:50', 'unique:mata_kuliahs,kode_mk,' . $mataKuliahId],
            'nama_mk' => ['required', 'string', 'max:255'],
            'sks' => ['required', 'integer', 'between:1,10'],
            'semester' => ['required', 'string', 'max:20'],
        ];
    }
}
