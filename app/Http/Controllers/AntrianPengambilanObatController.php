<?php

namespace App\Http\Controllers;

use App\Models\AntrianPengambilanObat;
use Illuminate\Http\Request;

class AntrianPengambilanObatController extends Controller
{
    /**
     * Display a listing of the resource.
     * Supports filtering by query parameters:
     * - ID_RESEP: filter by resep ID
     * - STATUS: filter by status
     * - NOMOR_ANTRIAN: search by queue number
     * - ID_DOKTER: filter by doctor ID
     */
    public function index(Request $request)
    {
        $query = AntrianPengambilanObat::query();

        // Filter by ID_RESEP
        if ($request->has('ID_RESEP')) {
            $query->where('ID_RESEP', $request->ID_RESEP);
        }

        // Filter by STATUS
        if ($request->has('STATUS')) {
            $query->where('STATUS', $request->STATUS);
        }

        // Search by NOMOR_ANTRIAN
        if ($request->has('NOMOR_ANTRIAN')) {
            $query->where('NOMOR_ANTRIAN', 'LIKE', '%' . $request->NOMOR_ANTRIAN . '%');
        }

        // Filter by ID_DOKTER
        if ($request->has('ID_DOKTER')) {
            $query->where('ID_DOKTER', $request->ID_DOKTER);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'ID_RESEP' => 'nullable|exists:e_resep,ID_RESEP',
                'NOMOR_ANTRIAN' => 'required|string|max:50',
                'STATUS' => 'nullable|string|max:30',
                'ID_DOKTER' => 'nullable|integer',
            ]);

            $antrianPengambilanObat = AntrianPengambilanObat::create($validated);
            return response()->json([
                'message' => 'Antrian berhasil dibuat',
                'data' => $antrianPengambilanObat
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

    public function show(AntrianPengambilanObat $antrianPengambilanObat)
    {
        return response()->json($antrianPengambilanObat);
    }

    public function update(Request $request, AntrianPengambilanObat $antrianPengambilanObat)
    {
        $antrianPengambilanObat->update($request->all());
        return response()->json($antrianPengambilanObat);
    }

    public function destroy(AntrianPengambilanObat $antrianPengambilanObat)
    {
        $antrianPengambilanObat->delete();
        return response()->json(null, 204);
    }
}
