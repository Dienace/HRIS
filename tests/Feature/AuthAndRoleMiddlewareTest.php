<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthAndRoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_page_and_is_redirected_from_protected_dashboards(): void
    {
        $this->get('/')->assertOk()->assertSee('Human Resource Information System');

        $this->get('/hr/dashboard')->assertRedirect(route('login'));
        $this->get('/perusahaan/dashboard')->assertRedirect(route('login'));
        $this->get('/karyawan/dashboard')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_users_are_redirected_to_their_role_dashboard_after_login(): void
    {
        $adminHr = User::factory()->adminHr()->create([
            'username' => 'adminhr_test',
            'password' => Hash::make('password123'),
        ]);

        $this->post('/login', [
            'username' => 'adminhr_test',
            'password' => 'password123',
        ])->assertRedirect(route('hr.dashboard'));

        $this->assertAuthenticatedAs($adminHr);
        $this->assertNotNull($adminHr->fresh()->last_login_at);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $perusahaan = User::factory()->perusahaan()->create([
            'username' => 'perusahaan_test',
            'password' => Hash::make('password123'),
        ]);

        $this->post('/login', [
            'username' => 'perusahaan_test',
            'password' => 'password123',
        ])->assertRedirect(route('perusahaan.dashboard'));
        $this->assertAuthenticatedAs($perusahaan);

        $this->post('/logout')->assertRedirect(route('login'));

        $karyawan = User::factory()->karyawan()->create([
            'username' => 'karyawan_test',
            'password' => Hash::make('password123'),
        ]);

        $this->post('/login', [
            'username' => 'karyawan_test',
            'password' => 'password123',
        ])->assertRedirect(route('karyawan.dashboard'));
        $this->assertAuthenticatedAs($karyawan);
    }

    public function test_inactive_user_cannot_login_and_cannot_pass_role_middleware(): void
    {
        $inactiveUser = User::factory()->adminHr()->inactive()->create([
            'username' => 'nonaktif_test',
            'password' => Hash::make('password123'),
        ]);

        $this->from('/')
            ->post('/login', [
                'username' => 'nonaktif_test',
                'password' => 'password123',
            ])
            ->assertRedirect('/')
            ->assertSessionHasErrors('username');

        $this->assertGuest();

        $this->actingAs($inactiveUser)
            ->get('/hr/dashboard')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_role_middleware_enforces_access_for_all_three_roles(): void
    {
        $adminHr = User::factory()->adminHr()->create();
        $perusahaan = User::factory()->perusahaan()->create();
        $karyawan = User::factory()->karyawan()->create();

        $this->actingAs($adminHr);
        $this->get('/hr/dashboard')->assertOk();
        $this->get('/perusahaan/dashboard')->assertForbidden();
        $this->get('/karyawan/dashboard')->assertForbidden();

        $this->actingAs($perusahaan);
        $this->get('/perusahaan/dashboard')->assertOk();
        $this->get('/hr/dashboard')->assertForbidden();
        $this->get('/karyawan/dashboard')->assertForbidden();

        $this->actingAs($karyawan);
        $this->get('/karyawan/dashboard')->assertOk();
        $this->get('/hr/dashboard')->assertForbidden();
        $this->get('/perusahaan/dashboard')->assertForbidden();
    }

    public function test_single_role_middleware_aliases_work_properly(): void
    {
        Route::middleware(['auth', 'perusahaan'])->get('/_test/perusahaan', fn () => 'ok');
        Route::middleware(['auth', 'admin_hr'])->get('/_test/admin-hr', fn () => 'ok');
        Route::middleware(['auth', 'karyawan'])->get('/_test/karyawan', fn () => 'ok');

        $adminHr = User::factory()->adminHr()->create();
        $perusahaan = User::factory()->perusahaan()->create();
        $karyawan = User::factory()->karyawan()->create();

        $this->actingAs($adminHr)->get('/_test/admin-hr')->assertOk();
        $this->actingAs($adminHr)->get('/_test/perusahaan')->assertForbidden();

        $this->actingAs($perusahaan)->get('/_test/perusahaan')->assertOk();
        $this->actingAs($perusahaan)->get('/_test/karyawan')->assertForbidden();

        $this->actingAs($karyawan)->get('/_test/karyawan')->assertOk();
        $this->actingAs($karyawan)->get('/_test/admin-hr')->assertForbidden();
    }

    public function test_hr_dashboard_renders_with_seeded_data_and_static_sidebar(): void
    {
        $this->seed(DatabaseSeeder::class);

        $adminHr = User::query()->where('username', 'adminhr')->firstOrFail();

        $response = $this->actingAs($adminHr)->get('/hr/dashboard');

        $response->assertOk()
            ->assertSee('Dashboard Admin HR')
            ->assertSee('Selamat datang, Admin HR')
            ->assertSee('Data Karyawan')
            ->assertSee('Divisi &amp; Jabatan', false)
            ->assertSee('Absensi &amp; QR', false)
            ->assertSee('Pengajuan Lembur')
            ->assertSee('Pinjaman Karyawan')
            ->assertSee('Pengaturan')
            ->assertSee('Budi Santoso');
    }

    public function test_perusahaan_attendance_terminal_and_riwayat_render_with_role_middleware(): void
    {
        $perusahaan = User::factory()->perusahaan()->create([
            'name' => 'PT Maju Jaya',
        ]);
        $karyawan = User::factory()->karyawan()->create();

        $this->actingAs($perusahaan)
            ->get(route('perusahaan.dashboard'))
            ->assertOk()
            ->assertSee('Terminal Presensi Perusahaan')
            ->assertSee('Selamat datang, PT Maju Jaya')
            ->assertSee('Pilih Mode Presensi Kantor')
            ->assertSee('Pulang Lembur')
            ->assertSee('Pemindai Wajah Biometrik')
            ->assertSee('Riwayat QR &amp; Log', false)
            ->assertSee('prs-bottom-nav');

        $this->actingAs($perusahaan)
            ->get(route('perusahaan.riwayat'))
            ->assertOk()
            ->assertSee('Riwayat Lengkap Pemindaian Wajah &amp; QR', false);

        $this->actingAs($karyawan)
            ->get(route('perusahaan.riwayat'))
            ->assertForbidden();
    }

    public function test_karyawan_attendance_portal_routes_render_with_role_middleware(): void
    {
        $karyawan = User::factory()->karyawan()->create([
            'name' => 'Budi Santoso',
        ]);
        $perusahaan = User::factory()->perusahaan()->create();

        $this->actingAs($karyawan)
            ->get(route('karyawan.dashboard'))
            ->assertOk()
            ->assertSee('Portal Presensi Pekerja')
            ->assertSee('Selamat datang, Budi Santoso')
            ->assertSee('Aksi: Scan QR Perusahaan')
            ->assertSee('Riwayat Presensi Pribadi')
            ->assertSee('Scanner QR Presensi Perusahaan')
            ->assertSee('Profil Saya')
            ->assertSee('prs-bottom-nav');

        $this->actingAs($karyawan)
            ->get(route('karyawan.scan-qr'))
            ->assertOk()
            ->assertSee('Scanner QR Presensi Perusahaan');

        $this->actingAs($karyawan)
            ->get(route('karyawan.profil'))
            ->assertOk()
            ->assertSee('Nomor Induk Karyawan (NIK)');

        $this->actingAs($perusahaan)
            ->get(route('karyawan.scan-qr'))
            ->assertForbidden();
    }
}
