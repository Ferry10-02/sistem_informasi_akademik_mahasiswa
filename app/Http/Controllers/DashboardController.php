<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\User;
use App\Models\Krs;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->role;

        $jurusanData = Mahasiswa::select('jurusan')
            ->selectRaw('count(*) as total')
            ->groupBy('jurusan')
            ->orderByDesc('total')
            ->get();

        $gradeData = Nilai::select('grade')
            ->selectRaw('count(*) as total')
            ->groupBy('grade')
            ->orderBy('grade')
            ->get();

        $recentActivities = Nilai::with(['mahasiswa', 'mataKuliah'])
            ->latest()
            ->take(6)
            ->get();

        if ($role === 'admin') {
            $totalMahasiswa = Mahasiswa::count();
            $totalDosen = User::where('role', 'dosen')->count();
            $totalMataKuliah = MataKuliah::count();
            $totalNilai = Nilai::count();
            $totalKrs = Krs::count();

            return view('dashboard.admin', compact(
                'totalMahasiswa',
                'totalDosen',
                'totalMataKuliah',
                'totalNilai',
                'jurusanData',
                'gradeData',
                'recentActivities'
            ));
        }

        if ($role === 'dosen') {
            $totalMataKuliahDiampu = MataKuliah::count();
            $totalMahasiswaAktif = Mahasiswa::count();
            $totalNilaiDiinput = Nilai::count();
            $totalMahasiswaMengambil = Krs::distinct()->count('mahasiswa_id');

            return view('dashboard.dosen', compact(
                'totalMataKuliahDiampu',
                'totalMahasiswaAktif',
                'totalNilaiDiinput',
                'gradeData',
                'totalMahasiswaMengambil',
                'recentActivities'
            ));
        }

        $mahasiswa = Mahasiswa::where('email', $user->email)->first();

        $totalMataKuliahDiambil = $mahasiswa
            ? Nilai::where('mahasiswa_id', $mahasiswa->id)->count()
            : 0;

        $totalSks = $mahasiswa
            ? Nilai::where('mahasiswa_id', $mahasiswa->id)
                ->join('mata_kuliah', 'nilai.mata_kuliah_id', '=', 'mata_kuliah.id')
                ->sum('mata_kuliah.sks')
            : 0;

        $avgNilai = $mahasiswa
            ? Nilai::where('mahasiswa_id', $mahasiswa->id)->avg('nilai') ?? 0
            : 0;
        $ipk = $this->calculateIpk($avgNilai);

        $nilaiTrendData = $mahasiswa
            ? Nilai::where('nilai.mahasiswa_id', $mahasiswa->id)
                ->join('mata_kuliah', 'nilai.mata_kuliah_id', '=', 'mata_kuliah.id')
                ->orderBy('nilai.id')
                ->get(['nilai.nilai', 'mata_kuliah.nama_mk'])
            : collect();

        $nilaiTrendLabels = $nilaiTrendData->pluck('nama_mk');
        $nilaiTrendValues = $nilaiTrendData->pluck('nilai');

        return view('dashboard.mahasiswa', compact(
            'totalMataKuliahDiambil',
            'totalSks',
            'avgNilai',
            'ipk'
            , 'nilaiTrendLabels', 'nilaiTrendValues'
        ));
    }

    private function calculateIpk($average)
    {
        if ($average >= 85) {
            return '4.00';
        }
        if ($average >= 70) {
            return '3.00';
        }
        if ($average >= 60) {
            return '2.00';
        }
        if ($average >= 50) {
            return '1.00';
        }

        return '0.00';
    }
}
