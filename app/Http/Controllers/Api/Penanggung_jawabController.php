<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ApiResource;
use App\Models\Penanggung_jawab;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Penanggung_jawabController extends Controller
{
    public function index()
    {
        $penanggung_jawab = Penanggung_jawab::with(['user'])->paginate(10);
        return new ApiResource($penanggung_jawab, true, 'Data penanggung jawab berhasil diambil');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_user' => 'required|exists:users,id',
            'nama_penanggung_jawab' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return new ApiResource(null, false, 'Validation failed', 422);
        }

        $penanggung_jawab = Penanggung_jawab::create([
            'id_user' => $request->id_user,
            'nama_penanggung_jawab' => $request->nama_penanggung_jawab,
            'nomor_telepon' => $request->nomor_telepon,
        ]);
        return new ApiResource($penanggung_jawab, true, 'Penanggung jawab berhasil dibuat');
    }

    public function show($id)
    {
        $penanggung_jawab = Penanggung_jawab::with(['user'])->findOrFail($id);
        return new ApiResource($penanggung_jawab, true, 'Data penanggung jawab berhasil diambil');
    }

    public function update(Request $request, $id)
    {
        $penanggung_jawab = Penanggung_jawab::findOrFail($id);

        if(is_null($penanggung_jawab)) {
            return new ApiResource(null, false, 'Penanggung jawab tidak ditemukan', 404);
        }

         $validator = Validator::make($request->all(), [
            'nama_penanggung_jawab' => 'nullable|string|max:255',
            'nomor_telepon' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return new ApiResource(null, false, 'Validation failed', 422);
        }

        $penanggung_jawab->update([
            'nama_penanggung_jawab' => $request->nama_penanggung_jawab ?? $penanggung_jawab->nama_penanggung_jawab,
            'nomor_telepon' => $request->nomor_telepon ?? $penanggung_jawab->nomor_telepon,
        ]);
        return new ApiResource($penanggung_jawab, true, 'Penanggung jawab berhasil diperbarui');
    }

    public function destroy($id)
    {
        $penanggung_jawab = Penanggung_jawab::findOrFail($id);
        $penanggung_jawab->delete();
        return new ApiResource(null, true, 'Penanggung jawab berhasil dihapus');
    }
}
