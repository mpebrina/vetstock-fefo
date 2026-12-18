<?php

namespace Tests\Feature;

use App\Models\KategoriObat;
use App\Models\Obat;
use App\Models\SatuanObat;
use App\Models\StokObat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_protected_routes(): void
    {
        $protectedRoutes = [
            route('home'),
            route('dashboard'),
            route('obat.index'),
            route('stok.index'),
            route('monitoring.index'),
            route('notifikasi.index'),
            route('users.index'),
            route('laporan.index'),
        ];

        foreach ($protectedRoutes as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_login_page_displays_required_elements(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('VetStock')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('id="toggle-password"', false)
            ->assertSee('name="remember"', false)
            ->assertSee('Ingat saya')
            ->assertSee('Masuk');
    }

    public function test_user_can_login_with_remember_me_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@vetstock.com',
            'password' => Hash::make('password123'),
            'role' => 'staff_admin',
            'is_active' => true,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@vetstock.com',
            'password' => 'password123',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->remember_token);

        $logoutResponse = $this->post(route('logout'));

        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'admin@vetstock.com',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@vetstock.com',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login_and_active_session_is_terminated(): void
    {
        $inactiveUser = User::factory()->create([
            'email' => 'nonaktif@vetstock.com',
            'password' => Hash::make('password123'),
            'is_active' => false,
        ]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'nonaktif@vetstock.com',
            'password' => 'password123',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($inactiveUser)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_staff_admin_cannot_see_or_access_manager_menus(): void
    {
        $staff = User::factory()->create([
            'name' => 'Staff Admin VetStock',
            'role' => 'staff_admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($staff)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Staff Admin VetStock')
            ->assertSee('Staff Admin')
            ->assertSee('Data Obat')
            ->assertSee('Stok Obat')
            ->assertSee('Kedaluwarsa')
            ->assertSee('Notifikasi')
            ->assertDontSee('Manajemen User')
            ->assertDontSee(route('users.index'))
            ->assertDontSee(route('laporan.index'));

        $this->actingAs($staff)->get(route('users.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('laporan.index'))->assertForbidden();
    }

    public function test_manager_can_see_and_access_manager_menus(): void
    {
        $manager = User::factory()->manager()->create([
            'name' => 'Manager VetStock',
            'is_active' => true,
        ]);

        $this->actingAs($manager)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Manager VetStock')
            ->assertSee('Manajemen User')
            ->assertSee('Laporan')
            ->assertSee(route('users.index'))
            ->assertSee(route('laporan.index'));

        $this->actingAs($manager)->get(route('users.index'))->assertOk();
        $this->actingAs($manager)->get(route('laporan.index'))->assertOk();
    }

    public function test_layout_notification_badge_counts_warning_and_expired_active_batches_only(): void
    {
        $manager = User::factory()->manager()->create();
        $kategori = KategoriObat::create(['nama' => 'Antiparasit']);
        $satuan = SatuanObat::create(['nama' => 'Tablet']);

        $obat = Obat::create([
            'kode_obat' => 'OBT-001',
            'nama_obat' => 'Anthel Cat',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'harga' => 15000,
            'stok_minimum' => 10,
        ]);

        // 1 expired (aktif) -> harus dihitung
        StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'B-EXP-1',
            'jumlah' => 10,
            'tanggal_masuk' => now()->subDays(100)->toDateString(),
            'tanggal_expired' => now()->subDays(5)->toDateString(),
        ]);

        // 1 expired hari ini (aktif, sisa_hari = 0) -> harus dihitung
        StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'B-EXP-0',
            'jumlah' => 5,
            'tanggal_masuk' => now()->subDays(90)->toDateString(),
            'tanggal_expired' => now()->toDateString(),
        ]);

        // 1 warning (sisa_hari = 15) -> harus dihitung
        StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'B-WARN-15',
            'jumlah' => 20,
            'tanggal_masuk' => now()->subDays(30)->toDateString(),
            'tanggal_expired' => now()->addDays(15)->toDateString(),
        ]);

        // 1 warning batas 30 hari -> harus dihitung
        StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'B-WARN-30',
            'jumlah' => 25,
            'tanggal_masuk' => now()->subDays(20)->toDateString(),
            'tanggal_expired' => now()->addDays(30)->toDateString(),
        ]);

        // 1 aman (sisa_hari = 31) -> TIDAK dihitung
        StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'B-SAFE-31',
            'jumlah' => 50,
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'tanggal_expired' => now()->addDays(31)->toDateString(),
        ]);

        // 1 expired tapi jumlah = 0 -> TIDAK dihitung
        StokObat::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'B-EMPTY',
            'jumlah' => 0,
            'tanggal_masuk' => now()->subDays(120)->toDateString(),
            'tanggal_expired' => now()->subDays(10)->toDateString(),
        ]);

        $response = $this->actingAs($manager)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewHas('notifExpiredCount', 2)
            ->assertViewHas('notifWarningCount', 2)
            ->assertViewHas('notifikasiCount', 4)
            ->assertViewHas('unreadNotifikasiCount', 4)
            ->assertSee('data-testid="sidebar-notif-badge"', false)
            ->assertSee('data-testid="activity-bell-badge"', false)
            ->assertSee('Aktivitas Real-Time')
            ->assertSee('4 Peringatan Kedaluwarsa');
    }
}
