<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function dataEventValid(int $kategoriId): array
    {
        return [
            'kategori_id' => $kategoriId,
            'judul' => 'Workshop Baru',
            'deskripsi' => 'Deskripsi workshop.',
            'lokasi' => 'Lab',
            'tanggal_event' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'kuota' => 25,
            'harga' => 50000,
            'status' => 'published',
        ];
    }

    public function test_admin_bisa_menambah_event_valid(): void
    {
        $kategori = Kategori::create(['nama' => 'Workshop']);

        $this->actingAs($this->admin())
            ->post('/admin/event', $this->dataEventValid($kategori->id))
            ->assertRedirect(route('admin.event.index'));

        $this->assertDatabaseHas('event', [
            'judul' => 'Workshop Baru',
            'kuota' => 25,
            'harga' => 50000,
        ]);
    }

    public function test_event_gratis_dengan_harga_nol_diterima(): void
    {
        $kategori = Kategori::create(['nama' => 'Workshop']);

        $data = $this->dataEventValid($kategori->id);
        $data['harga'] = 0;

        $this->actingAs($this->admin())->post('/admin/event', $data);

        $this->assertDatabaseHas('event', ['judul' => 'Workshop Baru', 'harga' => 0]);
    }

    public function test_event_ditolak_jika_data_tidak_valid(): void
    {
        $kategori = Kategori::create(['nama' => 'Workshop']);

        $data = $this->dataEventValid($kategori->id);
        $data['judul'] = '';
        $data['kuota'] = 0;
        $data['status'] = 'sembarang';

        $this->actingAs($this->admin())
            ->post('/admin/event', $data)
            ->assertSessionHasErrors(['judul', 'kuota', 'status']);

        $this->assertDatabaseCount('event', 0);
    }

    public function test_harga_negatif_ditolak(): void
    {
        $kategori = Kategori::create(['nama' => 'Workshop']);

        $data = $this->dataEventValid($kategori->id);
        $data['harga'] = -1000;

        $this->actingAs($this->admin())
            ->post('/admin/event', $data)
            ->assertSessionHasErrors('harga');

        $this->assertDatabaseCount('event', 0);
    }

    public function test_event_ditolak_jika_kategori_tidak_ada(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/event', $this->dataEventValid(999))
            ->assertSessionHasErrors('kategori_id');
    }

    public function test_admin_bisa_mengubah_event(): void
    {
        $event = $this->buatEvent();

        $data = $this->dataEventValid($event->kategori_id);
        $data['judul'] = 'Judul Diubah';

        $this->actingAs($this->admin())->put("/admin/event/{$event->id}", $data);

        $this->assertDatabaseHas('event', ['id' => $event->id, 'judul' => 'Judul Diubah']);
    }

    public function test_admin_bisa_menghapus_event(): void
    {
        $event = $this->buatEvent();

        $this->actingAs($this->admin())->delete("/admin/event/{$event->id}");

        $this->assertDatabaseMissing('event', ['id' => $event->id]);
    }

    public function test_admin_bisa_menambah_event_dengan_gambar(): void
    {
        Storage::fake('public');
        $kategori = Kategori::create(['nama' => 'Workshop']);

        $data = array_merge($this->dataEventValid($kategori->id), [
            'gambar' => UploadedFile::fake()->image('banner.jpg', 1200, 675),
        ]);

        $this->actingAs($this->admin())
            ->post('/admin/event', $data)
            ->assertRedirect(route('admin.event.index'));

        $event = Event::where('judul', 'Workshop Baru')->firstOrFail();
        $this->assertNotNull($event->gambar);
        Storage::disk('public')->assertExists($event->gambar);
    }

    public function test_admin_bisa_mengganti_gambar_event_dan_berkas_lama_dihapus(): void
    {
        Storage::fake('public');
        $event = $this->buatEvent([
            'gambar' => UploadedFile::fake()->image('lama.jpg')->store('event', 'public'),
        ]);
        $lama = $event->gambar;

        $data = array_merge($this->dataEventValid($event->kategori_id), [
            'gambar' => UploadedFile::fake()->image('baru.jpg', 1200, 675),
        ]);

        $this->actingAs($this->admin())
            ->put("/admin/event/{$event->id}", $data)
            ->assertRedirect(route('admin.event.index'));

        $event->refresh();
        $this->assertNotSame($lama, $event->gambar);
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($event->gambar);
    }

    public function test_admin_bisa_menghapus_gambar_event_untuk_kembali_ke_default(): void
    {
        Storage::fake('public');
        $event = $this->buatEvent([
            'gambar' => UploadedFile::fake()->image('lama.jpg')->store('event', 'public'),
        ]);
        $lama = $event->gambar;

        $this->actingAs($this->admin())
            ->put("/admin/event/{$event->id}", array_merge(
                $this->dataEventValid($event->kategori_id),
                ['hapus_gambar' => '1']
            ))
            ->assertRedirect(route('admin.event.index'));

        $event->refresh();
        $this->assertNull($event->gambar);
        Storage::disk('public')->assertMissing($lama);
    }

    public function test_gambar_event_ikut_dihapus_saat_event_dihapus(): void
    {
        Storage::fake('public');
        $event = $this->buatEvent([
            'gambar' => UploadedFile::fake()->image('lama.jpg')->store('event', 'public'),
        ]);
        $path = $event->gambar;

        $this->actingAs($this->admin())->delete("/admin/event/{$event->id}");

        Storage::disk('public')->assertMissing($path);
    }

    public function test_berkas_bukan_gambar_ditolak(): void
    {
        $kategori = Kategori::create(['nama' => 'Workshop']);

        $data = array_merge($this->dataEventValid($kategori->id), [
            'gambar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]);

        $this->actingAs($this->admin())
            ->post('/admin/event', $data)
            ->assertSessionHasErrors('gambar');

        $this->assertDatabaseCount('event', 0);
    }

    public function test_kategori_yang_dipakai_event_tidak_bisa_dihapus(): void
    {
        $event = $this->buatEvent();

        $this->actingAs($this->admin())
            ->delete("/admin/kategori/{$event->kategori_id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kategori', ['id' => $event->kategori_id]);
    }

    public function test_nama_kategori_harus_unik(): void
    {
        Kategori::create(['nama' => 'Seminar']);

        $this->actingAs($this->admin())
            ->post('/admin/kategori', ['nama' => 'Seminar'])
            ->assertSessionHasErrors('nama');
    }

    public function test_admin_bisa_melihat_daftar_peserta_event(): void
    {
        $event = $this->buatEvent(['harga' => 50000]);
        $pesertaPending = User::factory()->create(['name' => 'Siti Peserta']);
        $pesertaLunas = User::factory()->create(['name' => 'Budi Lunas']);
        $this->buatRegistrasi($pesertaPending, $event, ['status_bayar' => 'pending']);
        $this->buatRegistrasi($pesertaLunas, $event, ['status_bayar' => 'lunas']);

        $eventGratis = $this->buatEvent(['harga' => 0]);
        $pesertaGratis = User::factory()->create(['name' => 'Ani Gratis']);
        $this->buatRegistrasi($pesertaGratis, $eventGratis, ['status_bayar' => 'lunas']);

        $this->actingAs($this->admin())
            ->get(route('admin.event.peserta', $event))
            ->assertOk()
            ->assertSee('Harga')
            ->assertDontSee('<th>Jumlah</th>', false)
            ->assertSee('Siti Peserta')
            ->assertSee('Budi Lunas')
            ->assertSee('Rp 50.000')
            ->assertSee('Menunggu pembayaran')
            ->assertSee('Lunas');

        $this->actingAs($this->admin())
            ->get(route('admin.event.peserta', $eventGratis))
            ->assertOk()
            ->assertSee('Ani Gratis')
            ->assertSee('Gratis')
            ->assertSee('Terdaftar');
    }
}