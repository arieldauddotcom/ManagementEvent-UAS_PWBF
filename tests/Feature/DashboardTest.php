<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_pendapatan_hanya_menghitung_tiket_lunas(): void
    {
        $event = $this->buatEvent(['harga' => 50000, 'kuota' => 10]);

        $pembayarLunas = User::factory()->create();
        $pembayarPending = User::factory()->create();

        $this->buatRegistrasi($pembayarLunas, $event, ['status_bayar' => 'lunas']);
        $this->buatRegistrasi($pembayarPending, $event); // pending

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Rp 50.000')
            ->assertDontSee('Rp 100.000');
    }

    public function test_dashboard_admin_tampil_tanpa_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Rp 0');
    }

    public function test_dashboard_user_menampilkan_event_yang_diikuti(): void
    {
        $user = User::factory()->create();
        $event = $this->buatEvent(['judul' => 'Event Yang Diikuti']);
        $this->buatRegistrasi($user, $event);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Event Yang Diikuti');
    }

    public function test_dashboard_user_tampil_tanpa_data(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Belum ada event yang akan datang');
    }
}