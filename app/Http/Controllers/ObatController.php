<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     * Supports filtering by query parameters:
     * - ID_JENIS_OBAT: filter by jenis obat
     * - NAMA_OBAT: search by name (partial match)
     * - STOK_MIN: minimum stock
     * - STOK_MAX: maximum stock
     */
    public function index(Request $request)
    {
        $query = Obat::query();

        // Filter by ID_JENIS_OBAT
        if ($request->has('ID_JENIS_OBAT')) {
            $query->where('ID_JENIS_OBAT', $request->ID_JENIS_OBAT);
        }

        // Search by NAMA_OBAT (partial match)
        if ($request->has('NAMA_OBAT')) {
            $query->where('NAMA_OBAT', 'LIKE', '%' . $request->NAMA_OBAT . '%');
        }

        // Filter by minimum stock
        if ($request->has('STOK_MIN')) {
            $query->where('STOK', '>=', $request->STOK_MIN);
        }

        // Filter by maximum stock
        if ($request->has('STOK_MAX')) {
            $query->where('STOK', '<=', $request->STOK_MAX);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'ID_JENIS_OBAT' => 'required|exists:jenis_obat,ID_JENIS_OBAT',
                'NAMA_OBAT' => 'required|string|max:100',
                'STOK' => 'nullable|integer|min:0',
                'EXPIRED_DATE' => 'nullable|date',
                'HARGA_JUAL' => 'nullable|numeric|min:0',
                'HARGA_BELI' => 'nullable|numeric|min:0',
            ]);

            $obat = Obat::create($validated);
            return response()->json([
                'message' => 'Obat berhasil dibuat',
                'data' => $obat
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

    public function show(Obat $obat)
    {
        return response()->json($obat);
    }

    public function update(Request $request, Obat $obat)
    {
        try {
            $validated = $request->validate([
                'ID_JENIS_OBAT' => 'sometimes|exists:jenis_obat,ID_JENIS_OBAT',
                'NAMA_OBAT' => 'sometimes|string|max:100',
                'STOK' => 'sometimes|integer|min:0',
                'EXPIRED_DATE' => 'sometimes|date',
                'HARGA_JUAL' => 'sometimes|numeric|min:0',
                'HARGA_BELI' => 'sometimes|numeric|min:0',
            ]);

            $obat->update($validated);
            return response()->json([
                'message' => 'Obat berhasil diperbarui',
                'data' => $obat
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

    public function destroy(Obat $obat)
    {
        $obat->delete();
        return response()->json(null, 204);
    }
}
