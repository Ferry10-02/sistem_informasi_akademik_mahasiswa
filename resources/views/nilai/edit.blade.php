@extends('layouts.app')

@section('title', 'Edit Nilai')

@section('content')
<div class="card surface shadow-soft border-0">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="mb-1">Edit Nilai</h2>
                <p class="text-muted mb-0">Perbarui nilai mahasiswa dengan workflow yang ringkas dan profesional.</p>
            </div>
        </div>
        <form action="{{ route('nilai.update', $nilai) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row gx-4 gy-4">
                <div class="col-md-6">
                    <label class="form-label">Mahasiswa</label>
                    <select name="mahasiswa_id" class="form-select" required>
                        @foreach($mahasiswas as $mahasiswa)
                            <option value="{{ $mahasiswa->id }}" @selected(old('mahasiswa_id', $nilai->mahasiswa_id) == $mahasiswa->id)>{{ $mahasiswa->nama }} - {{ $mahasiswa->nim }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Mata Kuliah</label>
                    <select name="mata_kuliah_id" class="form-select" required>
                        @foreach($mataKuliahs as $mataKuliah)
                            <option value="{{ $mataKuliah->id }}" @selected(old('mata_kuliah_id', $nilai->mata_kuliah_id) == $mataKuliah->id)>{{ $mataKuliah->kode_mk }} - {{ $mataKuliah->nama_mk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nilai Angka</label>
                    <input type="number" name="nilai" class="form-control" value="{{ old('nilai', $nilai->nilai) }}" min="0" max="100" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Grade</label>
                    <input type="text" class="form-control" value="A=85-100, B=70-84, C=60-69, D=50-59, E=<50" readonly>
                </div>
            </div>
            <div class="mt-4 d-flex flex-wrap gap-2">
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('nilai.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
