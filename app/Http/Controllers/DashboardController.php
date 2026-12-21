<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registrasi;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{


public function admin()
{
    $totalEvent = Event::count();
    $eventPublished = Event::where('status', 'published')->count();
    $totalUser = User::where('role', 'user')->count();
    $totalRegistrasi = Registrasi::count();

    // Tambahan untuk fitur pembayaran
    $totalPendapatan = Registrasi::where('status_bayar', 'lunas')->sum('jumlah');
    $tiketTerjual = Registrasi::where('status_bayar', 'lunas')->where('jumlah', '>', 0)->count();

    $eventTerdekat = Event::with('kategori')
        ->withCount('registrasi')
        ->where('status', 'published')
        ->where('tanggal_event', '>=', now())
        ->orderBy('tanggal_event')
        ->take(5)
        ->get();

    $registrasiTerbaru = Registrasi::with(['user', 'event'])
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard.admin', compact(
        'totalEvent',
        'eventPublished',
        'totalUser',
        'totalRegistrasi',
        'totalPendapatan',
        'tiketTerjual',
        'eventTerdekat',
        'registrasiTerbaru'
    ));
}

    public function user(Request $request)
    {
        $user = $request->user();

        $totalDiikuti = $user->registrasi()->count();

        $akanDatang = $user->registrasi()
            ->whereHas('event', fn ($q) => $q->where('tanggal_event', '>=', now()))
            ->count();

        $selesai = $totalDiikuti - $akanDatang;

        $eventSaya = $user->registrasi()
            ->with('event.kategori')
            ->whereHas('event', fn ($q) => $q->where('tanggal_event', '>=', now()))
            ->get()
            ->sortBy('event.tanggal_event')
            ->take(5);

        $eventRekomendasi = Event::with('kategori')
            ->where('status', 'published')
            ->where('tanggal_event', '>=', now())
            ->whereDoesntHave('registrasi', fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('tanggal_event')
            ->take(3)
            ->get();

        return view('dashboard.user', compact(
            'totalDiikuti',
            'akanDatang',
            'selesai',
            'eventSaya',
            'eventRekomendasi'
        ));
    }
}