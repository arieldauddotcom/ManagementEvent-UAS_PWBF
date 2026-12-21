<?php

namespace Tests\Feature;

use App\Models\Registrasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use RefreshDatabase;

    private function tiketPending(?User $user = null): Registrasi
    {
        $user = $user ?? User::factory()->create();
        $event = $this->buatEvent(['harga' => 50000]);

        return $this->buatRegistrasi($user, $event);
    }

    // ---- Aturan status pembayaran (inti logika Midtrans) ----

    public function test_status_settlement_membuat_tiket_lunas(): void
    {
        $registrasi = $this->tiketPending();

        $registrasi->terapkanStatus('settlement');

        $this->assertEquals('lunas', $registrasi->fresh()->status_bayar);
    }

    public function test_kartu_capture_dengan_fraud_accept_membuat_tiket_lunas(): void
    {
        $registrasi = $this->tiketPending();

        $registrasi->terapkanStatus('capture', 'accept');

        $this->assertEquals('lunas', $registrasi->fresh()->status_bayar);
    }

    public function test_kartu_capture_dengan_fraud_challenge_tetap_pending(): void
    {
        $registrasi = $this->tiketPending();

        $registrasi->terapkanStatus('capture', 'challenge');

        $this->assertEquals('pending', $registrasi->fresh()->status_bayar);
    }

    public function test_status_pending_tidak_mengubah_apa_apa(): void
    {
        $registrasi = $this->tiketPending();

        $registrasi->terapkanStatus('pending');

        $this->assertEquals('pending', $registrasi->fresh()->status_bayar);
    }

    public function test_pembayaran_gagal_atau_kedaluwarsa_menghapus_pendaftaran(): void
    {
        foreach (['deny', 'cancel', 'expire', 'failure'] as $status) {
            $registrasi = $this->tiketPending();

            $registrasi->terapkanStatus($status);

            $this->assertDatabaseMissing('registrasi', ['id' => $registrasi->id]);
        }
    }

    public function test_tiket_lunas_tidak_bisa_diturunkan_oleh_kabar_susulan(): void
    {
        $registrasi = $this->tiketPending();
        $registrasi->terapkanStatus('settlement');

        $registrasi->terapkanStatus('expire');

        $this->assertDatabaseHas('registrasi', [
            'id' => $registrasi->id,
            'status_bayar' => 'lunas',
        ]);
    }

    // ---- Hak akses halaman pembayaran ----

    public function test_tamu_diarahkan_ke_login_saat_buka_halaman_bayar(): void
    {
        $registrasi = $this->tiketPending();

        $this->get(route('pembayaran.bayar', $registrasi))
            ->assertRedirect(route('login'));
    }

    public function test_user_tidak_bisa_membuka_pembayaran_milik_orang_lain(): void
    {
        $registrasi = $this->tiketPending();
        $penyusup = User::factory()->create();

        $this->actingAs($penyusup)
            ->get(route('pembayaran.bayar', $registrasi))
            ->assertForbidden();

        $this->actingAs($penyusup)
            ->get(route('pembayaran.cek', $registrasi))
            ->assertForbidden();
    }

    public function test_admin_tidak_bisa_membuka_halaman_pembayaran(): void
    {
        $registrasi = $this->tiketPending();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('pembayaran.bayar', $registrasi))
            ->assertForbidden();
    }

    public function test_tiket_lunas_dialihkan_dari_halaman_bayar(): void
    {
        $user = User::factory()->create();
        $registrasi = $this->tiketPending($user);
        $registrasi->update(['status_bayar' => 'lunas']);

        $this->actingAs($user)
            ->get(route('pembayaran.bayar', $registrasi))
            ->assertRedirect(route('registrasi.riwayat'))
            ->assertSessionHas('sukses');
    }

    public function test_halaman_bayar_menampilkan_rincian_dan_token(): void
    {
        $user = User::factory()->create();
        $registrasi = $this->tiketPending($user);
        $registrasi->update(['snap_token' => 'TOKEN-UJI-123']);

        $this->actingAs($user)
            ->get(route('pembayaran.bayar', $registrasi))
            ->assertOk()
            ->assertSee('Rp 50.000')
            ->assertSee($registrasi->order_id)
            ->assertSee('TOKEN-UJI-123');
    }

    public function test_cek_status_tiket_lunas_langsung_ke_riwayat(): void
    {
        $user = User::factory()->create();
        $registrasi = $this->tiketPending($user);
        $registrasi->update(['status_bayar' => 'lunas']);

        $this->actingAs($user)
            ->get(route('pembayaran.cek', $registrasi))
            ->assertRedirect(route('registrasi.riwayat'));
    }
}