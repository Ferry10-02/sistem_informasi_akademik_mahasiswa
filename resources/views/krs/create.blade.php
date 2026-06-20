@extends('layouts.app')

@section('title', 'Isi KRS')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Pilih Mata Kuliah</h5>
        <form method="POST" action="{{ route('krs.store') }}">
            @csrf
            <div class="mb-3 row">
                <div class="col-md-4">
                    <input type="text" name="semester" class="form-control" placeholder="Semester (contoh: Ganjil)" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="tahun_ajaran" class="form-control" placeholder="Tahun Ajaran (contoh: 2026/2027)" required>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover" id="mataTable">
                    <thead>
                        <tr>
                            <th>Pilih</th>
                            <th>Kode</th>
                            <th>Nama Mata Kuliah</th>
                            <th>SKS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mataKuliahs as $mk)
                            <tr>
                                <td><input type="checkbox" name="mata_kuliahs[]" value="{{ $mk->id }}" class="mk-checkbox" data-sks="{{ $mk->sks }}"></td>
                                <td>{{ $mk->kode_mk }}</td>
                                <td>{{ $mk->nama_mk }}</td>
                                <td>{{ $mk->sks }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex align-items-center gap-3 mt-3">
                <div><strong>Total SKS: </strong> <span id="totalSks">0</span></div>
                <button class="btn btn-primary">Simpan KRS</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    $('#mataTable').DataTable({ paging: true });

    function updateTotal(){
        let total = 0;
        $('.mk-checkbox:checked').each(function(){ total += parseInt($(this).data('sks')||0); });
        $('#totalSks').text(total);
    }

    $(document).on('change', '.mk-checkbox', updateTotal);
    updateTotal();
});
</script>
@endpush