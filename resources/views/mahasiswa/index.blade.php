@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="mb-1">Data Mahasiswa</h2>
        <p class="text-muted mb-0">Kelola data mahasiswa, jurusan, angkatan, dan kontak secara terpusat.</p>
    </div>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-lg">Tambah Mahasiswa</a>
</div>
<div class="card surface shadow-soft border-0">
    <div class="card-body">
        <form class="row gx-3 gy-3 mb-4" method="GET" action="{{ route('mahasiswa.index') }}">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                    <input type="search" name="search" class="form-control border-start-0" value="{{ $search }}" placeholder="Cari NIM, Nama, atau Jurusan">
                </div>
            </div>
            <div class="col-md-4 d-grid">
                <button class="btn btn-outline-primary">Cari</button>
            </div>
        </form>
        <div class="table-responsive shadow-sm rounded-4 border">
            <table class="table table-hover align-middle data-table mb-0" id="mahasiswaTable">
                <thead class="table-light">
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswas as $mahasiswa)
                        <tr>
                            <td>{{ $mahasiswa->nim }}</td>
                            <td>{{ $mahasiswa->nama }}</td>
                            <td>{{ $mahasiswa->jurusan }}</td>
                            <td>{{ $mahasiswa->angkatan }}</td>
                            <td>{{ $mahasiswa->email }}</td>
                            <td>{{ $mahasiswa->no_hp }}</td>
                            <td class="text-end">
                                <a href="{{ route('mahasiswa.show', $mahasiswa) }}" class="btn btn-sm btn-outline-secondary me-1">Detail</a>
                                <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn-sm btn-outline-warning text-warning me-1">Edit</a>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-form="#delete-mahasiswa-{{ $mahasiswa->id }}">Hapus</button>
                                <form id="delete-mahasiswa-{{ $mahasiswa->id }}" action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST" class="d-none">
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
            {{ $mahasiswas->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#mahasiswaTable').DataTable({ paging: false, info: false, searching: false, ordering: true, responsive: true });
        $('.btn-delete').click(function() {
            const form = $($(this).data('form'));
            Swal.fire({
                title: 'Hapus data?',
                text: 'Data mahasiswa akan dihapus permanen.',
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
