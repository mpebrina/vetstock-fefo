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

class DashboardAndMasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_kpi_summary_and_recent_mutations_without_early_warning_table_or_header_actions(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $kategori = KategoriObat::create(['nama' => 'Antiparasit']);
        $satuan = SatuanObat::create(['nama' => 'Tablet']);

        $obat = Obat::create([
            'kode_obat' => 'OBT-001',
            'nama_obat' => 'Anthel Cat',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'harga' => 15000,
            'stok_minimum' => 20,
        ]);

        StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-EXP',
            'jumlah' => 15,
            'tanggal_masuk' => now()->subDays(120)->toDateString(),
            'tanggal_expired' => now()->subDays(10)->toDateString(),
        ]);

        StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-WARN-1',
            'jumlah' => 20,
            'tanggal_masuk' => now()->subDays(40)->toDateString(),
            'tanggal_expired' => now()->addDays(10)->toDateString(),
        ]);

        StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-WARN-2',
            'jumlah' => 25,
            'tanggal_masuk' => now()->subDays(15)->toDateString(),
            'tanggal_expired' => now()->addDays(10)->toDateString(),
        ]);

        $batchAman = StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'AC-SAFE',
            'jumlah' => 50,
            'tanggal_masuk' => now()->subDays(3)->toDateString(),
            'tanggal_expired' => now()->addDays(120)->toDateString(),
        ]);

        for ($i = 1; $i <= 6; $i++) {
            StokMutasi::create([
                'obat_id' => $obat->id,
                'stok_obat_id' => $batchAman->id,
                'tipe' => 'masuk',
                'jumlah' => 10,
                'nomor_batch' => $i === 6 ? $batchAman->nomor_batch : "AC-HIST-{$i}",
                'tanggal_expired' => $batchAman->tanggal_expired->toDateString(),
                'keterangan' => "Stok masuk uji dashboard #{$i}",
                'user_id' => $user->id,
                'tanggal' => now()->subDays(6 - $i)->toDateString(),
            ]);
        }

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewHas('totalJenisObat', 1)
            ->assertViewHas('totalStokTersedia', 95.0)
            ->assertViewHas('batchWarningCount', 2)
            ->assertViewHas('batchExpiredCount', 1)
            ->assertViewHas('recentMutasi', fn ($mutasi): bool => $mutasi->count() === 5)
            ->assertSee('Total Jenis Obat')
            ->assertSee('Total Stok Tersedia')
            ->assertSee('Batch Warning')
            ->assertSee('Batch Expired')
            ->assertSee('Statistik Stok Masuk &amp; Keluar (6 Bulan)', false)
            ->assertSee('Mutasi Stok Terbaru')
            ->assertSee('Batch AC-SAFE')
            ->assertDontSee('Batch AC-HIST-1')
            ->assertDontSee('Tambah Obat')
            ->assertDontSee('Transaksi Stok')
            ->assertDontSee('Peringatan Dini Kedaluwarsa')
            ->assertDontSee('Monitoring Lengkap');
    }

    public function test_kategori_obat_full_crud_search_pagination_and_delete_guard(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        // Create
        $this->actingAs($user)->post(route('kategori.store'), [
            'nama' => 'Antibiotik',
            'deskripsi' => 'Untuk infeksi bakteri hewan',
        ])->assertRedirect(route('kategori.index'));

        $kategori = KategoriObat::where('nama', 'Antibiotik')->firstOrFail();

        // Show & Edit & Update
        $this->actingAs($user)->get(route('kategori.show', $kategori))->assertOk()->assertSee('Antibiotik');
        $this->actingAs($user)->get(route('kategori.edit', $kategori))->assertOk();

        $this->actingAs($user)->put(route('kategori.update', $kategori), [
            'nama' => 'Antibiotik Spektrum Luas',
            'deskripsi' => 'Deskripsi diperbarui',
        ])->assertRedirect(route('kategori.index'));

        $this->assertDatabaseHas('kategori_obat', ['id' => $kategori->id, 'nama' => 'Antibiotik Spektrum Luas']);

        // Search
        KategoriObat::create(['nama' => 'Vaksin']);
        $this->actingAs($user)->get(route('kategori.index', ['search' => 'Spektrum']))
            ->assertOk()
            ->assertSee('Antibiotik Spektrum Luas')
            ->assertDontSee('Vaksin');

        // Delete guard when referenced by Obat
        $satuan = SatuanObat::create(['nama' => 'Tablet']);
        Obat::create([
            'kode_obat' => 'OBT-100',
            'nama_obat' => 'Amox Vet',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'harga' => 10000,
            'stok_minimum' => 5,
        ]);

        $this->actingAs($user)->delete(route('kategori.destroy', $kategori))
            ->assertRedirect(route('kategori.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('kategori_obat', ['id' => $kategori->id]);

        // Delete unused category succeeds
        $unused = KategoriObat::where('nama', 'Vaksin')->firstOrFail();
        $this->actingAs($user)->delete(route('kategori.destroy', $unused))
            ->assertRedirect(route('kategori.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('kategori_obat', ['id' => $unused->id]);
    }

    public function test_satuan_obat_full_crud_search_and_delete_guard(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)->post(route('satuan.store'), [
            'nama' => 'Botol',
        ])->assertRedirect(route('satuan.index'));

        $satuan = SatuanObat::where('nama', 'Botol')->firstOrFail();

        $this->actingAs($user)->get(route('satuan.show', $satuan))->assertOk()->assertSee('Botol');
        $this->actingAs($user)->get(route('satuan.edit', $satuan))->assertOk();

        $this->actingAs($user)->put(route('satuan.update', $satuan), [
            'nama' => 'Botol 100ml',
        ])->assertRedirect(route('satuan.index'));

        $this->assertDatabaseHas('satuan_obat', ['id' => $satuan->id, 'nama' => 'Botol 100ml']);

        $unused = SatuanObat::create(['nama' => 'Sachet']);
        $this->actingAs($user)->get(route('satuan.index', ['search' => '100ml']))
            ->assertOk()
            ->assertSee('Botol 100ml')
            ->assertDontSee('Sachet');

        // Delete guard when referenced by Obat
        $kategori = KategoriObat::create(['nama' => 'Vitamin']);
        Obat::create([
            'kode_obat' => 'OBT-200',
            'nama_obat' => 'Vit Vet',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'harga' => 25000,
            'stok_minimum' => 5,
        ]);

        $this->actingAs($user)->delete(route('satuan.destroy', $satuan))
            ->assertRedirect(route('satuan.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('satuan_obat', ['id' => $satuan->id]);

        // Delete unused satuan succeeds
        $this->actingAs($user)->delete(route('satuan.destroy', $unused))
            ->assertRedirect(route('satuan.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('satuan_obat', ['id' => $unused->id]);
    }

    public function test_obat_full_crud_search_filters_and_stock_delete_guard(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $katA = KategoriObat::create(['nama' => 'Antiparasit']);
        $katB = KategoriObat::create(['nama' => 'Vaksin']);
        $satA = SatuanObat::create(['nama' => 'Tablet']);
        $satB = SatuanObat::create(['nama' => 'Vial']);

        // Create
        $this->actingAs($user)->post(route('obat.store'), [
            'kode_obat' => 'OBT-001',
            'nama_obat' => 'Anthel Cat',
            'kategori_id' => $katA->id,
            'satuan_id' => $satA->id,
            'deskripsi' => 'Obat cacing kucing',
            'harga' => 15000,
            'stok_minimum' => 20,
        ])->assertRedirect(route('obat.index'));

        $obatA = Obat::where('kode_obat', 'OBT-001')->firstOrFail();

        $obatB = Obat::create([
            'kode_obat' => 'OBT-002',
            'nama_obat' => 'Vaksin Rabies',
            'kategori_id' => $katB->id,
            'satuan_id' => $satB->id,
            'harga' => 95000,
            'stok_minimum' => 10,
        ]);

        // Show & Edit & Update
        $this->actingAs($user)->get(route('obat.show', $obatA))->assertOk()->assertSee('Anthel Cat');
        $this->actingAs($user)->get(route('obat.edit', $obatA))->assertOk();

        $this->actingAs($user)->put(route('obat.update', $obatA), [
            'kode_obat' => 'OBT-001',
            'nama_obat' => 'Anthel Cat Plus',
            'kategori_id' => $katA->id,
            'satuan_id' => $satA->id,
            'deskripsi' => 'Obat cacing kucing spektrum luas',
            'harga' => 18000,
            'stok_minimum' => 25,
        ])->assertRedirect(route('obat.index'));

        $this->assertDatabaseHas('obat', ['id' => $obatA->id, 'nama_obat' => 'Anthel Cat Plus', 'harga' => 18000]);

        // Consume flash message from update before testing filter HTML
        $this->actingAs($user)->get(route('obat.index'))->assertOk();

        // Filter by kategori & satuan & search
        $this->actingAs($user)->get(route('obat.index', ['kategori_id' => $katB->id]))
            ->assertOk()
            ->assertSee('Vaksin Rabies')
            ->assertDontSee('Anthel Cat Plus');

        $this->actingAs($user)->get(route('obat.index', ['satuan_id' => $satA->id]))
            ->assertOk()
            ->assertSee('Anthel Cat Plus')
            ->assertDontSee('Vaksin Rabies');

        $this->actingAs($user)->get(route('obat.index', ['search' => 'Rabies']))
            ->assertOk()
            ->assertSee('Vaksin Rabies')
            ->assertDontSee('Anthel Cat Plus');

        // Delete guard: obatA has batch in stok_obat -> MUST BE BLOCKED
        StokObat::create([
            'obat_id' => $obatA->id,
            'nomor_batch' => 'AC-001',
            'jumlah' => 10,
            'tanggal_masuk' => now()->toDateString(),
            'tanggal_expired' => now()->addDays(60)->toDateString(),
        ]);

        $this->actingAs($user)->delete(route('obat.destroy', $obatA))
            ->assertRedirect(route('obat.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('obat', ['id' => $obatA->id]);

        // Delete obat without stock/mutations -> MUST SUCCEED
        $this->actingAs($user)->delete(route('obat.destroy', $obatB))
            ->assertRedirect(route('obat.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('obat', ['id' => $obatB->id]);
    }
}
