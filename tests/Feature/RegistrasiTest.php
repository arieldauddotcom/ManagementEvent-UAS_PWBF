<?php

namespace Tests\Feature;

use App\Models\Registrasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_gratis_langsung_lunas(): void
    {
        $user = User::factory()->create();
        $event = $this->buatEvent(['harga' => 0]);

        $this->actingAs($user)
            ->post(route('registrasi.store', $event))
            ->assertRedirect(route('registrasi.riwayat'));

        $this->assertDatabaseHas('registrasi', [
            'user_id' => $user->id,
            'event_id' => $event->id,
            'jumlah' => 0,
            'status_bayar' => 'lunas',
        ]);
    }

    public function test_event_berbayar_berstatus_pending_dan_diarahkan_ke_pembayaran(): void
    {
        $user = User::factory()->create();
        $event = $this->buatEvent(['harga' => 50000]);

        $response = $this->actingAs($user)->post(route('registrasi.store', $event));

        $registrasi = Registrasi::first();

        $this->assertEquals('pending', $registrasi->status_bayar);
        $this->assertEquals(50000, $registrasi->jumlah);
        $this->assertNotEmpty($registrasi->order_id);

        $response->assertRedirect(route('pembayaran.bayar', $registrasi));
    }

    public function test_user_tidak_bisa_mendaftar_dua_kali(): void
    {
        $user = User::factory()->create();
        $event = $this->buatEvent();

        $this->actingAs($user)->post(route('registrasi.store', $event));
        $this->actingAs($user)->post(route('registrasi.store', $event))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('registrasi', 1);
    }

    public function test_pendaftaran_ditolak_jika_kuota_penuh(): void
    {
        $event = $this->buatEvent(['kuota' => 1]);

        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $this->actingAs($userA)->post(route('registrasi.store', $event));
        $this->actingAs($userB)->post(route('registrasi.store', $event))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('registrasi', 1);
    }

    public function test_tiket_pending_menahan_kuota(): void
    {
        $event = $this->buatEvent(['kuota' => 1, 'harga' => 50000]);

        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $this->actingAs($userA)->post(route('registrasi.store', $event)); // pending
        $this->actingAs($userB)->post(route('registrasi.store', $event))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('registrasi', 1);
    }

    public function test_pendaftaran_ditolak_jika_event_masih_draft(): void
    {
        $event = $this->buatEvent(['status' => 'draft']);

        $this->actingAs(User::factory()->create())
            ->post(route('registrasi.store', $event))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('registrasi', 0);
    }

    public function test_pendaftaran_ditolak_jika_event_sudah_lewat(): void
    {
        $event = $this->buatEvent(['tanggal_event' => now()->subDay()]);

        $this->actingAs(User::factory()->create())
            ->post(route('registrasi.store', $event))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('registrasi', 0);
    }

    public function test_admin_tidak_bisa_mendaftar_event(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $event = $this->buatEvent();

        $this->actingAs($admin)
            ->post(route('registrasi.store', $event))
            ->assertForbidden();
    }

    public function test_tamu_tidak_bisa_mendaftar_event(): void
    {
        $event = $this->buatEvent();

        $this->post(route('registrasi.store', $event))
            ->assertRedirect(route('login'));
    }

    public function test_user_bisa_membatalkan_pendaftaran_gratis(): void
    {
        $user = User::factory()->create();
        $event = $this->buatEvent(['harga' => 0]);
        $this->buatRegistrasi($user, $event);

        $this->actingAs($user)->delete(route('registrasi.destroy', $event));

        $this->assertDatabaseCount('registrasi', 0);
    }

    public function test_user_bisa_membatalkan_tiket_yang_belum_dibayar(): void
    {
        $user = User::factory()->create();
        $event = $this->buatEvent(['harga' => 50000]);
        $this->buatRegistrasi($user, $event); // pending

        $this->actingAs($user)->delete(route('registrasi.destroy', $event));

        $this->assertDatabaseCount('registrasi', 0);
    }

    public function test_tiket_yang_sudah_dibayar_tidak_bisa_dibatalkan(): void
    {
        $user = User::factory()->create();
        $event = $this->buatEvent(['harga' => 50000]);
        $this->buatRegistrasi($user, $event, ['status_bayar' => 'lunas']);

        $this->actingAs($user)->delete(route('registrasi.destroy', $event))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('registrasi', 1);
    }

    public function test_user_tidak_bisa_membatalkan_pendaftaran_orang_lain(): void
    {
        $pemilik = User::factory()->create();
        $penyusup = User::factory()->create();
        $event = $this->buatEvent();
        $this->buatRegistrasi($pemilik, $event);

        $this->actingAs($penyusup)->delete(route('registrasi.destroy', $event))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('registrasi', 1);
    }

    public function test_riwayat_hanya_menampilkan_milik_sendiri(): void
    {
        $saya = User::factory()->create();
        $lain = User::factory()->create();

        $this->buatRegistrasi($saya, $this->buatEvent(['judul' => 'Event Milik Saya']));
        $this->buatRegistrasi($lain, $this->buatEvent(['judul' => 'Event Milik Orang Lain']));

        $this->actingAs($saya)->get(route('registrasi.riwayat'))
            ->assertOk()
            ->assertSee('Event Milik Saya')
            ->assertDontSee('Event Milik Orang Lain');
    }

    public function test_database_menolak_registrasi_ganda(): void
    {
        $user = User::factory()->create();
        $event = $this->buatEvent();

        $this->buatRegistrasi($user, $event);

        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);

        $this->buatRegistrasi($user, $event);
    }
}