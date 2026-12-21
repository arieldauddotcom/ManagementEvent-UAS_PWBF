<?php

namespace Tests;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\Registrasi;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        $koneksi = $_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION');

        if ($koneksi !== 'sqlite') {
            throw new \RuntimeException(
                'Hentikan: tes harus memakai SQLite. Aktifkan DB_CONNECTION dan DB_DATABASE di phpunit.xml agar database development tidak terhapus.'
            );
        }

        parent::setUp();
    }

    protected function buatEvent(array $data = []): Event
    {
        $kategori = Kategori::firstOrCreate(['nama' => 'Seminar']);

        return Event::create(array_merge([
            'kategori_id' => $kategori->id,
            'judul' => 'Seminar Uji',
            'deskripsi' => 'Deskripsi uji coba.',
            'lokasi' => 'Aula',
            'tanggal_event' => now()->addDays(7),
            'kuota' => 10,
            'harga' => 0,
            'status' => 'published',
        ], $data));
    }

    protected function buatRegistrasi(User $user, Event $event, array $data = []): Registrasi
    {
        return Registrasi::create(array_merge([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'order_id' => 'TES-' . $event->id . '-' . $user->id . '-' . uniqid(),
            'jumlah' => $event->harga,
            'status_bayar' => $event->harga > 0 ? 'pending' : 'lunas',
        ], $data));
    }
}