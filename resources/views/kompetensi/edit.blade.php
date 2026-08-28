@extends('layouts.app')

@section('title', 'Edit Kompetensi')

@section('content')
<h3>Edit Kompetensi</h3>

<form action="{{ route('kompetensi.update', $kompetensi->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama Kompetensi</label>
        <input type="text" name="nama_kompetensi" class="form-control" value="{{ old('nama_kompetensi', $kompetensi->nama_kompetensi) }}">
        @error('nama_kompetensi') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-3">
        <label>Singkatan</label>
        <input type="text" name="singkatan" class="form-control" value="{{ old('singkatan', $kompetensi->singkatan) }}">
        @error('singkatan') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('kompetensi.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection