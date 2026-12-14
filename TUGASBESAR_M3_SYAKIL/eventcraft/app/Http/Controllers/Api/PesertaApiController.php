<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PesertaApiController extends Controller
{
    /**
     * 1. GET - Menampilkan semua data peserta
     * Endpoint: GET /api/peserta
     */
    public function index()
    {
        $peserta = Peserta::orderBy('id', 'desc')->get();

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil mengambil semua data peserta',
            'data'    => $peserta,
        ], 200);
    }

    /**
     * 2. GET by ID - Menampilkan detail satu data peserta
     * Endpoint: GET /api/peserta/{id}
     */
    public function show($id)
    {
        $peserta = Peserta::find($id);

        if (!$peserta) {
            return response()->json([
                'status'  => false,
                'message' => 'Data peserta tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil mengambil detail data peserta',
            'data'    => $peserta,
        ], 200);
    }

    /**
     * 3. POST - Menambah data peserta baru
     * Endpoint: POST /api/peserta
     */
    public function store(Request $request)
    {
        $input = $request->json()->all() ?: $request->all();

        $validator = Validator::make($input, [
            'nama'        => 'required|string|max:100',
            'institution' => 'nullable|string|max:150',
            'department'  => 'nullable|string|max:100',
            'phone'       => 'nullable|string|max:25',
            'email'       => 'required|email|max:100',
            'event'       => 'required|string|max:150',
            'bio'         => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $peserta = Peserta::create($input);

        return response()->json([
            'status'  => true,
            'message' => 'Data peserta berhasil ditambahkan',
            'data'    => $peserta,
        ], 201);
    }

    /**
     * 4. PUT - Mengubah data peserta
     * Endpoint: PUT /api/peserta/{id}
     */
    public function update(Request $request, $id)
    {
        $peserta = Peserta::find($id);

        if (!$peserta) {
            return response()->json([
                'status'  => false,
                'message' => 'Data peserta tidak ditemukan',
            ], 404);
        }

        $input = $request->json()->all() ?: $request->all();

        $validator = Validator::make($input, [
            'nama'        => 'required|string|max:100',
            'institution' => 'nullable|string|max:150',
            'department'  => 'nullable|string|max:100',
            'phone'       => 'nullable|string|max:25',
            'email'       => 'required|email|max:100',
            'event'       => 'required|string|max:150',
            'bio'         => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $peserta->update($input);

        return response()->json([
            'status'  => true,
            'message' => 'Data peserta berhasil diperbarui',
            'data'    => $peserta,
        ], 200);
    }

    /**
     * 5. DELETE - Menghapus data peserta
     * Endpoint: DELETE /api/peserta/{id}
     */
    public function destroy($id)
    {
        $peserta = Peserta::find($id);

        if (!$peserta) {
            return response()->json([
                'status'  => false,
                'message' => 'Data peserta tidak ditemukan',
            ], 404);
        }

        $peserta->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data peserta berhasil dihapus',
        ], 200);
    }
}
