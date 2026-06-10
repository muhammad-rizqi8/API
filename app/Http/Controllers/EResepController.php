<?php

namespace App\Http\Controllers;

use App\Models\EResep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EResepController extends Controller
{
    /**
     * Display a listing of all e-resep.
     * Supports filtering by query parameters:
     * - ID_DOKTER: filter by doctor ID
     * - ID_PASIEN: filter by patient ID
     * - STATUS_RESEP: filter by status
     * - ID_RM: filter by medical record ID
     */
    public function index(Request $request)
    {
        $query = EResep::with(['detailResep.obat']); // Include detail resep dan obat

        // Filter by ID_DOKTER
        if ($request->has('ID_DOKTER')) {
            $query->where('ID_DOKTER', $request->ID_DOKTER);
        }

        // Filter by ID_PASIEN
        if ($request->has('ID_PASIEN')) {
            $query->where('ID_PASIEN', $request->ID_PASIEN);
        }

        // Filter by STATUS_RESEP
        if ($request->has('STATUS_RESEP')) {
            $query->where('STATUS_RESEP', $request->STATUS_RESEP);
        }

        // Filter by ID_RM
        if ($request->has('ID_RM')) {
            $query->where('ID_RM', $request->ID_RM);
        }

        // Filter by ID_ANTRIAN
        if ($request->has('ID_ANTRIAN')) {
            $query->where('ID_ANTRIAN', $request->ID_ANTRIAN);
        }

        $eResep = $query->get();
        return response()->json($eResep);
    }

    /**
     * Store a newly created e-resep in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'ID_ANTRIAN' => 'nullable|integer',
                'ID_RM' => 'nullable|integer',
                'ID_DOKTER' => 'nullable|integer',
                'ID_PASIEN' => 'nullable|integer',
                'CATATAN_TAMBAHAN' => 'nullable|string',
                'STATUS_RESEP' => 'nullable|string|max:30',
                'FOTO' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $eResep = new EResep();
            $eResep->ID_ANTRIAN = $validated['ID_ANTRIAN'] ?? null;
            $eResep->ID_RM = $validated['ID_RM'] ?? null;
            $eResep->ID_DOKTER = $validated['ID_DOKTER'] ?? null;
            $eResep->ID_PASIEN = $validated['ID_PASIEN'] ?? null;
            $eResep->CATATAN_TAMBAHAN = $validated['CATATAN_TAMBAHAN'] ?? null;
            $eResep->STATUS_RESEP = $validated['STATUS_RESEP'] ?? 'AKTIF';

            // Handle foto upload
            if ($request->hasFile('FOTO')) {
                $file = $request->file('FOTO');
                $path = $file->store('e-resep', 'public');
                $eResep->FOTO = $path;
            }

            $eResep->save();

            return response()->json([
                'message' => 'E-Resep berhasil dibuat',
                'data' => $eResep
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
     * Display the specified e-resep.
     */
    public function show(EResep $eResep)
    {
        // Load detail resep beserta obat
        $eResep->load(['detailResep.obat']);
        return response()->json($eResep);
    }

    /**
     * Update the specified e-resep in storage.
     */
    public function update(Request $request, EResep $eResep)
    {
        try {
            $validated = $request->validate([
                'ID_ANTRIAN' => 'nullable|integer',
                'ID_RM' => 'nullable|integer',
                'ID_DOKTER' => 'nullable|integer',
                'ID_PASIEN' => 'nullable|integer',
                'CATATAN_TAMBAHAN' => 'nullable|string',
                'STATUS_RESEP' => 'nullable|string|max:30',
                'FOTO' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if (isset($validated['ID_ANTRIAN'])) {
                $eResep->ID_ANTRIAN = $validated['ID_ANTRIAN'];
            }
            if (isset($validated['ID_RM'])) {
                $eResep->ID_RM = $validated['ID_RM'];
            }
            if (isset($validated['ID_DOKTER'])) {
                $eResep->ID_DOKTER = $validated['ID_DOKTER'];
            }
            if (isset($validated['ID_PASIEN'])) {
                $eResep->ID_PASIEN = $validated['ID_PASIEN'];
            }
            if (isset($validated['CATATAN_TAMBAHAN'])) {
                $eResep->CATATAN_TAMBAHAN = $validated['CATATAN_TAMBAHAN'];
            }
            if (isset($validated['STATUS_RESEP'])) {
                $eResep->STATUS_RESEP = $validated['STATUS_RESEP'];
            }

            // Handle foto upload
            if ($request->hasFile('FOTO')) {
                // Delete old foto if exists
                if ($eResep->FOTO && Storage::disk('public')->exists($eResep->FOTO)) {
                    Storage::disk('public')->delete($eResep->FOTO);
                }

                $file = $request->file('FOTO');
                $path = $file->store('e-resep', 'public');
                $eResep->FOTO = $path;
            }

            $eResep->save();

            return response()->json([
                'message' => 'E-Resep berhasil diperbarui',
                'data' => $eResep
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
     * Remove the specified e-resep from storage.
     */
    public function destroy(EResep $eResep)
    {
        try {
            // Delete foto if exists
            if ($eResep->FOTO && Storage::disk('public')->exists($eResep->FOTO)) {
                Storage::disk('public')->delete($eResep->FOTO);
            }

            $eResep->delete();

            return response()->json([
                'message' => 'E-Resep berhasil dihapus'
            ], 204);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
