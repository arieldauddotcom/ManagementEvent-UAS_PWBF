<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;

class EventPublikController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('kategori')
            ->withCount('registrasi')
            ->where('status', 'published')
            ->where('tanggal_event', '>=', now());

        if ($request->filled('cari')) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $daftarEvent = $query->orderBy('tanggal_event')
            ->paginate(9)
            ->withQueryString();

        $daftarKategori = Kategori::orderBy('nama')->get();

        return view('event.index', compact('daftarEvent', 'daftarKategori'));
    }

public function show(Event $event)
{
    if ($event->status !== 'published') {
        abort(404);
    }

    $event->loadCount('registrasi');

    
    $registrasiSaya = auth()->check()
    ? $event->registrasi()->where('user_id', auth()->id())->first()
    : null;

return view('event.show', compact('event', 'registrasiSaya'));
}

}