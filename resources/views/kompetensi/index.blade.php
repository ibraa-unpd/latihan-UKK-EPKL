@extends('layouts.app')

@section('title', 'Data Kompetensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Kompetensi</h3>
    <a href="{{ route('kompetensi.create') }}" class="btn btn-primary">+ Tambah Kompetensi</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Kompetensi</th>
            <th>Singkatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($kompetensi as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_kompetensi }}</td>
            <td>{{ $item->singkatan ?? '-' }}</td>
            <td>
                <a href="{{ route('kompetensi.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('kompetensi.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('kompetensi.destroy', $item->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">Belum ada data kompetensi.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection