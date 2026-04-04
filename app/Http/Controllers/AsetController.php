<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    public function index()
    {
        $asets = Aset::with('kategori', 'lokasi')->get();
        return view('asets.index', compact('asets'));
    }

    public function create()
    {
        return view('asets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategoris,id',
            'id_lokasi' => 'required|exists:lokasis,id',
            'id_penanggung_jawab' => 'required|exists:users,id',
            'nama_aset' => 'required',
            'status' => 'required',
            'nilai_aset' => 'required',
        ]);

        Aset::create($request->all());
        return redirect()->route('asets.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(Aset $aset)
    {
        return view('asets.edit', compact('aset'));
    }

    public function update(Request $request, Aset $aset)
    {
        $request->validate([
            'nama_aset' => 'required',
            'status' => 'required',
            'nilai_aset' => 'required',
        ]);

        $aset->update($request->all());
        return redirect()->route('asets.index')->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Aset $aset)
    {
        $aset->delete();
        return redirect()->route('asets.index')->with('success', 'Aset berhasil dihapus.');
    }
}
