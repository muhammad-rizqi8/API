<?php

namespace App\Http\Controllers;

use App\Models\DetailResep;
use Illuminate\Http\Request;

class DetailResepController extends Controller
{
    /**
     * Display a listing of the resource.
     * Supports filtering by query parameters:
     * - ID_RESEP: filter by resep ID
     * - ID_OBAT: filter by obat ID
     */
    public function index(Request $request)
    {
        $query = DetailResep::with(['obat', 'eResep']);

        // Filter by ID_RESEP
        if ($request->has('ID_RESEP')) {
            $query->where('ID_RESEP', $request->ID_RESEP);
        }

        // Filter by ID_OBAT
        if ($request->has('ID_OBAT')) {
            $query->where('ID_OBAT', $request->ID_OBAT);
        }

        return response()->json($query->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'ID_OBAT' => 'required|exists:obat,ID_OBAT',
                'ID_RESEP' => 'required|exists:e_resep,ID_RESEP',
                'DOSIS' => 'nullable|string|max:50',
                'ATURAN_PAKAI' => 'nullable|string|max:50',
                'JUMLAH' => 'nullable|integer|min:1',
            ]);

            $detailResep = DetailResep::create($validated);
            
            // Load relasi untuk response
            $detailResep->load(['obat', 'eResep']);

            return response()->json([
                'message' => 'Detail resep berhasil dibuat',
                'data' => $detailResep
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

    /**
     * Display the specified resource.
     */
    public function show(DetailResep $detailResep)
    {
        $detailResep->load(['obat', 'eResep']);
        return response()->json($detailResep);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DetailResep $detailResep)
    {
        try {
            $validated = $request->validate([
                'ID_OBAT' => 'sometimes|exists:obat,ID_OBAT',
                'ID_RESEP' => 'sometimes|exists:e_resep,ID_RESEP',
                'DOSIS' => 'sometimes|string|max:50',
                'ATURAN_PAKAI' => 'sometimes|string|max:50',
                'JUMLAH' => 'sometimes|integer|min:1',
            ]);

            $detailResep->update($validated);
            $detailResep->load(['obat', 'eResep']);

            return response()->json([
                'message' => 'Detail resep berhasil diperbarui',
                'data' => $detailResep
            ]);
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DetailResep $detailResep)
    {
        try {
            $detailResep->delete();
            return response()->json([
                'message' => 'Detail resep berhasil dihapus'
            ], 204);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
