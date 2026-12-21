<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAksesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_buka_dashboard_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }

    public function test_user_tidak_bisa_buka_halaman_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/admin/event')->assertForbidden();
        $this->actingAs($user)->get('/admin/kategori')->assertForbidden();
    }

    public function test_admin_diarahkan_ke_dashboard_admin_saat_buka_dashboard_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_tidak_bisa_buka_halaman_khusus_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/riwayat')->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login_saat_buka_halaman_admin(): void
    {
        $this->get('/admin/event')->assertRedirect(route('login'));
    }

    public function test_halaman_awal_mengarahkan_sesuai_role(): void
    {
        $this->get('/')->assertRedirect(route('event.index'));

        $user = User::factory()->create();
        $this->actingAs($user)->get('/')->assertRedirect(route('event.index'));

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/')->assertRedirect(route('admin.dashboard'));
    }

    public function test_user_sudah_login_yang_buka_login_atau_register_diarahkan_sesuai_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/login')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get('/register')->assertRedirect(route('admin.dashboard'));

        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)->get('/login')->assertRedirect(route('dashboard'));
        $this->actingAs($user)->get('/register')->assertRedirect(route('dashboard'));
    }
}