<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventPublikController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RegistrasiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Webhook Midtrans (dipanggil server Midtrans, bukan user)
Route::post('/midtrans/notifikasi', [PembayaranController::class, 'notifikasi']);

// Halaman awal: admin ke dashboard, selain itu ke daftar event
Route::get('/', function () {
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('event.index');
});

// Katalog event (boleh dilihat tamu)
Route::get('/event', [EventPublikController::class, 'index'])->name('event.index');
Route::get('/event/{event}', [EventPublikController::class, 'show'])->name('event.show');

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'formRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Hanya untuk yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Edit profil & password (bisa diakses user maupun admin)
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    // Khusus user
    Route::middleware('role:user')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'user'])->name('dashboard');

        Route::post('/event/{event}/daftar', [RegistrasiController::class, 'store'])->name('registrasi.store');
        Route::delete('/event/{event}/batal', [RegistrasiController::class, 'destroy'])->name('registrasi.destroy');
        Route::get('/riwayat', [RegistrasiController::class, 'riwayat'])->name('registrasi.riwayat');

        Route::get('/bayar/{registrasi}', [PembayaranController::class, 'bayar'])->name('pembayaran.bayar');
        Route::get('/bayar/{registrasi}/cek', [PembayaranController::class, 'cekStatus'])->name('pembayaran.cek');
    });

    // Khusus admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        Route::get('event/{event}/peserta', [EventController::class, 'peserta'])->name('event.peserta');

        Route::resource('kategori', KategoriController::class)->except('show');
        Route::resource('event', EventController::class)->except('show');
    });
});