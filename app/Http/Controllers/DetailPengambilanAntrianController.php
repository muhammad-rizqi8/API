<?php

namespace App\Http\Controllers;

use App\Models\DetailPengambilanAntrian;
use Illuminate\Http\Request;

class DetailPengambilanAntrianController extends Controller
{
    /**
     * Display a listing of the resource.
     * Supports filtering by query parameters:
     * - ID_ANTRIAN: filter by antrian ID
     * - ID_OBAT: filter by obat ID
     */
    public function index(Request $request)
    {
        $query = DetailPengambilanAntrian::query();

        // Filter by ID_ANTRIAN
        if ($request->has('ID_ANTRIAN')) {
            $query->where('ID_ANTRIAN', $request->ID_ANTRIAN);
        }

        // Filter by ID_OBAT
        if ($request->has('ID_OBAT')) {
            $query->where('ID_OBAT', $request->ID_OBAT);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'ID_ANTRIAN' => 'required|exists:antrian_pengambilan_obat,ID_ANTRIAN',
                'ID_OBAT' => 'required|exists:obat,ID_OBAT',
            ]);

            $detailPengambilanAntrian = DetailPengambilanAntrian::create($validated);
            return response()->json([
                'message' => 'Detail pengambilan antrian berhasil dibuat',
                'data' => $detailPengambilanAntrian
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

    public function show(DetailPengambilanAntrian $detailPengambilanAntrian)
    {
        return response()->json($detailPengambilanAntrian);
    }

    public function update(Request $request, DetailPengambilanAntrian $detailPengambilanAntrian)
    {
        $detailPengambilanAntrian->update($request->all());
        return response()->json($detailPengambilanAntrian);
    }

    public function destroy(DetailPengambilanAntrian $detailPengambilanAntrian)
    {
        $detailPengambilanAntrian->delete();
        return response()->json(null, 204);
    }
}
