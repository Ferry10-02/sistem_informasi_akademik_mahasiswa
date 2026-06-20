@extends('layouts.app')

@section('title', 'Detail Nilai')

@section('content')
<div class="card surface shadow-soft border-0">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="mb-1">Detail Nilai</h2>
                <p class="text-muted mb-0">Lihat informasi nilai mahasiswa secara ringkas dan profesional.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="p-4 surface-strong rounded-4">
                    <div class="text-muted mb-2">Mahasiswa</div>
                    <div class="fw-semibold">{{ $nilai->mahasiswa->nama }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 surface-strong rounded-4">
                    <div class="text-muted mb-2">Mata Kuliah</div>
                    <div class="fw-semibold">{{ $nilai->mataKuliah->nama_mk }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 surface-strong rounded-4">
                    <div class="text-muted mb-2">Nilai Angka</div>
                    <div class="fw-semibold">{{ $nilai->nilai }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 surface-strong rounded-4">
                    <div class="text-muted mb-2">Grade</div>
                    <div class="fw-semibold">{{ $nilai->grade }}</div>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('nilai.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
