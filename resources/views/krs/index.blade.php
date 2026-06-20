@extends('layouts.app')

@section('title', 'KRS - Semua Data')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Daftar KRS</h5>

        @if(auth()->user()->isAdmin())
            <div class="mb-4">
                <form method="POST" action="{{ route('krs.distribute') }}" class="row g-2">
                    @csrf
                    <div class="col-md-5">
                        <label class="form-label">Mata Kuliah (pilih satu atau lebih)</label>
                        <select name="mata_kuliahs[]" class="form-select" multiple required>
                            @foreach($mataKuliahs as $mk)
                                <option value="{{ $mk->id }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Semester</label>
                        <input type="text" name="semester" class="form-control" placeholder="Ganjil" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" class="form-control" placeholder="2026/2027" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-success w-100" onclick="return confirm('Sebarkan KRS ke semua mahasiswa?')">Sebar KRS</button>
                    </div>
                </form>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped" id="krsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Semester</th>
                        <th>Tahun Ajaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($krs as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->mahasiswa->nama ?? '-' }}</td>
                            <td>{{ $item->mataKuliah->nama_mk ?? '-' }}</td>
                            <td>{{ $item->semester }}</td>
                            <td>{{ $item->tahun_ajaran }}</td>
                            <td>{{ $item->status }}</td>
                            <td>
                                <form method="POST" action="{{ route('krs.destroy', $item) }}" class="d-inline delete-krs">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $krs->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    $('#krsTable').DataTable({ paging: false, info: false, searching: true });

    $('.delete-krs').on('submit', function(e){
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Hapus KRS?',
            text: 'Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
        }).then((res)=>{ if(res.isConfirmed) form.submit(); });
    });
});
</script>
@endpush