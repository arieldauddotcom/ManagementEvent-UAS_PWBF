<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.aja',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User Contoh',
            'email' => 'user@test.aja',
            'password' => 'password',
            'role' => 'user',
        ]);

        $seminar = Kategori::create(['nama' => 'Seminar']);
        $workshop = Kategori::create(['nama' => 'Workshop']);

        Event::create([
            'kategori_id' => $seminar->id,
            'judul' => 'Seminar Teknologi Web',
            'deskripsi' => 'Pengenalan tren pengembangan web terbaru.',
            'lokasi' => 'Aula Kampus',
            'tanggal_event' => now()->addDays(14),
            'kuota' => 50,
            'harga'=> 0,
            'gambar' => null,
            'status' => 'published',
        ]);

        Event::create([
            'kategori_id' => $workshop->id,
            'judul' => 'Workshop Laravel Dasar',
            'deskripsi' => 'Belajar membuat aplikasi CRUD dengan Laravel.',
            'lokasi' => 'Lab Komputer',
            'tanggal_event' => now()->addDays(21),
            'kuota' => 30,
            'harga' => 50000,
            'gambar' => null,
            'status' => 'published',
        ]);
    }
}