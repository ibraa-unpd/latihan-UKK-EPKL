@extends('layouts.app')

@section('title', 'Tambah Kompetensi')

@section('content')
<h3>Tambah Kompetensi</h3>

<form action="{{ route('kompetensi.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama Kompetensi</label>
        <input type="text" name="nama_kompetensi" class="form-control" value="{{ old('nama_kompetensi') }}">
        @error('nama_kompetensi') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-3">
        <label>Singkatan</label>
        <input type="text" name="singkatan" class="form-control" value="{{ old('singkatan') }}">
        @error('singkatan') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('kompetensi.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection