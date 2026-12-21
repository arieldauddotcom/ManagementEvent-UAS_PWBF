<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registrasi;
use Illuminate\Http\Request;

class RegistrasiController extends Controller
{

public function store(Request $request, Event $event)
{
    $user = $request->user();

    if ($event->status !== 'published' || $event->tanggal_event->isPast()) {
        return back()->with('error', 'Pendaftaran untuk event ini sudah ditutup.');
    }

    if ($event->registrasi()->count() >= $event->kuota) {
        return back()->with('error', 'Maaf, kuota event sudah penuh.');
    }

    if ($event->registrasi()->where('user_id', $user->id)->exists()) {
        return back()->with('error', 'Kamu sudah terdaftar di event ini.');
    }

    $registrasi = Registrasi::create([
        'user_id' => $user->id,
        'event_id' => $event->id,
        'order_id' => 'EVT-' . $event->id . '-' . $user->id . '-' . time(),
        'jumlah' => $event->harga,
        'status_bayar' => $event->harga > 0 ? 'pending' : 'lunas',
    ]);

    if ($event->harga > 0) {
        return redirect()->route('pembayaran.bayar', $registrasi);
    }

    return redirect()->route('registrasi.riwayat')
        ->with('sukses', 'Berhasil mendaftar di event "' . $event->judul . '".');
}

   
public function destroy(Request $request, Event $event)
{
    $registrasi = Registrasi::where('user_id', $request->user()->id)
        ->where('event_id', $event->id)
        ->first();

    if (!$registrasi) {
        return back()->with('error', 'Kamu belum terdaftar di event ini.');
    }

    if ($registrasi->status_bayar === 'lunas' && $registrasi->jumlah > 0) {
        return back()->with('error', 'Tiket yang sudah dibayar tidak dapat dibatalkan. Hubungi penyelenggara untuk pengembalian dana.');
    }

    if ($event->tanggal_event->isPast()) {
        return back()->with('error', 'Event sudah berlalu, pendaftaran tidak bisa dibatalkan.');
    }

    $registrasi->delete();

    return back()->with('sukses', 'Pendaftaran berhasil dibatalkan.');
}
   
    public function riwayat(Request $request)
    {
        $daftarRegistrasi = $request->user()
            ->registrasi()
            ->with('event.kategori')
            ->latest()
            ->paginate(10);

        return view('registrasi.riwayat', compact('daftarRegistrasi'));
    }
}