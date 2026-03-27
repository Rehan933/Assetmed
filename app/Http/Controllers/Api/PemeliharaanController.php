<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ApiResource;
use App\Models\Pemeliharaan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PemeliharaanController extends Controller
{
    public function index()
    {
        $pemeliharaan = Pemeliharaan::with(['aset'])->paginate(10);
        return new ApiResource($pemeliharaan, true, 'Data pemeliharaan berhasil diambil');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_aset' => 'required|exists:asets,id',
            'tanggal_pemeliharaan' => 'required|date',
            'jenis_pemeliharaan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'biaya_pemeliharaan' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return new ApiResource(null, false, 'Validation failed', 422);
        }

        $pemeliharaan = Pemeliharaan::create([
            'id_aset' => $request->id_aset,
            'tanggal_pemeliharaan' => $request->tanggal_pemeliharaan,
            'jenis_pemeliharaan' => $request->jenis_pemeliharaan,
            'deskripsi' => $request->deskripsi,
            'biaya_pemeliharaan' => $request->biaya_pemeliharaan,
        ]);
        return new ApiResource($pemeliharaan, true, 'Pemeliharaan berhasil dibuat');
    }

    public function show($id)
    {
        $pemeliharaan = Pemeliharaan::with(['aset'])->findOrFail($id);
        return new ApiResource($pemeliharaan, true, 'Data pemeliharaan berhasil diambil');
    }

    public function update(Request $request, $id)
    {
        $pemeliharaan = Pemeliharaan::findOrFail($id);

        if(is_null($pemeliharaan)) {
            return new ApiResource(null, false, 'Pemeliharaan tidak ditemukan', 404);
        }

         $validator = Validator::make($request->all(), [
            'tanggal_pemeliharaan' => 'required|date',
            'jenis_pemeliharaan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'biaya_pemeliharaan' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return new ApiResource(null, false, 'Validation failed', 422);
        }

        $pemeliharaan->update([
            'tanggal_pemeliharaan' => $request->tanggal_pemeliharaan ?? $pemeliharaan->tanggal_pemeliharaan,
            'jenis_pemeliharaan' => $request->jenis_pemeliharaan ?? $pemeliharaan->jenis_pemeliharaan,
            'deskripsi' => $request->deskripsi ?? $pemeliharaan->deskripsi,
            'biaya_pemeliharaan' => $request->biaya_pemeliharaan ?? $pemeliharaan->biaya_pemeliharaan,
        ]);
        return new ApiResource($pemeliharaan, true, 'Pemeliharaan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $pemeliharaan = Pemeliharaan::findOrFail($id);
        $pemeliharaan->delete();
        return new ApiResource(null, true, 'Pemeliharaan berhasil dihapus');
    }
}
