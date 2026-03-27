<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ApiResource;
use App\Models\Kategori;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
        public function index()
        {
            $kategori = Kategori::all();
            return new ApiResource($kategori, true, 'Data kategori berhasil diambil');
        }

        public function store(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'nama_kategori' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 422);
            }

            $kategori = Kategori::create([
                'nama_kategori' => $request->nama_kategori,
            ]);
            return new ApiResource($kategori, true, 'Kategori berhasil dibuat');
        }

        public function show($id)
        {
            $kategori = Kategori::findOrFail($id);
            return new ApiResource($kategori, true, 'Data kategori berhasil diambil');
        }

        public function update(Request $request, $id)
        {
            $kategori = Kategori::findOrFail($id);

            if(is_null($kategori)) {
                return response()->json(['message' => 'Kategori tidak ditemukan'], 404);
            }

             $validator = Validator::make($request->all(), [
                'nama_kategori' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 422);
            }

            $kategori->update($request->all());
            return new ApiResource($kategori, true, 'Kategori berhasil diperbarui');
        }

        public function destroy($id)
        {
            $kategori = Kategori::findOrFail($id);
            $kategori->delete();
            return new ApiResource($kategori, true, 'Kategori berhasil dihapus');
        }
}
