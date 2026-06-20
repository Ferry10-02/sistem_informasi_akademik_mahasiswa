@extends('layouts.app')

@section('title', 'Data Nilai')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="mb-1">Data Nilai</h2>
        <p class="text-muted mb-0">Pantau dan kelola nilai mahasiswa secara cepat dan profesional.</p>
    </div>
    <a href="{{ route('nilai.create') }}" class="btn btn-primary btn-lg">Tambah Nilai</a>
</div>
<div class="card surface shadow-soft border-0">
    <div class="card-body">
        <form class="row gx-3 gy-3 mb-4" method="GET" action="{{ route('nilai.index') }}">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                    <input type="search" name="search" class="form-control border-start-0" value="{{ $search }}" placeholder="Cari Nama Mahasiswa atau Mata Kuliah">
                </div>
            </div>
            <div class="col-md-4 d-grid">
                <button class="btn btn-outline-primary">Cari</button>
            </div>
        </form>
        <div class="table-responsive shadow-sm rounded-4 border">
            <table class="table table-hover align-middle data-table mb-0" id="nilaiTable">
                <thead class="table-light">
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Nilai</th>
                        <th>Grade</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($nilais as $nilai)
                        <tr>
                            <td>{{ $nilai->mahasiswa->nama }}</td>
                            <td>{{ $nilai->mataKuliah->nama_mk }}</td>
                            <td>{{ $nilai->nilai }}</td>
                            <td>{{ $nilai->grade }}</td>
                            <td class="text-end">
                                <a href="{{ route('nilai.show', $nilai) }}" class="btn btn-sm btn-outline-secondary me-1">Detail</a>
                                <a href="{{ route('nilai.edit', $nilai) }}" class="btn btn-sm btn-outline-warning text-warning me-1">Edit</a>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-form="#delete-nilai-{{ $nilai->id }}">Hapus</button>
                                <form id="delete-nilai-{{ $nilai->id }}" action="{{ route('nilai.destroy', $nilai) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $nilais->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#nilaiTable').DataTable({ paging: false, info: false, searching: false, ordering: true, responsive: true });
        $('.btn-delete').click(function() {
            const form = $($(this).data('form'));
            Swal.fire({
                title: 'Hapus data?',
                text: 'Data nilai akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) { form.submit(); }
            });
        });
    });
</script>
@endpush
