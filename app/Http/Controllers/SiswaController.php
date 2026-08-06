<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Perusahaan;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('perusahaan')->latest()->get();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        $perusahaan = Perusahaan::all();
        return view('siswa.create', compact('perusahaan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'                 => 'required|string|max:20|unique:siswas,nis',
            'nama'                => 'required|string|max:100',
            'kelas'               => 'required|string|max:30',
            'tanggal_mulai_pkl'   => 'required|date',
            'tanggal_selesai_pkl' => 'required|date|after_or_equal:tanggal_mulai_pkl',
            'perusahaan_id'       => 'required|exists:perusahaan,id',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load('perusahaan');
        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $perusahaan = Perusahaan::all();
        return view('siswa.edit', compact('siswa', 'perusahaan'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nis'                 => 'required|string|max:20|unique:siswas,nis,' . $siswa->id,
            'nama'                => 'required|string|max:100',
            'kelas'               => 'required|string|max:30',
            'tanggal_mulai_pkl'   => 'required|date',
            'tanggal_selesai_pkl' => 'required|date|after_or_equal:tanggal_mulai_pkl',
            'perusahaan_id'       => 'required|exists:perusahaan,id',
        ]);

        $siswa->update($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}