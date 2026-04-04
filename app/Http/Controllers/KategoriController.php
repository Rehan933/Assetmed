<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = \App\Models\Kategori::all();
        return view('kategoris.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategoris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'kode_kategori' => 'required|unique:kategoris,kode_kategori',
            'deskripsi' => 'nullable',
        ]);

        \App\Models\Kategori::create($request->all());
        return redirect()->route('kategoris.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(\App\Models\Kategori $kategori)
    {
        return view('kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, \App\Models\Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'kode_kategori' => 'required|unique:kategoris,kode_kategori,' . $kategori->id,
            'deskripsi' => 'nullable',
        ]);

        $kategori->update($request->all());
        return redirect()->route('kategoris.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(\App\Models\Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('kategoris.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
