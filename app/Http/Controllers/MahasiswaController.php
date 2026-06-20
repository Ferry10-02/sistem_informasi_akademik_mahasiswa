<?php

namespace App\Http\Controllers;

use App\Http\Requests\MahasiswaRequest;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $mahasiswas = Mahasiswa::when($search, fn($query) => $query->where('nim', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%")
                ->orWhere('jurusan', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.index', compact('mahasiswas', 'search'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(MahasiswaRequest $request)
    {
        $validated = $request->validated();
        $password = $validated['password'] ?? 'mahasiswa123';
        unset($validated['password']);

        DB::transaction(function () use ($validated, $password) {
            Mahasiswa::create($validated);

            User::create([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'password' => bcrypt($password),
                'role' => 'mahasiswa',
            ]);
        });

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa dan akun berhasil ditambahkan.');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(MahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validated();
        $password = $validated['password'] ?? null;
        unset($validated['password']);

        $oldEmail = $mahasiswa->email;

        DB::transaction(function () use ($mahasiswa, $validated, $password, $oldEmail) {
            $mahasiswa->update($validated);

            $user = User::where('email', $oldEmail)
                ->orWhere('email', $validated['email'])
                ->first();

            $userData = [
                'name' => $validated['nama'],
                'email' => $validated['email'],
            ];

            if ($password) {
                $userData['password'] = bcrypt($password);
            }

            if ($user) {
                $user->update($userData);
            } else {
                $userData['password'] = $userData['password'] ?? bcrypt('mahasiswa123');
                $userData['role'] = 'mahasiswa';
                User::create($userData);
            }
        });

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa dan akun berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        DB::transaction(function () use ($mahasiswa) {
            User::where('email', $mahasiswa->email)->delete();
            $mahasiswa->delete();
        });

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa dan akun berhasil dihapus.');
    }
}
