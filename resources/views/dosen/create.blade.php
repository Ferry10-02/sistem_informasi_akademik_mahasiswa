@extends('layouts.app')

@section('title','Tambah Dosen')

@section('content')
<div class="card">
    <div class="card-body">
        <h5>Tambah Dosen</h5>
        <form method="POST" action="{{ route('dosen.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password (opsional)</label>
                <input name="password" type="password" class="form-control">
            </div>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
