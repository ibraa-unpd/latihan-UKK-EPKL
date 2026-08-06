@extends('layouts.app')

@section('title', 'Detail Perusahaan')

@section('content')
<h3>Detail Perusahaan</h3>

<table class="table table-bordered">
    <tr>
        <th style="width: 250px">Nama Perusahaan</th>
        <td>{{ $perusahaan->nama_perusahaan }}</td>
    </tr>
    <tr>
        <th>Bidang Usaha</th>
        <td>{{ $perusahaan->bidang_usaha }}</td>
    </tr>
    <tr>
        <th>Alamat</th>
        <td>{{ $perusahaan->alamat }}</td>
    </tr>
    <tr>
        <th>Nama Pembimbing Industri</th>
        <td>{{ $perusahaan->nama_pembimbing_industri ?? '-' }}</td>
    </tr>
</table>

<a href="{{ route('perusahaan.index') }}" class="btn btn-secondary">Kembali</a>
@endsection