@extends('layouts.app')

@section('title','Edit Dosen')

@section('content')
<div class="card">
    <div class="card-body">
        <h5>Edit Dosen</h5>
        <form method="POST" action="{{ route('dosen.update', $dosen) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input name="name" value="{{ $dosen->name }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" value="{{ $dosen->email }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password (kosongkan jika tidak diubah)</label>
                <input name="password" type="password" class="form-control">
            </div>
            <button class="btn btn-primary">Perbarui</button>
        </form>
    </div>
</div>
@endsection
