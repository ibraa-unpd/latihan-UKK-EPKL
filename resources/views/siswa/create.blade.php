@extends('layouts.app')

@section('title', 'Tambah Siswa PKL')

@section('content')
<h3>Tambah Siswa PKL</h3>

<form action="{{ route('siswa.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">NIS</label>
        <input type="text" name="nis" class="form-control" value="{{ old('nis') }}">
        @error('nis') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
        @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas" class="form-control" placeholder="Contoh: XI RPL 1" value="{{ old('kelas') }}">
        @error('kelas') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Perusahaan</label>
        <select name="perusahaan_id" class="form-select">
            <option value="">-- Pilih Perusahaan --</option>
            @foreach($perusahaan as $p)
                <option value="{{ $p->id }}" {{ old('perusahaan_id') == $p->id ? 'selected' : '' }}>
                    {{ $p->nama_perusahaan }}
                </option>
            @endforeach
        </select>
        @error('perusahaan_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kompetensi Keahlian</label>
        <select name="kompetensi_id" class="form-select">
            <option value="">-- Pilih Kompetensi Keahlian --</option>
            @foreach($kompetensi as $kp)
                <option value="{{ $kp->id }}" {{ old('kompetensi_id') == $kp->id ? 'selected' : '' }}>
                    {{ $kp->nama_kompetensi }} ({{ $kp->singkatan }})
                </option>
            @endforeach
        </select>
        @error('kompetensi_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection