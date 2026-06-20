<?php

namespace App\Http\Controllers;

use App\Http\Requests\NilaiRequest;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $nilais = Nilai::with(['mahasiswa', 'mataKuliah'])
            ->when($search, fn($query) => $query->whereHas('mahasiswa', fn($q) => $q->where('nama', 'like', "%{$search}%"))
                ->orWhereHas('mataKuliah', fn($q) => $q->where('nama_mk', 'like', "%{$search}%")))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('nilai.index', compact('nilais', 'search'));
    }

    public function create()
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        $mataKuliahs = MataKuliah::orderBy('kode_mk')->get();

        return view('nilai.create', compact('mahasiswas', 'mataKuliahs'));
    }

    public function store(NilaiRequest $request)
    {
        $validated = $request->validated();
        $validated['grade'] = $this->calculateGrade($validated['nilai']);

        Nilai::create($validated);

        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil ditambahkan.');
    }

    public function show(Nilai $nilai)
    {
        $nilai->load(['mahasiswa', 'mataKuliah']);

        return view('nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        $mataKuliahs = MataKuliah::orderBy('kode_mk')->get();

        return view('nilai.edit', compact('nilai', 'mahasiswas', 'mataKuliahs'));
    }

    public function update(NilaiRequest $request, Nilai $nilai)
    {
        $validated = $request->validated();
        $validated['grade'] = $this->calculateGrade($validated['nilai']);

        $nilai->update($validated);

        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();

        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil dihapus.');
    }

    private function calculateGrade(int $nilai): string
    {
        return match (true) {
            $nilai >= 85 => 'A',
            $nilai >= 70 => 'B',
            $nilai >= 60 => 'C',
            $nilai >= 50 => 'D',
            default => 'E',
        };
    }
}
