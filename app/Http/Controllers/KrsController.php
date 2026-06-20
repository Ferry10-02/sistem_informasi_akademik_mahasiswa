<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class KrsController extends Controller
{
    // Admin: list all KRS
    public function index()
    {
        $krs = Krs::with(['mahasiswa', 'mataKuliah'])->latest()->paginate(20);
        $mataKuliahs = MataKuliah::orderBy('nama_mk')->get();
        return view('krs.index', compact('krs', 'mataKuliahs'));
    }

    // Mahasiswa: show form to select mata kuliah
    public function create()
    {
        $mataKuliahs = MataKuliah::orderBy('nama_mk')->get();
        return view('krs.create', compact('mataKuliahs'));
    }

    // Mahasiswa: store selected KRS
    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliahs' => 'required|array',
            'semester' => 'required|string',
            'tahun_ajaran' => 'required|string',
        ]);

        $user = Auth::user();
        $mahasiswa = $user->mahasiswa ?? Mahasiswa::where('email', $user->email)->first();
        if (!$mahasiswa) {
            return back()->withErrors('Mahasiswa tidak ditemukan.');
        }

        $mataIds = $request->input('mata_kuliahs', []);

        DB::transaction(function () use ($mataIds, $mahasiswa, $request) {
            foreach ($mataIds as $mid) {
                Krs::updateOrCreate([
                    'mahasiswa_id' => $mahasiswa->id,
                    'mata_kuliah_id' => $mid,
                    'semester' => $request->semester,
                    'tahun_ajaran' => $request->tahun_ajaran,
                ], [
                    'status' => 'terdaftar'
                ]);
            }
        });

        return redirect()->route('krs.my')->with('success', 'KRS berhasil disimpan.');
    }

    // Mahasiswa: view own KRS
    public function my()
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa ?? Mahasiswa::where('email', $user->email)->first();
        $krs = $mahasiswa ? Krs::with('mataKuliah')->where('mahasiswa_id', $mahasiswa->id)->get() : collect();
        return view('krs.my', compact('krs'));
    }

    // Admin or mahasiswa cancel/delete
    public function destroy(Krs $krs)
    {
        $user = Auth::user();
        // admin can delete any, mahasiswa can delete own
        if ($user->role !== 'admin' && $user->email !== optional($krs->mahasiswa)->email) {
            abort(403);
        }

        $krs->delete();
        return back()->with('success', 'KRS dihapus.');
    }

    // Dosen: view students taking a mata kuliah
    public function studentsByMataKuliah($mataKuliahId)
    {
        $krs = Krs::with('mahasiswa')->where('mata_kuliah_id', $mataKuliahId)->get();
        return view('krs.students', compact('krs'));
    }

    // Export current mahasiswa KRS to PDF
    public function exportMy()
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa ?? Mahasiswa::where('email', $user->email)->first();
        $krs = $mahasiswa ? Krs::with('mataKuliah')->where('mahasiswa_id', $mahasiswa->id)->get() : collect();

        $data = ['mahasiswa' => $mahasiswa, 'krs' => $krs];

        // If Pdf facade exists (package installed), generate PDF
        if (class_exists(Pdf::class)) {
            $pdf = Pdf::loadView('krs.pdf', $data)->setPaper('a4', 'portrait');
            return $pdf->stream('krs_' . ($mahasiswa?->nim ?? 'mahasiswa') . '.pdf');
        }

        // Fallback: render html view
        return view('krs.pdf', $data);
    }

    // Admin: distribute selected mata kuliah to all mahasiswa
    public function distribute(Request $request)
    {
        $request->validate([
            'mata_kuliahs' => 'required|array',
            'semester' => 'required|string',
            'tahun_ajaran' => 'required|string',
        ]);

        $mataIds = $request->input('mata_kuliahs', []);
        $semester = $request->input('semester');
        $tahun = $request->input('tahun_ajaran');

        $mahasiswas = Mahasiswa::all();

        DB::transaction(function () use ($mataIds, $mahasiswas, $semester, $tahun) {
            foreach ($mahasiswas as $m) {
                foreach ($mataIds as $mid) {
                    Krs::updateOrCreate([
                        'mahasiswa_id' => $m->id,
                        'mata_kuliah_id' => $mid,
                        'semester' => $semester,
                        'tahun_ajaran' => $tahun,
                    ], [
                        'status' => 'terdaftar'
                    ]);
                }
            }
        });

        return back()->with('success', 'KRS berhasil disebarkan ke semua mahasiswa.');
    }
}
