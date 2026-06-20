<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $mataKuliahs = [
            [
                'kode_mk' => 'IF101',
                'nama_mk' => 'Pemrograman Dasar',
                'sks' => 3,
                'semester' => 1,
            ],
            [
                'kode_mk' => 'IF102',
                'nama_mk' => 'Basis Data',
                'sks' => 3,
                'semester' => 2,
            ],
            [
                'kode_mk' => 'SI201',
                'nama_mk' => 'Analisis Sistem',
                'sks' => 3,
                'semester' => 3,
            ],
        ];

        foreach ($mataKuliahs as $mataKuliah) {
            MataKuliah::updateOrCreate(['kode_mk' => $mataKuliah['kode_mk']], $mataKuliah);
        }
    }
}
