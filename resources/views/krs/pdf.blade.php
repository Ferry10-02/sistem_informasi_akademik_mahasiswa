@extends('layouts.base')

@section('title', 'KRS - ' . ($mahasiswa->nama ?? 'Mahasiswa'))

@section('body')
<div style="padding:20px;font-family: Arial, Helvetica, sans-serif;color:#111">
    <h2 style="margin-bottom:4px;">Kartu Rencana Studi (KRS)</h2>
    <div style="margin-bottom:12px">Nama: {{ $mahasiswa->nama ?? '-' }} &nbsp; | &nbsp; NIM: {{ $mahasiswa->nim ?? '-' }}</div>
    <div style="margin-bottom:8px">Semester: {{ $mahasiswa ? ($krs->first()->semester ?? '-') : '-' }} &nbsp; | &nbsp; Tahun: {{ $mahasiswa ? ($krs->first()->tahun_ajaran ?? '-') : '-' }}</div>

    <table width="100%" style="border-collapse: collapse; margin-top:12px;">
        <thead>
            <tr>
                <th style="border:1px solid #ddd;padding:8px;text-align:left">#</th>
                <th style="border:1px solid #ddd;padding:8px;text-align:left">Mata Kuliah</th>
                <th style="border:1px solid #ddd;padding:8px;text-align:left">SKS</th>
                <th style="border:1px solid #ddd;padding:8px;text-align:left">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($krs as $i => $item)
                <tr>
                    <td style="border:1px solid #ddd;padding:8px">{{ $i+1 }}</td>
                    <td style="border:1px solid #ddd;padding:8px">{{ $item->mataKuliah->nama_mk ?? '-' }}</td>
                    <td style="border:1px solid #ddd;padding:8px">{{ $item->mataKuliah->sks ?? '-' }}</td>
                    <td style="border:1px solid #ddd;padding:8px">{{ $item->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:18px;font-weight:700">Total SKS: {{ $krs->sum(fn($r)=> $r->mataKuliah->sks ?? 0) }}</div>

</div>
@endsection
