@extends('layouts.app')

@section('title', 'Data Siswa PKL')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Siswa PKL</h3>
    <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Perusahaan</th>
            <th>Kompetensi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($siswa as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nis }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->kelas }}</td>
            <td>{{ $item->perusahaan->nama_perusahaan ?? '-' }}</td>
            <td>{{ $item->kompetensi->nama_kompetensi ?? '-' }}</td>
            <td>
                <a href="{{ route('siswa.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('siswa.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Belum ada data siswa.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection