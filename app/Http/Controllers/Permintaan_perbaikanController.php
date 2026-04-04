<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Permintaan_perbaikanController extends Controller
{
    public function index()
    {
        $perbaikan = \App\Models\Permintaan_perbaikan::with('aset')->get();
        return view('perbaikan.index', compact('perbaikan'));
    }

    public function create()
    {
        $asets = \App\Models\Aset::all();
        return view('perbaikan.create', compact('asets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_aset' => 'required|exists:asets,id',
            'tanggal_perbaikan' => 'required|date',
            'deskripsi' => 'nullable',
            'biaya_perbaikan' => 'required|numeric',
        ]);

        \App\Models\Permintaan_perbaikan::create($request->all());
        return redirect()->route('perbaikan.index')->with('success', 'Permintaan perbaikan berhasil ditambahkan.');
    }

    public function edit(\App\Models\Permintaan_perbaikan $perbaikan)
    {
        $asets = \App\Models\Aset::all();
        return view('perbaikan.edit', compact('perbaikan', 'asets'));
    }

    public function update(Request $request, \App\Models\Permintaan_perbaikan $perbaikan)
    {
        $request->validate([
            'tanggal_perbaikan' => 'required|date',
            'deskripsi' => 'nullable',
            'biaya_perbaikan' => 'required|numeric',
        ]);

        $perbaikan->update($request->all());
        return redirect()->route('perbaikan.index')->with('success', 'Permintaan perbaikan berhasil diperbarui.');
    }

    public function destroy(\App\Models\Permintaan_perbaikan $perbaikan)
    {
        $perbaikan->delete();
        return redirect()->route('perbaikan.index')->with('success', 'Permintaan perbaikan berhasil dihapus.');
    }
}
