<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ApiResource;
use App\Models\Lokasi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = Lokasi::all();
        return new ApiResource($lokasi, true, 'Data lokasi berhasil diambil');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lokasi' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $lokasi = Lokasi::create([
            'nama_lokasi' => $request->nama_lokasi,
        ]);
        return new ApiResource($lokasi, true, 'Lokasi berhasil dibuat');
    }

    public function show($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        return new ApiResource($lokasi, true, 'Data lokasi berhasil diambil');
    }

    public function update(Request $request, $id)
    {
        $lokasi = Lokasi::findOrFail($id);

        if(is_null($lokasi)) {
            return response()->json(['message' => 'Lokasi tidak ditemukan'], 404);
        }

         $validator = Validator::make($request->all(), [
            'nama_lokasi' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $lokasi->update($request->all());
        return new ApiResource($lokasi, true, 'Lokasi berhasil diperbarui');
    }

        public function destroy($id)
        {
            $lokasi = Lokasi::findOrFail($id);
            $lokasi->delete();
            return new ApiResource($lokasi, true, 'Lokasi berhasil dihapus');
        }

}
