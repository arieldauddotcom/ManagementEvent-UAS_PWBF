<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_bisa_akses_halaman_profil(): void
    {
        $this->get('/profil')->assertRedirect('/login');
    }

    public function test_user_dan_admin_bisa_edit_profil(): void
    {
        foreach (['user', 'admin'] as $role) {
            $akun = User::factory()->create([
                'name' => 'Nama Lama ' . $role,
                'email' => $role . '@example.test',
                'role' => $role,
            ]);

            $this->actingAs($akun)
                ->get('/profil')
                ->assertOk()
                ->assertSee('Edit Profil');

            $this->actingAs($akun)
                ->put('/profil', [
                    'name' => 'Nama Baru ' . $role,
                    'email' => $role . '.baru@example.test',
                    'no_hp' => '081234567890',
                    'bio' => 'Bio singkat ' . $role,
                ])
                ->assertRedirect(route('profil.edit'))
                ->assertSessionHas('sukses');

            $akun->refresh();
            $this->assertSame('Nama Baru ' . $role, $akun->name);
            $this->assertSame($role . '.baru@example.test', $akun->email);
            $this->assertSame('081234567890', $akun->no_hp);
            $this->assertSame('Bio singkat ' . $role, $akun->bio);
        }
    }

    public function test_user_bisa_ubah_password_dengan_password_lama_valid(): void
    {
        $akun = User::factory()->create([
            'password' => 'rahasia123',
            'role' => 'user',
        ]);

        // Gagal jika password lama salah
        $this->actingAs($akun)
            ->put('/profil/password', [
                'password_lama' => 'salah-password',
                'password' => 'baru12345',
                'password_confirmation' => 'baru12345',
            ])
            ->assertSessionHasErrors('password_lama');

        // Berhasil jika password lama benar
        $this->actingAs($akun)
            ->put('/profil/password', [
                'password_lama' => 'rahasia123',
                'password' => 'baru12345',
                'password_confirmation' => 'baru12345',
            ])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHas('sukses');

        $this->assertTrue(Hash::check('baru12345', $akun->fresh()->password));
    }
}
