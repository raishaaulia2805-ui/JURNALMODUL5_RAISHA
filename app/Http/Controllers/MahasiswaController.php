<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Http\Resources\MahasiswaResource;
use Illuminate\Support\Facades\Validator;

class MahasiswaController extends Controller
{
    /**
     * Tampilkan seluruh data mahasiswa (paginate).
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $mahasiswas = Mahasiswa::paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => "List Data Mahasiswa",
            'data' => MahasiswaResource::collection($mahasiswas),
            'meta' => [
                'current_page' => $mahasiswas->currentPage(),
                'first_page_url' => $mahasiswas->url(1),
                'from' => $mahasiswas->firstItem(),
                'last_page' => $mahasiswas->lastPage(),
                'last_page_url' => $mahasiswas->url($mahasiswas->lastPage()),
                'per_page' => $mahasiswas->perPage(),
                'total' => $mahasiswas->total(),
            ]
        ], 200);
    }

    /**
     * Tampilkan detail mahasiswa.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return response()->json([
            'success' => true,
            'message' => "Detail Data Mahasiswa",
            'data' => new MahasiswaResource($mahasiswa)
        ], 200);
    }

    /**
     * Simpan mahasiswa baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim' => 'required|string|unique:mahasiswas,nim',
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'kelas' => 'required|string',
            'jurusan' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $mahasiswa = Mahasiswa::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil dibuat',
            'data' => new MahasiswaResource($mahasiswa)
        ], 201);
    }

    /**
     * Update data mahasiswa.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validator = Validator::make($request->all(), [
            'nim' => 'required|string|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'kelas' => 'required|string',
            'jurusan' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $mahasiswa->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil diperbarui',
            'data' => new MahasiswaResource($mahasiswa)
        ], 200);
    }

    /**
     * Hapus mahasiswa.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil dihapus',
        ], 200);
    }
}
