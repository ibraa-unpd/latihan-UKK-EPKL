<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Perusahaan;
use App\Models\Kompetensi;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with(['perusahaan', 'kompetensi'])->latest()->get();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        $perusahaan = Perusahaan::all();
        $kompetensi = Kompetensi::all();
        return view('siswa.create', compact('perusahaan', 'kompetensi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:20|unique:siswas,nis',
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:30',
            'perusahaan_id' => 'required|exists:perusahaans,id',
            'kompetensi_id' => 'required|exists:kompetensis,id',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $siswa = Siswa::with(['perusahaan', 'kompetensi'])->findOrFail($id);
        return view('siswa.show', compact('siswa'));
    }

    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $perusahaan = Perusahaan::all();
        $kompetensi = Kompetensi::all();
        return view('siswa.edit', compact('siswa', 'perusahaan', 'kompetensi'));
    }

    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nis' => 'required|string|max:20|unique:siswas,nis,' . $siswa->id,
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:30',
            'perusahaan_id' => 'required|exists:perusahaans,id',
            'kompetensi_id' => 'required|exists:kompetensis,id',
        ]);

        $siswa->update($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}