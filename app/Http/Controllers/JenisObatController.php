<?php

namespace App\Http\Controllers;

use App\Models\JenisObat;
use Illuminate\Http\Request;

class JenisObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(JenisObat::all());
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'JENIS_OBAT' => 'required|string|max:100',
            ]);

            $jenisObat = JenisObat::create($validated);
            return response()->json([
                'message' => 'Jenis Obat berhasil dibuat',
                'data' => $jenisObat
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(JenisObat $jenisObat)
    {
        return response()->json($jenisObat);
    }

    public function update(Request $request, JenisObat $jenisObat)
    {
        $jenisObat->update($request->all());
        return response()->json($jenisObat);
    }

    public function destroy(JenisObat $jenisObat)
    {
        $jenisObat->delete();
        return response()->json(null, 204);
    }
}
