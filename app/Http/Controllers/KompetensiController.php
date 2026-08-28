<?php

namespace App\Http\Controllers;

use App\Models\Kompetensi;
use Illuminate\Http\Request;

class KompetensiController extends Controller
{
    public function index()
    {
        $kompetensi = Kompetensi::all();
        return view('kompetensi.index', compact('kompetensi'));
    }

    public function create()
    {
        return view('kompetensi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kompetensi' => 'required|string|max:100',
            'singkatan' => 'nullable|string|max:20',
        ]);

        Kompetensi::create($request->all());

        return redirect()->route('kompetensi.index')->with('success', 'Data kompetensi berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $kompetensi = Kompetensi::findOrFail($id);
        return view('kompetensi.show', compact('kompetensi'));
    }

    public function edit(string $id)
    {
        $kompetensi = Kompetensi::findOrFail($id);
        return view('kompetensi.edit', compact('kompetensi'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kompetensi' => 'required|string|max:100',
            'singkatan' => 'nullable|string|max:20',
        ]);

        $kompetensi = Kompetensi::findOrFail($id);
        $kompetensi->update($request->all());

        return redirect()->route('kompetensi.index')->with('success', 'Data kompetensi berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $kompetensi = Kompetensi::findOrFail($id);
        $kompetensi->delete();

        return redirect()->route('kompetensi.index')->with('success', 'Data kompetensi berhasil dihapus.');
    }
}