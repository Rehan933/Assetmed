<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ApiResource;
use App\Models\Aset;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    public function index()
    {
        $asets = Aset::with(['kategori', 'lokasi', 'penanggung_jawab'])->paginate(10);
        return new ApiResource($asets, true, 'Data aset berhasil diambil');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_kategori' => 'required|exists:kategoris,id',
            'id_lokasi' => 'required|exists:lokasis,id',
            'id_penanggung_jawab' => 'required|exists:penanggung_jawabs,id',
            'nama_aset' => 'required|string|max:255',
            'status' => 'required|string|max:50',
            'nilai_aset' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return new ApiResource(null, false, 'Validation failed', 422);
        }

        $aset = Aset::create([
            'id_kategori' => $request->id_kategori,
            'id_lokasi' => $request->id_lokasi,
            'id_penanggung_jawab' => $request->id_penanggung_jawab,
            'nama_aset' => $request->nama_aset,
            'status' => $request->status,
            'nilai_aset' => $request->nilai_aset,
        ]);
        return new ApiResource($aset, true, 'Aset berhasil dibuat');
    }

    public function show($id)
    {
        $aset = Aset::with(['kategori', 'lokasi', 'penanggung_jawab'])->findOrFail($id);
        return new ApiResource($aset, true, 'Data aset berhasil diambil');
    }

    public function update(Request $request, $id)
    {
        $aset = Aset::findOrFail($id);

        if(is_null($aset)) {
            return new ApiResource(null, false, 'Aset tidak ditemukan', 404);
        }

         $validator = Validator::make($request->all(), [
            'id_kategori' => 'nullable|exists:kategoris,id',
            'id_lokasi' => 'nullable|exists:lokasis,id',
            'id_penanggung_jawab' => 'nullable|exists:penanggung_jawabs,id',
            'nama_aset' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
            'nilai_aset' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return new ApiResource(null, false, 'Validation failed', 422);
        }

        $aset->update($request->all());
        return new ApiResource($aset, true, 'Aset berhasil diperbarui');
    }

    public function destroy($id)
    {
        $aset = Aset::findOrFail($id);
        $aset->delete();
        return new ApiResource(null, true, 'Aset berhasil dihapus');
    }


}
