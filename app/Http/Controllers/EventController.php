<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
private function aturan(): array
{
    return [
        'kategori_id' => 'required|exists:kategori,id',
        'judul' => 'required|max:150',
        'deskripsi' => 'required',
        'lokasi' => 'required|max:150',
        'tanggal_event' => 'required|date',
        'kuota' => 'required|integer|min:1',
        'harga' => 'required|integer|min:0',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        'hapus_gambar' => 'nullable|boolean',
        'status' => 'required|in:draft,published,closed',
    ];
}

private function hapusBerkasGambar(?string $path): void
{
    if ($path) {
        Storage::disk('public')->delete($path);
    }
}

    public function index()
    {
        $daftarEvent = Event::with('kategori')
            ->withCount('registrasi')
            ->latest('tanggal_event')
            ->paginate(10);

        return view('admin.event.index', compact('daftarEvent'));
    }

    public function create()
    {
        $daftarKategori = Kategori::orderBy('nama')->get();

        return view('admin.event.create', compact('daftarKategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        unset($data['hapus_gambar']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('event', 'public');
        }

        Event::create($data);

        return redirect()->route('admin.event.index')
            ->with('sukses', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        $daftarKategori = Kategori::orderBy('nama')->get();

        return view('admin.event.edit', compact('event', 'daftarKategori'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate($this->aturan());

        $hapusGambar = (bool) ($data['hapus_gambar'] ?? false);
        unset($data['hapus_gambar']);

        if ($request->hasFile('gambar')) {
            $this->hapusBerkasGambar($event->gambar);
            $data['gambar'] = $request->file('gambar')->store('event', 'public');
        } elseif ($hapusGambar) {
            $this->hapusBerkasGambar($event->gambar);
            $data['gambar'] = null;
        }

        $event->update($data);

        return redirect()->route('admin.event.index')
            ->with('sukses', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $this->hapusBerkasGambar($event->gambar);
        $event->delete();

        return redirect()->route('admin.event.index')
            ->with('sukses', 'Event berhasil dihapus.');
    }

    public function peserta(Event $event)
{
    $daftarPeserta = $event->registrasi()
        ->with('user')
        ->latest()
        ->paginate(10);

    return view('admin.event.peserta', compact('event', 'daftarPeserta'));
}
}