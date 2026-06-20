@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('content')
<div class="card surface shadow-soft border-0">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="mb-1">Tambah Mata Kuliah</h2>
                <p class="text-muted mb-0">Tambahkan mata kuliah baru ke daftar kurikulum dengan mudah.</p>
            </div>
        </div>
        <form action="{{ route('mata-kuliah.store') }}" method="POST">
            @csrf
            <div class="row gx-4 gy-4">
                <div class="col-md-6">
                    <label class="form-label">Kode Mata Kuliah</label>
                    <input type="text" name="kode_mk" class="form-control" value="{{ old('kode_mk') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Mata Kuliah</label>
                    <input type="text" name="nama_mk" class="form-control" value="{{ old('nama_mk') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">SKS</label>
                    <input type="number" name="sks" class="form-control" value="{{ old('sks') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Semester</label>
                    <input type="text" name="semester" class="form-control" value="{{ old('semester') }}" required>
                </div>
            </div>
            <div class="mt-4 d-flex flex-wrap gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('mata-kuliah.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
