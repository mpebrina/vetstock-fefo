<?php

namespace Tests\Feature;

use App\Models\KategoriObat;
use App\Models\Obat;
use App\Models\SatuanObat;
use App\Models\StokMutasi;
use App\Models\StokObat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MonitoringUsersAndLaporanTest extends TestCase
{
    use RefreshDatabase;

    private function seedBatchesForMonitoring(): array
    {
        $katA = KategoriObat::create(['nama' => 'Antiparasit']);
        $katB = KategoriObat::create(['nama' => 'Vaksin']);
        $sat = SatuanObat::create(['nama' => 'Tablet']);

        $obatA = Obat::create([
            'kode_obat' => 'OBT-001',
            'nama_obat' => 'Anthel Cat',
            'kategori_id' => $katA->id,
            'satuan_id' => $sat->id,
            'harga' => 15000,
            'stok_minimum' => 10,
        ]);

        $obatB = Obat::create([
            'kode_obat' => 'OBT-002',
            'nama_obat' => 'Vaksin Rabies',
            'kategori_id' => $katB->id,
            'satuan_id' => $sat->id,
            'harga' => 95000,
            'stok_minimum' => 5,
        ]);

        // Expired (-10 days)
        $bExpired = StokObat::create([
            'obat_id' => $obatA->id,
            'nomor_batch' => 'MON-EXP',
            'jumlah' => 10,
            'tanggal_masuk' => now()->subDays(120)->toDateString(),
            'tanggal_expired' => now()->subDays(10)->toDateString(),
        ]);

        // Critical (<= 7 days: +4 days)
        $bKritis = StokObat::create([
            'obat_id' => $obatA->id,
            'nomor_batch' => 'MON-KRITIS',
            'jumlah' => 12,
            'tanggal_masuk' => now()->subDays(40)->toDateString(),
            'tanggal_expired' => now()->addDays(4)->toDateString(),
        ]);

        // Warning (8-30 days: +18 days)
        $bWarning = StokObat::create([
            'obat_id' => $obatB->id,
            'nomor_batch' => 'MON-WARN',
            'jumlah' => 15,
            'tanggal_masuk' => now()->subDays(30)->toDateString(),
            'tanggal_expired' => now()->addDays(18)->toDateString(),
        ]);

        // Safe (> 30 days: +120 days)
        $bAman = StokObat::create([
            'obat_id' => $obatB->id,
            'nomor_batch' => 'MON-AMAN',
            'jumlah' => 40,
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'tanggal_expired' => now()->addDays(120)->toDateString(),
        ]);

        // Zero balance expired (must be ignored everywhere)
        StokObat::create([
            'obat_id' => $obatA->id,
            'nomor_batch' => 'MON-EMPTY',
            'jumlah' => 0,
            'tanggal_masuk' => now()->subDays(150)->toDateString(),
            'tanggal_expired' => now()->subDays(20)->toDateString(),
        ]);

        return compact('katA', 'katB', 'obatA', 'obatB', 'bExpired', 'bKritis', 'bWarning', 'bAman');
    }

    public function test_monitoring_kedaluwarsa_orders_fefo_and_supports_status_category_and_search_filters(): void
    {
        $staff = User::factory()->create(['role' => 'staff_admin', 'is_active' => true]);
        $data = $this->seedBatchesForMonitoring();

        // All active batches ordered by FEFO, excluding zero balance
        $this->actingAs($staff)->get(route('monitoring.index'))
            ->assertOk()
            ->assertSeeInOrder(['MON-EXP', 'MON-KRITIS', 'MON-WARN', 'MON-AMAN'])
            ->assertDontSee('MON-EMPTY')
            ->assertViewHas('qtyLayakPakai', 67)
            ->assertViewHas('qtyExpired', 10);

        // Filter status = expired
        $this->actingAs($staff)->get(route('monitoring.index', ['status' => 'expired']))
            ->assertOk()
            ->assertViewHas('batches', fn ($batches): bool => $batches->pluck('nomor_batch')->all() === ['MON-EXP']);

        // Filter status = kritis (<= 7 hari)
        $this->actingAs($staff)->get(route('monitoring.index', ['status' => 'kritis']))
            ->assertOk()
            ->assertViewHas('batches', fn ($batches): bool => $batches->pluck('nomor_batch')->all() === ['MON-KRITIS']);

        // Filter status = aman (> 30 hari)
        $this->actingAs($staff)->get(route('monitoring.index', ['status' => 'aman']))
            ->assertOk()
            ->assertViewHas('batches', fn ($batches): bool => $batches->pluck('nomor_batch')->all() === ['MON-AMAN']);

        // Filter by kategori_id
        $this->actingAs($staff)->get(route('monitoring.index', ['kategori_id' => $data['katB']->id]))
            ->assertOk()
            ->assertViewHas('batches', fn ($batches): bool => $batches->pluck('nomor_batch')->all() === ['MON-WARN', 'MON-AMAN']);

        // Search by batch number
        $this->actingAs($staff)->get(route('monitoring.index', ['search' => 'MON-KRITIS']))
            ->assertOk()
            ->assertViewHas('batches', fn ($batches): bool => $batches->pluck('nomor_batch')->all() === ['MON-KRITIS']);
    }

    public function test_notifikasi_dropdown_shows_top_5_urgent_and_notifikasi_page_tabs_work(): void
    {
        $staff = User::factory()->create(['role' => 'staff_admin', 'is_active' => true]);
        $data = $this->seedBatchesForMonitoring();

        // Add 3 more warning batches so total urgent > 5 (6 urgent total)
        for ($i = 1; $i <= 3; $i++) {
            StokObat::create([
                'obat_id' => $data['obatA']->id,
                'nomor_batch' => "MON-EXTRA-{$i}",
                'jumlah' => 5,
                'tanggal_masuk' => now()->subDays(10)->toDateString(),
                'tanggal_expired' => now()->addDays(20 + $i)->toDateString(),
            ]);
        }

        // Dashboard shows real-time activity dropdown and sidebar notification badge
        $dashboardRes = $this->actingAs($staff)->get(route('dashboard'));
        $dashboardRes->assertOk()
            ->assertSee('Aktivitas Real-Time')
            ->assertSee('Lihat Semua Riwayat Mutasi')
            ->assertViewHas('notifTopItems', fn ($items): bool => $items->count() === 5);

        // Notifikasi page quick tabs: Semua (6), Sudah Expired (1), Kritis <= 7 (1), Warning 8-30 (4)
        $this->actingAs($staff)->get(route('notifikasi.index', ['tab' => 'semua']))
            ->assertOk()
            ->assertViewHas('notifikasiList', fn ($list): bool => $list->total() === 6 && ! $list->pluck('nomor_batch')->contains('MON-AMAN'));

        $this->actingAs($staff)->get(route('notifikasi.index', ['tab' => 'expired']))
            ->assertOk()
            ->assertViewHas('notifikasiList', fn ($list): bool => $list->pluck('nomor_batch')->all() === ['MON-EXP']);

        $this->actingAs($staff)->get(route('notifikasi.index', ['tab' => 'kritis']))
            ->assertOk()
            ->assertViewHas('notifikasiList', fn ($list): bool => $list->pluck('nomor_batch')->all() === ['MON-KRITIS']);

        $this->actingAs($staff)->get(route('notifikasi.index', ['tab' => 'warning']))
            ->assertOk()
            ->assertViewHas('notifikasiList', fn ($list): bool => $list->pluck('nomor_batch')->all() === ['MON-WARN', 'MON-EXTRA-1', 'MON-EXTRA-2', 'MON-EXTRA-3']);
    }

    public function test_staff_admin_is_blocked_from_all_manager_user_and_laporan_routes(): void
    {
        $staff = User::factory()->create(['role' => 'staff_admin', 'is_active' => true]);
        $otherUser = User::factory()->create(['role' => 'staff_admin', 'is_active' => true]);

        $managerGetRoutes = [
            route('users.index'),
            route('users.create'),
            route('users.edit', $otherUser),
            route('users.reset-password.form', $otherUser),
            route('laporan.index'),
            route('laporan.obat'),
            route('laporan.obat.cetak'),
            route('laporan.stok'),
            route('laporan.stok.cetak'),
            route('laporan.mutasi'),
            route('laporan.mutasi.cetak'),
        ];

        foreach ($managerGetRoutes as $url) {
            $this->actingAs($staff)->get($url)->assertForbidden();
        }

        $this->actingAs($staff)->post(route('users.store'), [])->assertForbidden();
        $this->actingAs($staff)->put(route('users.update', $otherUser), [])->assertForbidden();
        $this->actingAs($staff)->patch(route('users.reset-password', $otherUser), [])->assertForbidden();
        $this->actingAs($staff)->delete(route('users.destroy', $otherUser))->assertForbidden();
    }

    public function test_manager_can_manage_users_reset_password_and_cannot_delete_own_account(): void
    {
        $manager = User::factory()->manager()->create([
            'name' => 'Manager Utama',
            'email' => 'manager@vetstock.com',
            'is_active' => true,
        ]);

        // Create new user
        $this->actingAs($manager)->post(route('users.store'), [
            'name' => 'Staff Baru',
            'email' => 'staff.baru@vetstock.com',
            'role' => 'staff_admin',
            'is_active' => '1',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $staffBaru = User::where('email', 'staff.baru@vetstock.com')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia123', $staffBaru->password));

        // Edit & promote role to manager
        $this->actingAs($manager)->put(route('users.update', $staffBaru), [
            'name' => 'Staff Promosi',
            'email' => 'staff.baru@vetstock.com',
            'role' => 'manager',
            'is_active' => '1',
        ])->assertRedirect(route('users.index'));

        $this->assertSame('manager', $staffBaru->fresh()->role);

        // Reset password
        $this->actingAs($manager)->patch(route('users.reset-password', $staffBaru), [
            'password' => 'passwordBaru99',
            'password_confirmation' => 'passwordBaru99',
        ])->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('passwordBaru99', $staffBaru->fresh()->password));

        // Self-delete protection
        $this->actingAs($manager)->delete(route('users.destroy', $manager))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $manager->id]);

        // Self-deactivate protection
        $this->actingAs($manager)->put(route('users.update', $manager), [
            'name' => $manager->name,
            'email' => $manager->email,
            'role' => 'manager',
            'is_active' => '0',
        ])->assertSessionHas('error');
        $this->assertTrue($manager->fresh()->is_active);

        // Delete another user without mutations succeeds
        $this->actingAs($manager)->delete(route('users.destroy', $staffBaru))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $staffBaru->id]);
    }

    public function test_manager_can_view_and_print_all_official_reports_with_filters(): void
    {
        $manager = User::factory()->manager()->create(['is_active' => true]);
        $data = $this->seedBatchesForMonitoring();

        StokMutasi::create([
            'obat_id' => $data['obatA']->id,
            'stok_obat_id' => $data['bKritis']->id,
            'tipe' => 'masuk',
            'jumlah' => 25,
            'nomor_batch' => 'MON-KRITIS',
            'tanggal_expired' => $data['bKritis']->tanggal_expired->toDateString(),
            'keterangan' => 'Penerimaan gudang',
            'user_id' => $manager->id,
            'tanggal' => '2026-12-05',
        ]);

        StokMutasi::create([
            'obat_id' => $data['obatA']->id,
            'stok_obat_id' => $data['bKritis']->id,
            'tipe' => 'keluar',
            'jumlah' => 13,
            'nomor_batch' => 'MON-KRITIS',
            'tanggal_expired' => $data['bKritis']->tanggal_expired->toDateString(),
            'keterangan' => 'Pengeluaran FEFO',
            'user_id' => $manager->id,
            'tanggal' => '2026-12-10',
        ]);

        // Laporan Menu & Data Obat + Cetak
        $this->actingAs($manager)->get(route('laporan.index'))->assertOk();
        $this->actingAs($manager)->get(route('laporan.obat'))->assertOk()->assertSee('Anthel Cat');
        $this->actingAs($manager)->get(route('laporan.obat.cetak'))
            ->assertOk()
            ->assertSee('PT ROYAL PURPLE INDONESIA')
            ->assertSee('LAPORAN DATA OBAT HEWAN');

        // Laporan Stok & Kedaluwarsa + Cetak
        $this->actingAs($manager)->get(route('laporan.stok', ['status' => 'expired']))
            ->assertOk()
            ->assertSee('MON-EXP')
            ->assertDontSee('MON-AMAN');

        $this->actingAs($manager)->get(route('laporan.stok.cetak'))
            ->assertOk()
            ->assertSee('PT ROYAL PURPLE INDONESIA')
            ->assertSee('LAPORAN STOK & MONITORING KEDALUWARSA OBAT HEWAN');

        // Laporan Mutasi Stok with date & type filters + Cetak
        $this->actingAs($manager)->get(route('laporan.mutasi', [
            'tipe' => 'keluar',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-31',
        ]))->assertOk()
            ->assertViewHas('totalKeluar', 13)
            ->assertViewHas('totalMasuk', 0)
            ->assertSee('Pengeluaran FEFO')
            ->assertDontSee('Penerimaan gudang');

        $this->actingAs($manager)->get(route('laporan.mutasi.cetak', [
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-31',
        ]))->assertOk()
            ->assertSee('PT ROYAL PURPLE INDONESIA')
            ->assertSee('LAPORAN MUTASI STOK OBAT HEWAN')
            ->assertSee('MON-KRITIS');
    }

    public function test_notification_badge_read_unread_per_user_and_reappears_on_new_warning_or_expiry_escalation(): void
    {
        $manager = User::factory()->manager()->create(['is_active' => true]);
        $staff = User::factory()->create(['role' => 'staff_admin', 'is_active' => true]);
        $data = $this->seedBatchesForMonitoring();

        // 1. Awalnya 3 batch urgent (MON-EXP, MON-KRITIS, MON-WARN) belum dibaca oleh manager
        $this->actingAs($manager)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('unreadNotifikasiCount', 3)
            ->assertSee('data-testid="sidebar-notif-badge"', false);

        // 2. Saat manager membuka halaman Notifikasi, semua peringatan ditandai terbaca & badge sidebar hilang
        $this->actingAs($manager)->get(route('notifikasi.index'))
            ->assertOk()
            ->assertDontSee('data-testid="sidebar-notif-badge"', false);

        $this->actingAs($manager)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('unreadNotifikasiCount', 0)
            ->assertDontSee('data-testid="sidebar-notif-badge"', false);

        // 3. Per user: staff lain yang belum membaca tetap melihat badge sidebar (3)
        $this->actingAs($staff)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('unreadNotifikasiCount', 3)
            ->assertSee('data-testid="sidebar-notif-badge"', false);

        // 4. Endpoint POST mark-read menandai notifikasi staff terbaca -> badge sidebar hilang
        $this->actingAs($staff)->postJson(route('notifikasi.mark-read'))
            ->assertOk()
            ->assertJson(['unread_count' => 0]);

        $this->actingAs($staff)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('unreadNotifikasiCount', 0)
            ->assertDontSee('data-testid="sidebar-notif-badge"', false);

        // 5. Batch baru masuk kategori Warning -> badge muncul lagi (1 unread)
        StokObat::create([
            'obat_id' => $data['obatA']->id,
            'nomor_batch' => 'MON-NEW-WARN',
            'jumlah' => 8,
            'tanggal_masuk' => now()->toDateString(),
            'tanggal_expired' => now()->addDays(15)->toDateString(),
        ]);

        $this->actingAs($manager)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('unreadNotifikasiCount', 1)
            ->assertSee('data-testid="sidebar-notif-badge"', false);

        // Tandai terbaca lagi
        $this->actingAs($manager)->postJson(route('notifikasi.mark-read'))->assertOk();
        $this->actingAs($manager)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('unreadNotifikasiCount', 0);

        // 6. Batch yang tadinya Warning (MON-KRITIS) berubah menjadi Expired -> muncul kembali sebagai unread (1)
        $data['bKritis']->update([
            'tanggal_expired' => now()->subDay()->toDateString(),
        ]);

        $this->actingAs($manager)->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('unreadNotifikasiCount', 1)
            ->assertSee('data-testid="sidebar-notif-badge"', false);
    }

    public function test_aktivitas_terbaru_returns_latest_8_mutations_with_indonesian_relative_time(): void
    {
        $user = User::factory()->create(['name' => 'Staff Klinik', 'is_active' => true]);
        $data = $this->seedBatchesForMonitoring();

        // Guest must be redirected to login
        $this->get(route('aktivitas.terbaru'))->assertRedirect(route('login'));

        // Seed 10 mutations to verify strict limit 8 ordered by latest id DESC
        $createdIds = [];
        for ($i = 1; $i <= 10; $i++) {
            $mutasi = StokMutasi::create([
                'obat_id' => $data['obatA']->id,
                'stok_obat_id' => $data['bKritis']->id,
                'tipe' => $i % 2 === 0 ? 'keluar' : 'masuk',
                'jumlah' => $i * 5,
                'nomor_batch' => "ACT-{$i}",
                'tanggal_expired' => $data['bKritis']->tanggal_expired->toDateString(),
                'keterangan' => "Aktivitas ke-{$i}",
                'user_id' => $user->id,
                'tanggal' => now()->toDateString(),
            ]);
            $mutasi->forceFill(['created_at' => now()->subMinutes(11 - $i)])->save();
            $createdIds[] = $mutasi->id;
        }

        $response = $this->actingAs($user)->getJson(route('aktivitas.terbaru'));

        $response->assertOk()
            ->assertJsonCount(8, 'items')
            ->assertJsonPath('latest_id', end($createdIds))
            ->assertJsonPath('items.0.nomor_batch', 'ACT-10')
            ->assertJsonPath('items.0.tipe', 'keluar')
            ->assertJsonPath('items.0.jumlah', 50)
            ->assertJsonPath('items.0.user.name', 'Staff Klinik')
            ->assertJsonPath('items.0.obat.nama_obat', 'Anthel Cat')
            ->assertJsonPath('items.0.obat.satuan', 'Tablet')
            ->assertJsonPath('items.7.nomor_batch', 'ACT-3');

        $waktuRelatif = (string) $response->json('items.0.waktu_relatif');
        $this->assertStringContainsString('lalu', $waktuRelatif);
    }
}
