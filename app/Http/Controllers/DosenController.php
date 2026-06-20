<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = User::where('role', 'dosen')->orderBy('name')->paginate(15);
        return view('dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:6',
        ]);

        $data['password'] = bcrypt($data['password'] ?? 'dosen123');
        $data['role'] = 'dosen';

        User::create($data);
        return redirect()->route('dosen.index')->with('success', 'Dosen berhasil ditambahkan.');
    }

    public function edit(User $dosen)
    {
        if ($dosen->role !== 'dosen') abort(404);
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, User $dosen)
    {
        if ($dosen->role !== 'dosen') abort(404);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$dosen->id}",
            'password' => 'nullable|string|min:6',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $dosen->update($data);
        return redirect()->route('dosen.index')->with('success', 'Dosen berhasil diperbarui.');
    }

    public function destroy(User $dosen)
    {
        if ($dosen->role !== 'dosen') abort(404);
        $dosen->delete();
        return back()->with('success', 'Dosen dihapus.');
    }
}
