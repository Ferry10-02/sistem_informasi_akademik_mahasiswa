@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="card surface shadow-soft border-0">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="mb-1">Edit Mahasiswa</h2>
                <p class="text-muted mb-0">Perbarui data mahasiswa dengan antarmuka elegan dan cepat.</p>
            </div>
        </div>
        <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row gx-4 gy-4">
                <div class="col-md-6">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" value="{{ old('nim', $mahasiswa->nim) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $mahasiswa->nama) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jurusan</label>
                    <input type="text" class="form-control" value="Ilmu Komputer" disabled>
                    <input type="hidden" name="jurusan" value="Ilmu Komputer">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Angkatan</label>
                    <input type="text" name="angkatan" class="form-control" value="{{ old('angkatan', $mahasiswa->angkatan) }}" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $mahasiswa->email) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password Akun</label>
                    <input type="password" name="password" class="form-control" placeholder="Isi jika ingin mengganti password akun">
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $mahasiswa->no_hp) }}">
                </div>
            </div>
            <div class="mt-4 d-flex flex-wrap gap-2">
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
