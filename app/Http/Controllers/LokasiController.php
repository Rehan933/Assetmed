<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasis = \App\Models\Lokasi::all();
        return view('lokasis.index', compact('lokasis'));
    }

    public function create()
    {
        return view('lokasis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required',
            'kode_lokasi' => 'required|unique:lokasis,kode_lokasi',
            'deskripsi' => 'nullable',
        ]);

        \App\Models\Lokasi::create($request->all());
        return redirect()->route('lokasis.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(\App\Models\Lokasi $lokasi)
    {
        return view('lokasis.edit', compact('lokasi'));
    }

    public function update(Request $request, \App\Models\Lokasi $lokasi)
    {
        $request->validate([
            'nama_lokasi' => 'required',
            'kode_lokasi' => 'required|unique:lokasis,kode_lokasi,' . $lokasi->id,
            'deskripsi' => 'nullable',
        ]);

        $lokasi->update($request->all());
        return redirect()->route('lokasis.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(\App\Models\Lokasi $lokasi)
    {
        $lokasi->delete();
        return redirect()->route('lokasis.index')->with('success', 'Lokasi berhasil dihapus.');
    }   
}
