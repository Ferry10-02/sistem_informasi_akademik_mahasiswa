<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use Illuminate\Database\Seeder;

class NilaiSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa1 = Mahasiswa::where('nim', '2023001')->first();
        $mahasiswa2 = Mahasiswa::where('nim', '2023002')->first();
        $mata1 = MataKuliah::where('kode_mk', 'IF101')->first();
        $mata2 = MataKuliah::where('kode_mk', 'IF102')->first();

        if ($mahasiswa1 && $mata1) {
            Nilai::updateOrCreate(
                ['mahasiswa_id' => $mahasiswa1->id, 'mata_kuliah_id' => $mata1->id],
                ['nilai' => 88, 'grade' => 'A']
            );
        }

        if ($mahasiswa1 && $mata2) {
            Nilai::updateOrCreate(
                ['mahasiswa_id' => $mahasiswa1->id, 'mata_kuliah_id' => $mata2->id],
                ['nilai' => 75, 'grade' => 'B']
            );
        }

        if ($mahasiswa2 && $mata1) {
            Nilai::updateOrCreate(
                ['mahasiswa_id' => $mahasiswa2->id, 'mata_kuliah_id' => $mata1->id],
                ['nilai' => 62, 'grade' => 'C']
            );
        }
    }
}
