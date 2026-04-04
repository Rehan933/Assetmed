<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Penanggung_jawabController extends Controller
{
    public function index()
    {
        $penanggung_jawabs = \App\Models\Penanggung_jawab::all();
        return view('penanggung_jawabs.index', compact('penanggung_jawabs'));
    }

    public function create()
    {
        return view('penanggung_jawabs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'nama' => 'required',
            'nomor_telepon' => 'nullable',
        ]);

        \App\Models\Penanggung_jawab::create($request->all());
        return redirect()->route('penanggung_jawabs.index')->with('success', 'Penanggung Jawab berhasil ditambahkan.');
    }

    public function edit(\App\Models\Penanggung_jawab $penanggung_jawab)
    {
        return view('penanggung_jawabs.edit', compact('penanggung_jawab'));
    }

    public function update(Request $request, \App\Models\Penanggung_jawab $penanggung_jawab)
    {
        $request->validate([
            'nama' => 'required',
            'nomor_telepon' => 'nullable',
        ]);

        $penanggung_jawab->update($request->all());
        return redirect()->route('penanggung_jawabs.index')->with('success', 'Penanggung Jawab berhasil diperbarui.');
    }

    public function destroy(\App\Models\Penanggung_jawab $penanggung_jawab)
    {
        $penanggung_jawab->delete();
        return redirect()->route('penanggung_jawabs.index')->with('success', 'Penanggung Jawab berhasil dihapus.');
    }
}
