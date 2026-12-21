<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KatalogEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_katalog_memakai_gambar_default_jika_event_tanpa_gambar(): void
    {
        $this->buatEvent(['judul' => 'Event Polos']);

        $this->get('/event')->assertSee('images/event-default.svg');
        $this->get(route('event.show', \App\Models\Event::first()))
            ->assertSee('images/event-default.svg');
    }

    public function test_katalog_menampilkan_gambar_event_jika_ada(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('banner.jpg', 1200, 675)->store('event', 'public');
        $this->buatEvent(['judul' => 'Event Bergambar', 'gambar' => $path]);

        $this->get('/event')
            ->assertSee($path)
            ->assertDontSee('images/event-default.svg');
    }

    public function test_katalog_hanya_menampilkan_event_published(): void
    {
        $this->buatEvent(['judul' => 'Event Tayang']);
        $this->buatEvent(['judul' => 'Event Rahasia', 'status' => 'draft']);

        $this->get('/event')
            ->assertOk()
            ->assertSee('Event Tayang')
            ->assertDontSee('Event Rahasia');
    }

    public function test_katalog_menyembunyikan_event_yang_sudah_lewat(): void
    {
        $this->buatEvent(['judul' => 'Event Lampau', 'tanggal_event' => now()->subDays(2)]);

        $this->get('/event')->assertDontSee('Event Lampau');
    }

    public function test_pencarian_memfilter_berdasarkan_judul(): void
    {
        $this->buatEvent(['judul' => 'Workshop Laravel']);
        $this->buatEvent(['judul' => 'Seminar Desain']);

        $this->get('/event?cari=Laravel')
            ->assertSee('Workshop Laravel')
            ->assertDontSee('Seminar Desain');
    }

    public function test_katalog_dibagi_per_halaman(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->buatEvent([
                'judul' => sprintf('Event Uji %02d', $i),
                'tanggal_event' => now()->addDays($i),
            ]);
        }

        $this->get('/event')
            ->assertSee('Event Uji 01')
            ->assertDontSee('Event Uji 10');

        $this->get('/event?page=2')->assertSee('Event Uji 10');
    }

    public function test_harga_ditampilkan_di_katalog(): void
    {
        $this->buatEvent(['judul' => 'Event Gratis', 'harga' => 0]);
        $this->buatEvent(['judul' => 'Event Berbayar', 'harga' => 50000]);

        $this->get('/event')
            ->assertSee('Gratis')
            ->assertSee('Rp 50.000');
    }

    public function test_detail_event_draft_menghasilkan_404(): void
    {
        $event = $this->buatEvent(['status' => 'draft']);

        $this->get(route('event.show', $event))->assertNotFound();
    }

    public function test_tamu_melihat_ajakan_login_di_detail_event(): void
    {
        $event = $this->buatEvent();

        $this->get(route('event.show', $event))->assertSee('Login untuk mendaftar');
    }

    public function test_user_melihat_tombol_daftar_dan_bayar_untuk_event_berbayar(): void
    {
        $event = $this->buatEvent(['harga' => 50000]);

        $this->actingAs(User::factory()->create())
            ->get(route('event.show', $event))
            ->assertOk()
            ->assertSee('Daftar & Bayar');
    }

    public function test_user_dengan_tiket_pending_melihat_tombol_bayar(): void
    {
        $user = User::factory()->create();
        $event = $this->buatEvent(['harga' => 50000]);
        $this->buatRegistrasi($user, $event);

        $this->actingAs($user)
            ->get(route('event.show', $event))
            ->assertSee('Menunggu pembayaran')
            ->assertSee('Bayar Sekarang');
    }

    public function test_user_dengan_tiket_lunas_tidak_melihat_tombol_batal(): void
    {
        $user = User::factory()->create();
        $event = $this->buatEvent(['harga' => 50000]);
        $this->buatRegistrasi($user, $event, ['status_bayar' => 'lunas']);

        $this->actingAs($user)
            ->get(route('event.show', $event))
            ->assertSee('Kamu sudah terdaftar')
            ->assertDontSee('Batalkan');
    }

    public function test_admin_melihat_pesan_tidak_bisa_mendaftar(): void
    {
        $event = $this->buatEvent();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('event.show', $event))
            ->assertSee('Akun admin tidak dapat mendaftar event.');
    }
}