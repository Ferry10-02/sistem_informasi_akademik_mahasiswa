@extends('layouts.app')

@section('title','Dosen')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <h5>Daftar Dosen</h5>
            <a href="{{ route('dosen.create') }}" class="btn btn-primary">Tambah Dosen</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dosenTable">
                <thead>
                    <tr><th>#</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($dosens as $d)
                        <tr>
                            <td>{{ $d->id }}</td>
                            <td>{{ $d->name }}</td>
                            <td>{{ $d->email }}</td>
                            <td>
                                <a href="{{ route('dosen.edit', $d) }}" class="btn btn-sm btn-secondary">Edit</a>
                                <form method="POST" action="{{ route('dosen.destroy', $d) }}" class="d-inline delete-dosen">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $dosens->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    $('#dosenTable').DataTable({ paging:false, info:false });
    $('.delete-dosen').on('submit', function(e){ e.preventDefault(); const f=this; Swal.fire({title:'Hapus dosen?',showCancelButton:true,confirmButtonText:'Hapus'}).then(r=> r.isConfirmed && f.submit()); });
});
</script>
@endpush
