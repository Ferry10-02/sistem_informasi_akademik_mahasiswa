@extends('layouts.app')

@section('title', 'Data Mata Kuliah')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="mb-1">Data Mata Kuliah</h2>
        <p class="text-muted mb-0">Kelola kurikulum, kode mata kuliah, dan alokasi SKS dengan tampilan modern.</p>
    </div>
    <a href="{{ route('mata-kuliah.create') }}" class="btn btn-primary btn-lg">Tambah Mata Kuliah</a>
</div>
<div class="card surface shadow-soft border-0">
    <div class="card-body">
        <form class="row gx-3 gy-3 mb-4" method="GET" action="{{ route('mata-kuliah.index') }}">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                    <input type="search" name="search" class="form-control border-start-0" value="{{ $search }}" placeholder="Cari Kode, Nama, atau Semester">
                </div>
            </div>
            <div class="col-md-4 d-grid">
                <button class="btn btn-outline-primary">Cari</button>
            </div>
        </form>
        <div class="table-responsive shadow-sm rounded-4 border">
            <table class="table table-hover align-middle data-table mb-0" id="mataKuliahTable">
                <thead class="table-light">
                    <tr>
                        <th>Kode MK</th>
                        <th>Nama MK</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mataKuliahs as $mataKuliah)
                        <tr>
                            <td>{{ $mataKuliah->kode_mk }}</td>
                            <td>{{ $mataKuliah->nama_mk }}</td>
                            <td>{{ $mataKuliah->sks }}</td>
                            <td>{{ $mataKuliah->semester }}</td>
                            <td class="text-end">
                                <a href="{{ route('mata-kuliah.show', $mataKuliah) }}" class="btn btn-sm btn-outline-secondary me-1">Detail</a>
                                <a href="{{ route('mata-kuliah.edit', $mataKuliah) }}" class="btn btn-sm btn-outline-warning text-warning me-1">Edit</a>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-form="#delete-mk-{{ $mataKuliah->id }}">Hapus</button>
                                <form id="delete-mk-{{ $mataKuliah->id }}" action="{{ route('mata-kuliah.destroy', $mataKuliah) }}" method="POST" class="d-none">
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
            {{ $mataKuliahs->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#mataKuliahTable').DataTable({ paging: false, info: false, searching: false, ordering: true, responsive: true });
        $('.btn-delete').click(function() {
            const form = $($(this).data('form'));
            Swal.fire({
                title: 'Hapus data?',
                text: 'Data mata kuliah akan dihapus permanen.',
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
