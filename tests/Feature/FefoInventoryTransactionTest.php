<?php

namespace Tests\Feature;

use App\Models\KategoriObat;
use App\Models\Obat;
use App\Models\SatuanObat;
use App\Models\StokMutasi;
use App\Models\StokObat;
use App\Models\User;
use App\Support\Qty;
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
        $this->assertSame(40.0, $batch->jumlah);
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

    public function test_stok_masuk_without_nomor_batch_auto_generates_sequential_internal_batch_code(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obat = $this->createSampleObat('OBT-AUTO', 'Vitamin Kucing');
        $expiredDate = now()->addDays(90)->toDateString();

        $expectedBatch1 = 'AUTO-'.now()->format('Ymd').'-001';
        $expectedBatch2 = 'AUTO-'.now()->format('Ymd').'-002';

        // Input pertama tanpa nomor_batch (kosong)
        $this->actingAs($user)->post(route('stok.masuk.store'), [
            'obat_id' => $obat->id,
            'nomor_batch' => '',
            'tanggal_expired' => $expiredDate,
            'jumlah' => 12.5,
            'keterangan' => 'Kemasan tanpa cetak nomor batch',
        ])->assertRedirect(route('stok.index'))
            ->assertSessionHas('success');

        $batch1 = StokObat::where('nomor_batch', $expectedBatch1)->firstOrFail();
        $this->assertSame(12.5, $batch1->jumlah);

        $this->assertDatabaseHas('stok_mutasi', [
            'obat_id' => $obat->id,
            'stok_obat_id' => $batch1->id,
            'tipe' => 'masuk',
            'jumlah' => 12.5,
            'nomor_batch' => $expectedBatch1,
            'user_id' => $user->id,
        ]);

        // Input kedua tanpa field nomor_batch -> harus lanjut ke 002
        $this->actingAs($user)->post(route('stok.masuk.store'), [
            'obat_id' => $obat->id,
            'tanggal_expired' => $expiredDate,
            'jumlah' => 5,
        ])->assertRedirect(route('stok.index'))
            ->assertSessionHas('success');

        $batch2 = StokObat::where('nomor_batch', $expectedBatch2)->firstOrFail();
        $this->assertSame(5.0, $batch2->jumlah);

        $this->assertDatabaseHas('stok_mutasi', [
            'obat_id' => $obat->id,
            'stok_obat_id' => $batch2->id,
            'tipe' => 'masuk',
            'jumlah' => 5,
            'nomor_batch' => $expectedBatch2,
            'user_id' => $user->id,
        ]);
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
        $this->assertSame(15.0, $batchExpired->fresh()->jumlah);

        // Priority #1 deducted to 0 and STILL EXISTS in stok_obat (not deleted)
        $this->assertDatabaseHas('stok_obat', ['id' => $batchTieOld->id, 'jumlah' => 0]);

        // Priority #2 split-deducted by remaining 10 -> 15 left
        $this->assertSame(15.0, $batchTieNew->fresh()->jumlah);

        // Priority #3 untouched
        $this->assertSame(50.0, $batchSafe->fresh()->jumlah);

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

        $this->assertSame(4.0, $batchEarlier->fresh()->jumlah);
        $this->assertSame(10.0, $batchLater->fresh()->jumlah);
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
        $this->assertSame(50.0, $batchExpired->fresh()->jumlah);
        $this->assertSame(20.0, $batchValid->fresh()->jumlah);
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
            ->assertViewHas('totalKeluar', 20.0)
            ->assertViewHas('totalMasuk', 0.0)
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

    public function test_qty_formatter_strips_unnecessary_trailing_zeros(): void
    {
        $this->assertSame('15', Qty::format(15.00));
        $this->assertSame('14.5', Qty::format(14.50));
        $this->assertSame('14.75', Qty::format(14.75));
        $this->assertSame('20', Qty::format('20.00'));
        $this->assertSame('0.5', Qty::format(0.5));
        $this->assertSame('1,250.5', Qty::format(1250.50));
        $this->assertSame('0', Qty::format(-0.0));
        $this->assertSame('1250.5', Qty::input(1250.50));
        $this->assertSame('15', Qty::input(15.00));
    }

    public function test_decimal_stok_masuk_and_fefo_keluar_support_fractions_and_avoid_float_drift(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obat = $this->createSampleObat('OBT-DEC', 'Doxycycline Vet');

        // Stok masuk desimal 10.5 dan 5.25
        $this->actingAs($user)->post(route('stok.masuk.store'), [
            'obat_id' => $obat->id,
            'nomor_batch' => 'DOX-01',
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'tanggal_expired' => now()->addDays(20)->toDateString(),
            'jumlah' => 10.5,
            'keterangan' => 'Masuk batch 1 desimal',
        ])->assertRedirect(route('stok.index'));

        $this->actingAs($user)->post(route('stok.masuk.store'), [
            'obat_id' => $obat->id,
            'nomor_batch' => 'DOX-02',
            'tanggal_masuk' => now()->subDays(2)->toDateString(),
            'tanggal_expired' => now()->addDays(90)->toDateString(),
            'jumlah' => 5.25,
            'keterangan' => 'Masuk batch 2 desimal',
        ])->assertRedirect(route('stok.index'));

        // Keluar split-batch desimal 12.75 -> DOX-01 habis (0), DOX-02 sisa 3.0
        $this->actingAs($user)->post(route('stok.keluar.store'), [
            'obat_id' => $obat->id,
            'jumlah' => 12.75,
            'keterangan' => 'Dosis pecahan klinik',
        ])->assertRedirect(route('stok.index'))
            ->assertSessionHas('success');

        $batch1 = StokObat::where('nomor_batch', 'DOX-01')->firstOrFail();
        $batch2 = StokObat::where('nomor_batch', 'DOX-02')->firstOrFail();

        $this->assertSame(0.0, $batch1->jumlah);
        $this->assertSame(3.0, $batch2->jumlah);

        // Uji bebas floating-point drift (3.0 - 0.1 - 0.2 - 2.7 === 0.0)
        $this->actingAs($user)->post(route('stok.keluar.store'), [
            'obat_id' => $obat->id,
            'jumlah' => 0.1,
        ])->assertRedirect(route('stok.index'));

        $this->actingAs($user)->post(route('stok.keluar.store'), [
            'obat_id' => $obat->id,
            'jumlah' => 0.2,
        ])->assertRedirect(route('stok.index'));

        $this->assertSame(2.7, $batch2->fresh()->jumlah);

        $this->actingAs($user)->post(route('stok.keluar.store'), [
            'obat_id' => $obat->id,
            'jumlah' => 2.7,
        ])->assertRedirect(route('stok.index'));

        $this->assertSame(0.0, $batch2->fresh()->jumlah);
    }

    public function test_pengeluaran_racikan_multi_obat_supports_decimals_fefo_split_batch_and_auto_keterangan(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obatA = $this->createSampleObat('OBT-R01', 'Amoxicillin Vet');
        $obatB = $this->createSampleObat('OBT-R02', 'Vitamin B Complex');

        // Obat A: 1 expired (harus dilewati) + 1 layak (20)
        $batchAExp = StokObat::create([
            'obat_id' => $obatA->id,
            'nomor_batch' => 'AMX-EXP',
            'jumlah' => 10,
            'tanggal_masuk' => now()->subDays(120)->toDateString(),
            'tanggal_expired' => now()->subDays(5)->toDateString(),
        ]);

        $batchAValid = StokObat::create([
            'obat_id' => $obatA->id,
            'nomor_batch' => 'AMX-001',
            'jumlah' => 20,
            'tanggal_masuk' => now()->subDays(10)->toDateString(),
            'tanggal_expired' => now()->addDays(45)->toDateString(),
        ]);

        // Obat B: 2 batch layak untuk split batch desimal (1 + 5 -> minta 1.5 -> 0 dan 4.5)
        $batchB1 = StokObat::create([
            'obat_id' => $obatB->id,
            'nomor_batch' => 'VIT-001',
            'jumlah' => 1,
            'tanggal_masuk' => now()->subDays(30)->toDateString(),
            'tanggal_expired' => now()->addDays(15)->toDateString(),
        ]);

        $batchB2 = StokObat::create([
            'obat_id' => $obatB->id,
            'nomor_batch' => 'VIT-002',
            'jumlah' => 5,
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'tanggal_expired' => now()->addDays(120)->toDateString(),
        ]);

        // Uji preview JSON racikan terlebih dahulu
        $this->actingAs($user)->postJson(route('stok.preview-racikan-fefo'), [
            'items' => [
                ['obat_id' => $obatA->id, 'jumlah' => 0.5],
                ['obat_id' => $obatB->id, 'jumlah' => 1.5],
            ],
        ])->assertOk()
            ->assertJson([
                'has_duplicate' => false,
                'semua_cukup' => true,
            ])
            ->assertJsonPath('items.0.jumlah_batch_expired', 1)
            ->assertJsonPath('items.0.alokasi.0.akan_dipotong', 0.5)
            ->assertJsonPath('items.1.split_batch', true)
            ->assertJsonPath('items.1.alokasi.0.akan_dipotong', 1)
            ->assertJsonPath('items.1.alokasi.1.akan_dipotong', 0.5);

        // Eksekusi pengeluaran racikan
        $response = $this->actingAs($user)->post(route('stok.keluar.racikan.store'), [
            'mode' => 'racikan',
            'nama_racikan' => 'Racikan Antibiotik Kucing',
            'hasil_racikan' => '10 Kapsul',
            'items' => [
                ['obat_id' => $obatA->id, 'jumlah' => 0.5],
                ['obat_id' => $obatB->id, 'jumlah' => 1.5],
            ],
        ]);

        $response->assertRedirect(route('stok.index'))
            ->assertSessionHas('success');

        // Expired untouched, Obat A terpotong 0.5 -> 19.5
        $this->assertSame(10.0, $batchAExp->fresh()->jumlah);
        $this->assertSame(19.5, $batchAValid->fresh()->jumlah);

        // Obat B split batch: VIT-001 -> 0, VIT-002 -> 4.5
        $this->assertSame(0.0, $batchB1->fresh()->jumlah);
        $this->assertSame(4.5, $batchB2->fresh()->jumlah);

        // Cek 3 baris mutasi keluar memiliki keterangan otomatis [Racikan] ... dan kode_referensi yang sama
        $expectedKeterangan = '[Racikan] Racikan Antibiotik Kucing (10 Kapsul)';
        $expectedKodePrefix = 'RCK-'.now()->format('Ymd').'-001';
        $mutasiKeluar = StokMutasi::where('tipe', 'keluar')->get();

        $this->assertCount(3, $mutasiKeluar);
        $this->assertTrue($mutasiKeluar->every(fn (StokMutasi $m): bool => $m->keterangan === $expectedKeterangan));
        $this->assertTrue($mutasiKeluar->every(fn (StokMutasi $m): bool => $m->kode_referensi === $expectedKodePrefix));

        // Pastikan tampilan angka desimal bersih (19.5 dan 4.5, bukan 19.50 atau 20.00)
        $this->actingAs($user)->get(route('stok.index'))
            ->assertOk()
            ->assertSee('19.5')
            ->assertSee('4.5');
    }

    public function test_riwayat_mutasi_groups_racikan_by_kode_referensi_and_supports_filters_and_search(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obatA = $this->createSampleObat('OBT-G01', 'Amoxicillin Vet');
        $obatB = $this->createSampleObat('OBT-G02', 'Vitamin B Complex');

        $batchA = StokObat::create([
            'obat_id' => $obatA->id,
            'nomor_batch' => 'AMX-G01',
            'jumlah' => 20,
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'tanggal_expired' => now()->addDays(60)->toDateString(),
        ]);

        $batchB = StokObat::create([
            'obat_id' => $obatB->id,
            'nomor_batch' => 'VIT-G01',
            'jumlah' => 20,
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'tanggal_expired' => now()->addDays(90)->toDateString(),
        ]);

        // 1 transaksi masuk biasa
        StokMutasi::create([
            'obat_id' => $obatA->id,
            'stok_obat_id' => $batchA->id,
            'tipe' => 'masuk',
            'jumlah' => 20,
            'nomor_batch' => 'AMX-G01',
            'tanggal_expired' => $batchA->tanggal_expired->toDateString(),
            'keterangan' => 'Stok awal masuk',
            'user_id' => $user->id,
            'tanggal' => now()->toDateString(),
        ]);

        // 1 transaksi keluar biasa (bukan racikan)
        $this->actingAs($user)->post(route('stok.keluar.store'), [
            'obat_id' => $obatA->id,
            'jumlah' => 2,
            'keterangan' => 'Pengeluaran tunggal reguler',
        ])->assertRedirect(route('stok.index'));

        // Racikan #1 (2 obat -> 2 baris stok_mutasi dengan kode RCK-YYYYMMDD-001)
        $this->actingAs($user)->post(route('stok.keluar.racikan.store'), [
            'mode' => 'racikan',
            'nama_racikan' => 'Obat Cacing Racikan',
            'hasil_racikan' => '3 Kapsul',
            'items' => [
                ['obat_id' => $obatA->id, 'jumlah' => 0.5],
                ['obat_id' => $obatB->id, 'jumlah' => 1.5],
            ],
        ])->assertRedirect(route('stok.index'));

        // Racikan #2 (kode harus increment ke RCK-YYYYMMDD-002)
        $this->actingAs($user)->post(route('stok.keluar.racikan.store'), [
            'mode' => 'racikan',
            'nama_racikan' => 'Racikan Flu Kucing',
            'hasil_racikan' => '6 Puyer',
            'items' => [
                ['obat_id' => $obatB->id, 'jumlah' => 1],
            ],
        ])->assertRedirect(route('stok.index'));

        $kode1 = 'RCK-'.now()->format('Ymd').'-001';
        $kode2 = 'RCK-'.now()->format('Ymd').'-002';

        $this->assertSame(2, StokMutasi::where('kode_referensi', $kode1)->count());
        $this->assertSame(1, StokMutasi::where('kode_referensi', $kode2)->count());

        // Halaman utama Riwayat Mutasi menggabungkan racikan per kode_referensi:
        // Total 4 transaksi (1 masuk + 1 keluar tunggal + 1 racikan #1 + 1 racikan #2), bukan 5 baris mentah!
        $this->actingAs($user)->get(route('mutasi.index'))
            ->assertOk()
            ->assertViewHas('totalTransaksi', 4)
            ->assertSee('Obat Cacing Racikan')
            ->assertSee($kode1)
            ->assertSee('2 obat')
            ->assertSee('3 Kapsul')
            ->assertSee('Lihat Rincian')
            ->assertSee($kode2);

        // Filter tipe = racikan -> hanya 2 transaksi racikan
        $this->actingAs($user)->get(route('mutasi.index', ['tipe' => 'racikan']))
            ->assertOk()
            ->assertViewHas('totalTransaksi', 2)
            ->assertSee('Obat Cacing Racikan')
            ->assertSee('Racikan Flu Kucing')
            ->assertDontSee('Pengeluaran tunggal reguler')
            ->assertDontSee('Stok awal masuk');

        // Filter tipe = keluar -> hanya 1 pengeluaran tunggal reguler (racikan terpisah)
        $this->actingAs($user)->get(route('mutasi.index', ['tipe' => 'keluar']))
            ->assertOk()
            ->assertViewHas('totalTransaksi', 1)
            ->assertSee('Pengeluaran tunggal reguler')
            ->assertDontSee('Obat Cacing Racikan');

        // Pencarian berdasarkan kode resep racikan -> tampil 1 grup lengkap beserta kedua obat penyusunnya
        $this->actingAs($user)->get(route('mutasi.index', ['search' => $kode1]))
            ->assertOk()
            ->assertViewHas('totalTransaksi', 1)
            ->assertSee('Obat Cacing Racikan')
            ->assertSee('AMX-G01')
            ->assertSee('VIT-G01')
            ->assertDontSee('Racikan Flu Kucing');

        // Pencarian berdasarkan nama racikan
        $this->actingAs($user)->get(route('mutasi.index', ['search' => 'Obat Cacing']))
            ->assertOk()
            ->assertViewHas('totalTransaksi', 1)
            ->assertSee($kode1);
    }

    public function test_pengeluaran_racikan_rejects_duplicate_obat(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obat = $this->createSampleObat('OBT-DUP', 'Anthel Cat');

        $batch = StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'DUP-001',
            'jumlah' => 20,
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'tanggal_expired' => now()->addDays(60)->toDateString(),
        ]);

        // Preview flags duplicate
        $this->actingAs($user)->postJson(route('stok.preview-racikan-fefo'), [
            'items' => [
                ['obat_id' => $obat->id, 'jumlah' => 0.5],
                ['obat_id' => $obat->id, 'jumlah' => 1],
            ],
        ])->assertOk()
            ->assertJson([
                'has_duplicate' => true,
                'semua_cukup' => false,
            ]);

        // Submit rejected by distinct validation
        $this->actingAs($user)->from(route('stok.keluar.create', ['mode' => 'racikan']))
            ->post(route('stok.keluar.racikan.store'), [
                'mode' => 'racikan',
                'nama_racikan' => 'Racikan Duplikat',
                'items' => [
                    ['obat_id' => $obat->id, 'jumlah' => 0.5],
                    ['obat_id' => $obat->id, 'jumlah' => 1],
                ],
            ])->assertSessionHasErrors('items.1.obat_id');

        $this->assertSame(20.0, $batch->fresh()->jumlah);
        $this->assertSame(0, StokMutasi::where('tipe', 'keluar')->count());
    }

    public function test_pengeluaran_racikan_rolls_back_all_deductions_when_any_obat_lacks_non_expired_stock(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $obatA = $this->createSampleObat('OBT-RB1', 'Antibiotik Kucing');
        $obatB = $this->createSampleObat('OBT-RB2', 'Antiparasit Kucing');

        // Obat A cukup (20)
        $batchA = StokObat::create([
            'obat_id' => $obatA->id,
            'nomor_batch' => 'RBA-001',
            'jumlah' => 20,
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'tanggal_expired' => now()->addDays(90)->toDateString(),
        ]);

        // Obat B hanya punya 5 layak + 50 expired (diminta 10 -> GAGAL!)
        $batchBValid = StokObat::create([
            'obat_id' => $obatB->id,
            'nomor_batch' => 'RBB-VALID',
            'jumlah' => 5,
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'tanggal_expired' => now()->addDays(90)->toDateString(),
        ]);

        $batchBExpired = StokObat::create([
            'obat_id' => $obatB->id,
            'nomor_batch' => 'RBB-EXP',
            'jumlah' => 50,
            'tanggal_masuk' => now()->subDays(200)->toDateString(),
            'tanggal_expired' => now()->subDays(2)->toDateString(),
        ]);

        $this->actingAs($user)->from(route('stok.keluar.create', ['mode' => 'racikan']))
            ->post(route('stok.keluar.racikan.store'), [
                'mode' => 'racikan',
                'nama_racikan' => 'Racikan Harus Rollback',
                'hasil_racikan' => '5 Kapsul',
                'items' => [
                    ['obat_id' => $obatA->id, 'jumlah' => 0.5],
                    ['obat_id' => $obatB->id, 'jumlah' => 10],
                ],
            ])->assertSessionHasErrors('items.1.jumlah');

        // Atomic rollback: Obat A TIDAK boleh ikut terpotong!
        $this->assertSame(20.0, $batchA->fresh()->jumlah);
        $this->assertSame(5.0, $batchBValid->fresh()->jumlah);
        $this->assertSame(50.0, $batchBExpired->fresh()->jumlah);
        $this->assertSame(0, StokMutasi::where('tipe', 'keluar')->count());
    }
}
