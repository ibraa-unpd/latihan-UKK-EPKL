@extends('layouts.app')

@section('title', 'Edit Perusahaan')

@section('content')
<h3>Edit Perusahaan</h3>

<form action="{{ route('perusahaan.update', $perusahaan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Perusahaan</label>
        <input type="text" name="nama_perusahaan" class="form-control" value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}">
        @error('nama_perusahaan') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Bidang Usaha</label>
        <input type="text" name="bidang_usaha" class="form-control" value="{{ old('bidang_usaha', $perusahaan->bidang_usaha) }}">
        @error('bidang_usaha') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $perusahaan->alamat) }}</textarea>
        @error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Pembimbing Industri</label>
        <input type="text" name="nama_pembimbing_industri" class="form-control" value="{{ old('nama_pembimbing_industri', $perusahaan->nama_pembimbing_industri) }}">
    </div>

    <a href="{{ route('perusahaan.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection