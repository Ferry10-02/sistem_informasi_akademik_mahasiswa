@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4>Detail Mahasiswa</h4>
        <div class="row mt-4">
            <div class="col-md-6 mb-3"><strong>NIM:</strong> {{ $mahasiswa->nim }}</div>
            <div class="col-md-6 mb-3"><strong>Nama:</strong> {{ $mahasiswa->nama }}</div>
            <div class="col-md-6 mb-3"><strong>Jurusan:</strong> {{ $mahasiswa->jurusan }}</div>
            <div class="col-md-6 mb-3"><strong>Angkatan:</strong> {{ $mahasiswa->angkatan }}</div>
            <div class="col-md-12 mb-3"><strong>Alamat:</strong> {{ $mahasiswa->alamat }}</div>
            <div class="col-md-6 mb-3"><strong>Email:</strong> {{ $mahasiswa->email }}</div>
            <div class="col-md-6 mb-3"><strong>No HP:</strong> {{ $mahasiswa->no_hp }}</div>
        </div>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
