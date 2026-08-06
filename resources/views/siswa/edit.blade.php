@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
<h3>Edit Siswa PKL</h3>

<form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">NIS</label>
        <input type="text" name="nis" class="form-control" value="{{ old('nis', $siswa->nis) }}">
        @error('nis') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $siswa->nama) }}">
        @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas" class="form-control" value="{{ old('kelas', $siswa->kelas) }}">
        @error('kelas') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Perusahaan</label>
        <select name="perusahaan_id" class="form-select">
            <option value="">-- Pilih Perusahaan --</option>
            @foreach($perusahaan as $p)
                <option value="{{ $p->id }}" {{ old('perusahaan_id', $siswa->perusahaan_id) == $p->id ? 'selected' : '' }}>
                    {{ $p->nama_perusahaan }}
                </option>
            @endforeach
        </select>
        @error('perusahaan_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Mulai PKL</label>
        <input type="date" name="tanggal_mulai_pkl" class="form-control" value="{{ old('tanggal_mulai_pkl', $siswa->tanggal_mulai_pkl) }}">
        @error('tanggal_mulai_pkl') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Selesai PKL</label>
        <input type="date" name="tanggal_selesai_pkl" class="form-control" value="{{ old('tanggal_selesai_pkl', $siswa->tanggal_selesai_pkl) }}">
        @error('tanggal_selesai_pkl') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection