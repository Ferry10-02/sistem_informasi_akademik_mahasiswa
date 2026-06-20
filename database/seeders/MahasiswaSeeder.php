<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswas = [
            [
                'nim' => '2023001',
                'nama' => 'Adi Pratama',
                'jurusan' => 'Teknik Informatika',
                'angkatan' => '2023',
                'alamat' => 'Jl. Merdeka No. 12, Bandung',
                'email' => 'adi.pratama@example.com',
                'no_hp' => '081234567890',
            ],
            [
                'nim' => '2023002',
                'nama' => 'Siti Nurhaliza',
                'jurusan' => 'Sistem Informasi',
                'angkatan' => '2023',
                'alamat' => 'Jl. Mawar No. 8, Jakarta',
                'email' => 'siti.nurhaliza@example.com',
                'no_hp' => '081298765432',
            ],
            [
                'nim' => '2022001',
                'nama' => 'Budi Santoso',
                'jurusan' => 'Teknik Informatika',
                'angkatan' => '2022',
                'alamat' => 'Jl. Melati No. 20, Surabaya',
                'email' => 'budi.santoso@example.com',
                'no_hp' => '081223344556',
            ],
        ];

        foreach ($mahasiswas as $mahasiswa) {
            Mahasiswa::updateOrCreate(['nim' => $mahasiswa['nim']], $mahasiswa);
        }
    }
}
