<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PemeliharaanController extends Controller
{
    public function index()
    {
        $pemeliharaans = \App\Models\Pemeliharaan::with('aset')->get();
        return view('pemeliharaans.index', compact('pemeliharaans'));
    }

    public function create()
    {
        return view('pemeliharaans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_aset' => 'required|exists:asets,id',
            'tanggal_pemeliharaan' => 'required|date',
            'deskripsi' => 'nullable',
            'biaya' => 'required|numeric',
        ]);

        \App\Models\Pemeliharaan::create($request->all());
        return redirect()->route('pemeliharaans.index')->with('success', 'Pemeliharaan berhasil ditambahkan.');
    }

    public function edit(\App\Models\Pemeliharaan $pemeliharaan)
    {
        return view('pemeliharaans.edit', compact('pemeliharaan'));
    }

    public function update(Request $request, \App\Models\Pemeliharaan $pemeliharaan)
    {
        $request->validate([
            'tanggal_pemeliharaan' => 'required|date',
            'deskripsi' => 'nullable',
            'biaya' => 'required|numeric',
        ]);

        $pemeliharaan->update($request->all());
        return redirect()->route('pemeliharaans.index')->with('success', 'Pemeliharaan berhasil diperbarui.');
    }

    public function destroy(\App\Models\Pemeliharaan $pemeliharaan)
    {
        $pemeliharaan->delete();
        return redirect()->route('pemeliharaans.index')->with('success', 'Pemeliharaan berhasil dihapus.');
    }
}
