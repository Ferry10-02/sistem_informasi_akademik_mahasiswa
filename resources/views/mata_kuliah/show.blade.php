@extends('layouts.app')

@section('title', 'Detail Mata Kuliah')

@section('content')
<div class="card surface shadow-soft border-0">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="mb-1">Detail Mata Kuliah</h2>
                <p class="text-muted mb-0">Informasi lengkap mata kuliah untuk referensi akademik.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="p-4 surface-strong rounded-4">
                    <div class="text-muted mb-2">Kode Mata Kuliah</div>
                    <div class="fw-semibold">{{ $mataKuliah->kode_mk }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 surface-strong rounded-4">
                    <div class="text-muted mb-2">Nama Mata Kuliah</div>
                    <div class="fw-semibold">{{ $mataKuliah->nama_mk }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 surface-strong rounded-4">
                    <div class="text-muted mb-2">SKS</div>
                    <div class="fw-semibold">{{ $mataKuliah->sks }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-4 surface-strong rounded-4">
                    <div class="text-muted mb-2">Semester</div>
                    <div class="fw-semibold">{{ $mataKuliah->semester }}</div>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('mata-kuliah.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
