@extends('layouts.app')

@section('title', 'Detail Kompetensi')

@section('content')
<h3>Detail Kompetensi</h3>

<table class="table table-bordered">
    <tr>
        <th>Nama Kompetensi</th>
        <td>{{ $kompetensi->nama_kompetensi }}</td>
    </tr>
    <tr>
        <th>Singkatan</th>
        <td>{{ $kompetensi->singkatan ?? '-' }}</td>
    </tr>
</table>

<a href="{{ route('kompetensi.index') }}" class="btn btn-secondary">Kembali</a>
@endsection