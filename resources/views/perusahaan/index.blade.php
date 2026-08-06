@extends('layouts.app')

@section('title', 'Data Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Perusahaan</h3>
    <a href="{{ route('perusahaan.create') }}" class="btn btn-primary">+ Tambah Perusahaan</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Perusahaan</th>
            <th>Bidang Usaha</th>
            <th>Alamat</th>
            <th>Pembimbing Industri</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($perusahaan as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_perusahaan }}</td>
            <td>{{ $item->bidang_usaha }}</td>
            <td>{{ $item->alamat }}</td>
            <td>{{ $item->nama_pembimbing_industri ?? '-' }}</td>
            <td>
                <a href="{{ route('perusahaan.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('perusahaan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('perusahaan.destroy', $item->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Belum ada data perusahaan.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection