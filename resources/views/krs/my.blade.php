@extends('layouts.app')

@section('title', 'KRS Saya')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title">KRS Saya</h5>
        <div class="mb-3 d-flex justify-content-end">
            <a href="{{ route('krs.export') }}" target="_blank" class="btn btn-outline-primary">Export PDF</a>
        </div>
        <div class="table-responsive">
            <table class="table" id="myKrsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($krs as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->mataKuliah->nama_mk ?? '-' }}</td>
                            <td>{{ $item->mataKuliah->sks ?? '-' }}</td>
                            <td>{{ $item->semester }}</td>
                            <td>{{ $item->tahun_ajaran }}</td>
                            <td>{{ $item->status }}</td>
                            <td>
                                <form method="POST" action="{{ route('krs.destroy', $item) }}" class="d-inline cancel-krs">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-warning">Batal</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3"><strong>Total SKS: </strong> <span id="totalSks">{{ $krs->sum(fn($r)=> $r->mataKuliah->sks ?? 0) }}</span></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    $('#myKrsTable').DataTable({ paging: false, info: false });
    $('.cancel-krs').on('submit', function(e){
        e.preventDefault();
        const form = this;
        Swal.fire({ title: 'Batalkan KRS?', showCancelButton:true, confirmButtonText:'Ya' }).then(r=> r.isConfirmed && form.submit());
    });
});
</script>
@endpush