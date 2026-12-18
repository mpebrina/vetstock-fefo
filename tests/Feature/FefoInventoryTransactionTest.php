<?php

namespace Tests\Feature;

use App\Models\KategoriObat;
use App\Models\Obat;
use App\Models\SatuanObat;
use App\Models\StokMutasi;
use App\Models\StokObat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FefoInventoryTransactionTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleObat(string $kode = 'OBT-001', string $nama = 'Anthel Cat'): Obat
    {
        $kategori = KategoriObat::firstOrCreate(['nama' => 'Antiparasit']);
        $satuan = SatuanObat::firstOrCreate(['nama' => 'Tablet']);

        return Obat::create([
            'kode_obat' => $kode,
            'nama_obat' => $nama,
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'harga' => 15000,
            'stok_minimum' => 20,
        ]);
    }

    public function test_stok_masuk_creates_batch_and_logs_mutasi_masuk(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obat = $this->createSampleObat();
        $expiredDate = now()->addDays(120)->toDateString();
        $masukDate = now()->toDateString();

        $this->actingAs($user)->get(route('stok.masuk.create'))->assertOk();

        $response = $this->actingAs($user)->post(route('stok.masuk.store'), [
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-NEW-001',
            'tanggal_masuk' => $masukDate,
            'tanggal_expired' => $expiredDate,
            'jumlah' => 40,
            'keterangan' => 'Pengadaan rutin klinik',
        ]);

        $response->assertRedirect(route('stok.index'))
            ->assertSessionHas('success');

        $batch = StokObat::where('nomor_batch', 'AC-NEW-001')->firstOrFail();
        $this->assertSame(40, $batch->jumlah);
        $this->assertSame($expiredDate, $batch->tanggal_expired->toDateString());

        $this->assertDatabaseHas('stok_mutasi', [
            'obat_id' => $obat->id,
            'stok_obat_id' => $batch->id,
            'tipe' => 'masuk',
            'jumlah' => 40,
            'nomor_batch' => 'AC-NEW-001',
            'user_id' => $user->id,
            'keterangan' => 'Pengadaan rutin klinik',
        ]);

        // Expired date today or past must be rejected
        $this->actingAs($user)->from(route('stok.masuk.create'))->post(route('stok.masuk.store'), [
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-BAD-EXP',
            'tanggal_expired' => now()->toDateString(),
            'jumlah' => 10,
        ])->assertRedirect(route('stok.masuk.create'))
            ->assertSessionHasErrors('tanggal_expired');
    }

    public function test_fefo_skips_expired_respects_tie_breaker_splits_across_batches_and_preserves_zero_balance_batch(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obat = $this->createSampleObat();
        $sameExpired = now()->addDays(12)->toDateString();

        // 1. Expired batch -> MUST NEVER be touched
        $batchExpired = StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-2025-001',
            'jumlah' => 15,
            'tanggal_masuk' => now()->subDays(240)->toDateString(),
            'tanggal_expired' => now()->subDays(15)->toDateString(),
        ]);

        // 2. Same expired date, entered LATER -> Priority #2
        $batchTieNew = StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-2026-003',
            'jumlah' => 25,
            'tanggal_masuk' => now()->subDays(20)->toDateString(),
            'tanggal_expired' => $sameExpired,
        ]);

        // 3. Same expired date, entered EARLIER -> Priority #1
        $batchTieOld = StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-2026-002',
            'jumlah' => 20,
            'tanggal_masuk' => now()->subDays(45)->toDateString(),
            'tanggal_expired' => $sameExpired,
        ]);

        // 4. Safe batch (> 30 days) -> Priority #3
        $batchSafe = StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-2026-004',
            'jumlah' => 50,
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'tanggal_expired' => now()->addDays(180)->toDateString(),
        ]);

        // Verify live FEFO preview JSON endpoint for Q = 30 (requires split across #1 and #2)
        $previewResponse = $this->actingAs($user)->getJson(route('stok.preview-fefo', [
            'obat_id' => $obat->id,
            'jumlah' => 30,
        ]));

        $previewResponse->assertOk()
            ->assertJson([
                'jumlah_diminta' => 30,
                'total_layak_pakai' => 95,
                'total_expired' => 15,
                'jumlah_batch_expired' => 1,
                'cukup' => true,
                'split_batch' => true,
            ])
            ->assertJsonPath('alokasi.0.nomor_batch', 'AC-2026-002')
            ->assertJsonPath('alokasi.0.akan_dipotong', 20)
            ->assertJsonPath('alokasi.0.sisa_setelah_potong', 0)
            ->assertJsonPath('alokasi.1.nomor_batch', 'AC-2026-003')
            ->assertJsonPath('alokasi.1.akan_dipotong', 10)
            ->assertJsonPath('alokasi.1.sisa_setelah_potong', 15)
            ->assertJsonPath('alokasi.2.nomor_batch', 'AC-2026-004')
            ->assertJsonPath('alokasi.2.akan_dipotong', 0);

        // Execute FEFO stock out Q = 30
        $outResponse = $this->actingAs($user)->post(route('stok.keluar.store'), [
            'obat_id' => $obat->id,
            'jumlah' => 30,
            'keterangan' => 'Resep pasien kucing poli 1',
        ]);

        $outResponse->assertRedirect(route('stok.index'))
            ->assertSessionHas('success');

        // Expired batch untouched
        $this->assertSame(15, $batchExpired->fresh()->jumlah);

        // Priority #1 deducted to 0 and STILL EXISTS in stok_obat (not deleted)
        $this->assertDatabaseHas('stok_obat', ['id' => $batchTieOld->id, 'jumlah' => 0]);

        // Priority #2 split-deducted by remaining 10 -> 15 left
        $this->assertSame(15, $batchTieNew->fresh()->jumlah);

        // Priority #3 untouched
        $this->assertSame(50, $batchSafe->fresh()->jumlah);

        // Two separate stok_mutasi rows with tipe = keluar recorded
        $this->assertDatabaseHas('stok_mutasi', [
            'obat_id' => $obat->id,
            'stok_obat_id' => $batchTieOld->id,
            'tipe' => 'keluar',
            'jumlah' => 20,
            'nomor_batch' => 'AC-2026-002',
            'user_id' => $user->id,
            'keterangan' => 'Resep pasien kucing poli 1',
        ]);

        $this->assertDatabaseHas('stok_mutasi', [
            'obat_id' => $obat->id,
            'stok_obat_id' => $batchTieNew->id,
            'tipe' => 'keluar',
            'jumlah' => 10,
            'nomor_batch' => 'AC-2026-003',
            'user_id' => $user->id,
            'keterangan' => 'Resep pasien kucing poli 1',
        ]);

        $this->assertSame(2, StokMutasi::where('tipe', 'keluar')->count());
    }

    public function test_fefo_tie_breaker_uses_created_at_when_expired_and_entry_dates_match(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obat = $this->createSampleObat('OBT-002', 'Amoxicillin Vet');
        $sameExpired = now()->addDays(45)->toDateString();
        $sameMasuk = now()->toDateString();

        $batchLater = StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AMX-LATER',
            'jumlah' => 10,
            'tanggal_masuk' => $sameMasuk,
            'tanggal_expired' => $sameExpired,
        ]);
        $batchLater->forceFill(['created_at' => now()->subMinutes(5)])->save();

        $batchEarlier = StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AMX-EARLIER',
            'jumlah' => 10,
            'tanggal_masuk' => $sameMasuk,
            'tanggal_expired' => $sameExpired,
        ]);
        $batchEarlier->forceFill(['created_at' => now()->subMinutes(30)])->save();

        $this->actingAs($user)->post(route('stok.keluar.store'), [
            'obat_id' => $obat->id,
            'jumlah' => 6,
            'keterangan' => 'Uji tie-breaker created_at',
        ])->assertRedirect(route('stok.index'));

        $this->assertSame(4, $batchEarlier->fresh()->jumlah);
        $this->assertSame(10, $batchLater->fresh()->jumlah);
    }

    public function test_fefo_rejects_and_rolls_back_when_quantity_exceeds_non_expired_stock(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obat = $this->createSampleObat();

        // 50 expired + 20 valid = 70 total active, ONLY 20 layak pakai
        $batchExpired = StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-EXP-ONLY',
            'jumlah' => 50,
            'tanggal_masuk' => now()->subDays(180)->toDateString(),
            'tanggal_expired' => now()->subDays(1)->toDateString(),
        ]);

        $batchValid = StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-VALID',
            'jumlah' => 20,
            'tanggal_masuk' => now()->subDays(10)->toDateString(),
            'tanggal_expired' => now()->addDays(60)->toDateString(),
        ]);

        // Request 30 -> exceeds 20 layak pakai (must NOT touch expired batch!)
        $this->actingAs($user)->from(route('stok.keluar.create'))->post(route('stok.keluar.store'), [
            'obat_id' => $obat->id,
            'jumlah' => 30,
            'keterangan' => 'Permintaan melebihi stok layak',
        ])->assertRedirect(route('stok.keluar.create'))
            ->assertSessionHasErrors('jumlah');

        // Full rollback: zero changes in stok_obat and zero keluar mutations
        $this->assertSame(50, $batchExpired->fresh()->jumlah);
        $this->assertSame(20, $batchValid->fresh()->jumlah);
        $this->assertSame(0, StokMutasi::where('tipe', 'keluar')->count());

        // Preview also reports cukup = false
        $this->actingAs($user)->getJson(route('stok.preview-fefo', [
            'obat_id' => $obat->id,
            'jumlah' => 30,
        ]))->assertOk()->assertJson([
            'total_layak_pakai' => 20,
            'total_expired' => 50,
            'cukup' => false,
        ]);
    }

    public function test_mutasi_history_supports_type_date_range_and_search_filters(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obatA = $this->createSampleObat('OBT-001', 'Anthel Cat');
        $obatB = $this->createSampleObat('OBT-002', 'Vaksin Rabies');

        $batchA = StokObat::create([
            'obat_id' => $obatA->id,
            'nomor_batch' => 'AC-001',
            'jumlah' => 10,
            'tanggal_masuk' => '2026-11-10',
            'tanggal_expired' => '2027-06-01',
        ]);

        $batchB = StokObat::create([
            'obat_id' => $obatB->id,
            'nomor_batch' => 'VRB-001',
            'jumlah' => 20,
            'tanggal_masuk' => '2026-12-10',
            'tanggal_expired' => '2027-08-01',
        ]);

        StokMutasi::create([
            'obat_id' => $obatA->id,
            'stok_obat_id' => $batchA->id,
            'tipe' => 'masuk',
            'jumlah' => 30,
            'nomor_batch' => 'AC-001',
            'tanggal_expired' => '2027-06-01',
            'keterangan' => 'Masuk November',
            'user_id' => $user->id,
            'tanggal' => '2026-11-10',
        ]);

        StokMutasi::create([
            'obat_id' => $obatA->id,
            'stok_obat_id' => $batchA->id,
            'tipe' => 'keluar',
            'jumlah' => 20,
            'nomor_batch' => 'AC-001',
            'tanggal_expired' => '2027-06-01',
            'keterangan' => 'Keluar Desember',
            'user_id' => $user->id,
            'tanggal' => '2026-12-12',
        ]);

        StokMutasi::create([
            'obat_id' => $obatB->id,
            'stok_obat_id' => $batchB->id,
            'tipe' => 'masuk',
            'jumlah' => 20,
            'nomor_batch' => 'VRB-001',
            'tanggal_expired' => '2027-08-01',
            'keterangan' => 'Masuk Vaksin',
            'user_id' => $user->id,
            'tanggal' => '2026-12-10',
        ]);

        // Filter by tipe = keluar
        $this->actingAs($user)->get(route('mutasi.index', ['tipe' => 'keluar']))
            ->assertOk()
            ->assertViewHas('totalKeluar', 20)
            ->assertViewHas('totalMasuk', 0)
            ->assertSee('Keluar Desember')
            ->assertDontSee('Masuk Vaksin');

        // Filter by date range (December only)
        $this->actingAs($user)->get(route('mutasi.index', [
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-31',
        ]))->assertOk()
            ->assertViewHas('totalTransaksi', 2)
            ->assertSee('Masuk Vaksin')
            ->assertSee('Keluar Desember')
            ->assertDontSee('Masuk November');

        // Search by batch number
        $this->actingAs($user)->get(route('mutasi.index', ['search' => 'VRB-001']))
            ->assertOk()
            ->assertViewHas('totalTransaksi', 1)
            ->assertSee('Vaksin Rabies')
            ->assertDontSee('Anthel Cat');
    }
}
