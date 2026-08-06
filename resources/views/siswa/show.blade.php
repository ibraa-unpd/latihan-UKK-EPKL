@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<h3>Detail Siswa PKL</h3>

<table class="table table-bordered">
    <tr>
        <th style="width: 250px">NIS</th>
        <td>{{ $siswa->nis }}</td>
    </tr>
    <tr>
        <th>Nama</th>
        <td>{{ $siswa->nama }}</td>
    </tr>
    <tr>
        <th>Kelas</th>
        <td>{{ $siswa->kelas }}</td>
    </tr>
    <tr>
        <th>Perusahaan</th>
        <td>{{ $siswa->perusahaan->nama_perusahaan ?? '-' }}</td>
    </tr>
    <tr>
        <th>Tanggal Mulai PKL</th>
        <td>{{ $siswa->tanggal_mulai_pkl }}</td>
    </tr>
    <tr>
        <th>Tanggal Selesai PKL</th>
        <td>{{ $siswa->tanggal_selesai_pkl }}</td>
    </tr>
</table>

<a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
@endsection