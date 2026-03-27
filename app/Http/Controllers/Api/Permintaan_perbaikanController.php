<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ApiResource;
use App\Models\Permintaan_perbaikan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Permintaan_perbaikanController extends Controller
{
        public function index()
        {
            $permintaan_perbaikan = Permintaan_perbaikan::with(['user', 'aset'])->paginate(10);
            return new ApiResource($permintaan_perbaikan, true, 'Data permintaan perbaikan berhasil diambil');
        }

        public function store(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'id_user' => 'required|exists:users,id',
                'id_aset' => 'required|exists:asets,id',
                'nama_perbaikan' => 'required|string|max:255',
                'kode_perbaikan' => 'nullable|string|max:50',
                'deskripsi' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return new ApiResource(null, false, 'Validation failed', 422);
            }

            $permintaan_perbaikan = Permintaan_perbaikan::create([
                'id_user' => $request->id_user,
                'id_aset' => $request->id_aset,
                'nama_perbaikan' => $request->nama_perbaikan,
                'kode_perbaikan' => $request->kode_perbaikan,
                'deskripsi' => $request->deskripsi,
            ]);
            return new ApiResource($permintaan_perbaikan, true, 'Permintaan perbaikan berhasil dibuat');
        }

        public function show($id)
        {
            $permintaan_perbaikan = Permintaan_perbaikan::with(['user', 'aset'])->findOrFail($id);
            return new ApiResource($permintaan_perbaikan, true, 'Data permintaan perbaikan berhasil diambil');
        }

        public function update(Request $request, $id)
        {
            $permintaan_perbaikan = Permintaan_perbaikan::findOrFail($id);

            if(is_null($permintaan_perbaikan)) {
                return new ApiResource(null, false, 'Permintaan perbaikan tidak ditemukan', 404);
            }

             $validator = Validator::make($request->all(), [
                'id_user' => 'nullable|exists:users,id',
                'id_aset' => 'nullable|exists:asets,id',
                'nama_perbaikan' => 'nullable|string|max:255',
                'kode_perbaikan' => 'nullable|string|max:50',
                'deskripsi' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return new ApiResource(null, false, 'Validation failed', 422);
            }

            $permintaan_perbaikan->update([
                'id_user' => $request->id_user ?? $permintaan_perbaikan->id_user,
                'id_aset' => $request->id_aset ?? $permintaan_perbaikan->id_aset,
                'nama_perbaikan' => $request->nama_perbaikan ?? $permintaan_perbaikan->nama_perbaikan,
                'kode_perbaikan' => $request->kode_perbaikan ?? $permintaan_perbaikan->kode_perbaikan,
                'deskripsi' => $request->deskripsi ?? $permintaan_perbaikan->deskripsi,
            ]);
            return new ApiResource($permintaan_perbaikan, true, 'Permintaan perbaikan berhasil diperbarui');
        }

        public function destroy($id)
        {
            $permintaan_perbaikan = Permintaan_perbaikan::findOrFail($id);
            $permintaan_perbaikan->delete();
            return new ApiResource(null, true, 'Permintaan perbaikan berhasil dihapus');
        }
}
