<?php

namespace Tests\Feature;

use App\Models\JenisObat;
use App\Models\Obat;
use App\Models\EResep;
use App\Models\AntrianPengambilanObat;
use App\Models\DetailPengambilanAntrian;
use App\Models\DetailResep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test Jenis Obat API endpoints.
     */
    public function test_jenis_obat_endpoints(): void
    {
        // 1. Create (POST)
        $response = $this->postJson('/api/jenis-obat', [
            'JENIS_OBAT' => 'Tablet'
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.JENIS_OBAT', 'Tablet');

        $id = $response->json('data.ID_JENIS_OBAT');
        $this->assertNotNull($id);

        // 2. List (GET)
        $response = $this->getJson('/api/jenis-obat');
        $response->assertStatus(200)
                 ->assertJsonCount(1);

        // 3. Show (GET)
        $response = $this->getJson("/api/jenis-obat/{$id}");
        $response->assertStatus(200)
                 ->assertJsonPath('JENIS_OBAT', 'Tablet');

        // 4. Update (PUT)
        $response = $this->putJson("/api/jenis-obat/{$id}", [
            'JENIS_OBAT' => 'Kapsul'
        ]);
        $response->assertStatus(200)
                 ->assertJsonPath('JENIS_OBAT', 'Kapsul');

        // 5. Delete (DELETE)
        $response = $this->deleteJson("/api/jenis-obat/{$id}");
        $response->assertStatus(204);

        // Verify deleted
        $response = $this->getJson("/api/jenis-obat/{$id}");
        $response->assertStatus(404);
    }

    /**
     * Test Obat API endpoints.
     */
    public function test_obat_endpoints(): void
    {
        // Pre-requisite: Jenis Obat
        $jenisObat = JenisObat::create(['JENIS_OBAT' => 'Cair']);

        // 1. Create (POST)
        $response = $this->postJson('/api/obat', [
            'ID_JENIS_OBAT' => $jenisObat->ID_JENIS_OBAT,
            'NAMA_OBAT' => 'Obat Batuk Hitam 100ml',
            'STOK' => 50,
            'EXPIRED_DATE' => '2026-12-31',
            'HARGA_JUAL' => 15000,
            'HARGA_BELI' => 10000,
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.NAMA_OBAT', 'Obat Batuk Hitam 100ml');

        $id = $response->json('data.ID_OBAT');

        // 2. List (GET)
        $response = $this->getJson('/api/obat');
        $response->assertStatus(200)
                 ->assertJsonCount(1);

        // 3. Show (GET)
        $response = $this->getJson("/api/obat/{$id}");
        $response->assertStatus(200)
                 ->assertJsonPath('NAMA_OBAT', 'Obat Batuk Hitam 100ml');

        // 4. Update (PUT)
        $response = $this->putJson("/api/obat/{$id}", [
            'NAMA_OBAT' => 'Obat Batuk Hitam Premium',
            'STOK' => 60,
        ]);
        $response->assertStatus(200)
                 ->assertJsonPath('data.NAMA_OBAT', 'Obat Batuk Hitam Premium')
                 ->assertJsonPath('data.STOK', 60);

        // 5. Delete (DELETE)
        $response = $this->deleteJson("/api/obat/{$id}");
        $response->assertStatus(204);

        // Verify deleted
        $response = $this->getJson("/api/obat/{$id}");
        $response->assertStatus(404);
    }

    /**
     * Test E-Resep API endpoints.
     */
    public function test_e_resep_endpoints(): void
    {
        // 1. Create (POST)
        $response = $this->postJson('/api/e-resep', [
            'ID_RM' => 12345,
            'ID_DOKTER' => 1,
            'ID_PASIEN' => 100,
            'CATATAN_TAMBAHAN' => 'Diminum sesudah makan',
            'STATUS_RESEP' => 'AKTIF',
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.CATATAN_TAMBAHAN', 'Diminum sesudah makan');

        $id = $response->json('data.ID_RESEP');

        // 2. List (GET)
        $response = $this->getJson('/api/e-resep');
        $response->assertStatus(200)
                 ->assertJsonCount(1);

        // 3. Show (GET)
        $response = $this->getJson("/api/e-resep/{$id}");
        $response->assertStatus(200)
                 ->assertJsonPath('CATATAN_TAMBAHAN', 'Diminum sesudah makan');

        // 4. Update (PUT)
        $response = $this->putJson("/api/e-resep/{$id}", [
            'CATATAN_TAMBAHAN' => 'Diminum sebelum tidur',
            'STATUS_RESEP' => 'SELESAI',
        ]);
        $response->assertStatus(200)
                 ->assertJsonPath('data.CATATAN_TAMBAHAN', 'Diminum sebelum tidur')
                 ->assertJsonPath('data.STATUS_RESEP', 'SELESAI');

        // 5. Delete (DELETE)
        $response = $this->deleteJson("/api/e-resep/{$id}");
        $response->assertStatus(204);

        // Verify deleted
        $response = $this->getJson("/api/e-resep/{$id}");
        $response->assertStatus(404);
    }

    /**
     * Test Antrian Pengambilan Obat API endpoints.
     */
    public function test_antrian_pengambilan_obat_endpoints(): void
    {
        // Pre-requisites: E-Resep
        $resep = EResep::create([
            'ID_RM' => 12345,
            'ID_DOKTER' => 1,
            'ID_PASIEN' => 100,
            'STATUS_RESEP' => 'AKTIF'
        ]);

        // 1. Create (POST)
        $response = $this->postJson('/api/antrian-pengambilan-obat', [
            'ID_RESEP' => $resep->ID_RESEP,
            'NOMOR_ANTRIAN' => 'A001',
            'STATUS' => 'MENUNGGU',
            'ID_DOKTER' => 1
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.NOMOR_ANTRIAN', 'A001');

        $id = $response->json('data.ID_ANTRIAN');

        // 2. List (GET)
        $response = $this->getJson('/api/antrian-pengambilan-obat');
        $response->assertStatus(200)
                 ->assertJsonCount(1);

        // 3. Show (GET)
        $response = $this->getJson("/api/antrian-pengambilan-obat/{$id}");
        $response->assertStatus(200)
                 ->assertJsonPath('NOMOR_ANTRIAN', 'A001');

        // 4. Update (PUT)
        $response = $this->putJson("/api/antrian-pengambilan-obat/{$id}", [
            'STATUS' => 'SELESAI'
        ]);
        $response->assertStatus(200)
                 ->assertJsonPath('STATUS', 'SELESAI');

        // 5. Delete (DELETE)
        $response = $this->deleteJson("/api/antrian-pengambilan-obat/{$id}");
        $response->assertStatus(204);

        // Verify deleted
        $response = $this->getJson("/api/antrian-pengambilan-obat/{$id}");
        $response->assertStatus(404);
    }

    /**
     * Test Detail Pengambilan Antrian API endpoints.
     */
    public function test_detail_pengambilan_antrian_endpoints(): void
    {
        // Pre-requisites: Jenis Obat, Obat, E-Resep, Antrian
        $jenisObat = JenisObat::create(['JENIS_OBAT' => 'Tablet']);
        $obat = Obat::create([
            'ID_JENIS_OBAT' => $jenisObat->ID_JENIS_OBAT,
            'NAMA_OBAT' => 'Paracetamol 500mg',
            'STOK' => 100,
        ]);
        $resep = EResep::create([
            'ID_RM' => 12345,
            'ID_DOKTER' => 1,
            'ID_PASIEN' => 100,
            'STATUS_RESEP' => 'AKTIF'
        ]);
        $antrian = AntrianPengambilanObat::create([
            'ID_RESEP' => $resep->ID_RESEP,
            'NOMOR_ANTRIAN' => 'A001',
            'STATUS' => 'MENUNGGU'
        ]);

        // 1. Create (POST)
        $response = $this->postJson('/api/detail-pengambilan-antrian', [
            'ID_ANTRIAN' => $antrian->ID_ANTRIAN,
            'ID_OBAT' => $obat->ID_OBAT
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.ID_ANTRIAN', $antrian->ID_ANTRIAN)
                 ->assertJsonPath('data.ID_OBAT', $obat->ID_OBAT);

        $id = $response->json('data.ID_DETAIL');

        // 2. List (GET)
        $response = $this->getJson('/api/detail-pengambilan-antrian');
        $response->assertStatus(200)
                 ->assertJsonCount(1);

        // 3. Show (GET)
        $response = $this->getJson("/api/detail-pengambilan-antrian/{$id}");
        $response->assertStatus(200)
                 ->assertJsonPath('ID_DETAIL', $id);

        // 4. Update (PUT)
        $obat2 = Obat::create([
            'ID_JENIS_OBAT' => $jenisObat->ID_JENIS_OBAT,
            'NAMA_OBAT' => 'Amoxicillin 500mg',
            'STOK' => 50,
        ]);
        $response = $this->putJson("/api/detail-pengambilan-antrian/{$id}", [
            'ID_OBAT' => $obat2->ID_OBAT
        ]);
        $response->assertStatus(200)
                 ->assertJsonPath('ID_OBAT', $obat2->ID_OBAT);

        // 5. Delete (DELETE)
        $response = $this->deleteJson("/api/detail-pengambilan-antrian/{$id}");
        $response->assertStatus(204);

        // Verify deleted
        $response = $this->getJson("/api/detail-pengambilan-antrian/{$id}");
        $response->assertStatus(404);
    }

    /**
     * Test Detail Resep API endpoints.
     */
    public function test_detail_resep_endpoints(): void
    {
        // Pre-requisites: Jenis Obat, Obat, E-Resep
        $jenisObat = JenisObat::create(['JENIS_OBAT' => 'Tablet']);
        $obat = Obat::create([
            'ID_JENIS_OBAT' => $jenisObat->ID_JENIS_OBAT,
            'NAMA_OBAT' => 'Paracetamol 500mg',
            'STOK' => 100,
        ]);
        $resep = EResep::create([
            'ID_RM' => 12345,
            'ID_DOKTER' => 1,
            'ID_PASIEN' => 100,
            'STATUS_RESEP' => 'AKTIF'
        ]);

        // 1. Create (POST)
        $response = $this->postJson('/api/detail-resep', [
            'ID_RESEP' => $resep->ID_RESEP,
            'ID_OBAT' => $obat->ID_OBAT,
            'DOSIS' => '3x1',
            'ATURAN_PAKAI' => 'Sesudah Makan',
            'JUMLAH' => 10
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.ID_RESEP', $resep->ID_RESEP)
                 ->assertJsonPath('data.ID_OBAT', $obat->ID_OBAT)
                 ->assertJsonPath('data.DOSIS', '3x1');

        $id = $response->json('data.ID_DETAIL');

        // 2. List (GET)
        $response = $this->getJson('/api/detail-resep');
        $response->assertStatus(200)
                 ->assertJsonCount(1);

        // 3. Show (GET)
        $response = $this->getJson("/api/detail-resep/{$id}");
        $response->assertStatus(200)
                 ->assertJsonPath('ID_DETAIL', $id);

        // 4. Update (PUT)
        $response = $this->putJson("/api/detail-resep/{$id}", [
            'DOSIS' => '2x1',
            'JUMLAH' => 15
        ]);
        $response->assertStatus(200)
                 ->assertJsonPath('data.DOSIS', '2x1')
                 ->assertJsonPath('data.JUMLAH', 15);

        // 5. Delete (DELETE)
        $response = $this->deleteJson("/api/detail-resep/{$id}");
        $response->assertStatus(204);

        // Verify deleted
        $response = $this->getJson("/api/detail-resep/{$id}");
        $response->assertStatus(404);
    }
}
