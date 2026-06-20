<?php

namespace App\Http\Controllers;

use App\Http\Requests\MataKuliahRequest;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $mataKuliahs = MataKuliah::when($search, fn($query) => $query->where('kode_mk', 'like', "%{$search}%")
                ->orWhere('nama_mk', 'like', "%{$search}%")
                ->orWhere('semester', 'like', "%{$search}%"))
            ->orderBy('kode_mk')
            ->paginate(10)
            ->withQueryString();

        return view('mata_kuliah.index', compact('mataKuliahs', 'search'));
    }

    public function create()
    {
        return view('mata_kuliah.create');
    }

    public function store(MataKuliahRequest $request)
    {
        MataKuliah::create($request->validated());

        return redirect()->route('mata-kuliah.index')->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    public function show(MataKuliah $mataKuliah)
    {
        return view('mata_kuliah.show', compact('mataKuliah'));
    }

    public function edit(MataKuliah $mataKuliah)
    {
        return view('mata_kuliah.edit', compact('mataKuliah'));
    }

    public function update(MataKuliahRequest $request, MataKuliah $mataKuliah)
    {
        $mataKuliah->update($request->validated());

        return redirect()->route('mata-kuliah.index')->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $mataKuliah->delete();

        return redirect()->route('mata-kuliah.index')->with('success', 'Data mata kuliah berhasil dihapus.');
    }
}
