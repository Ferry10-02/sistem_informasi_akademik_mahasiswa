<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mahasiswaId = $this->route('mahasiswa')?->id;
        $currentEmail = $this->route('mahasiswa')?->email;

        return [
            'nim' => ['required', 'string', 'max:20', Rule::unique('mahasiswa', 'nim')->ignore($mahasiswaId)],
            'nama' => ['required', 'string', 'max:255'],
            'jurusan' => ['required', 'string', 'max:255'],
            'angkatan' => ['required', 'string', 'max:10'],
            'alamat' => ['nullable', 'string'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('mahasiswa', 'email')->ignore($mahasiswaId),
                Rule::unique('users', 'email')->ignore($currentEmail, 'email'),
            ],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }
}
