@extends('layouts.app')
@section('judul', 'Event')

@section('isi')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Event</h3>
    <a href="{{ route('admin.event.create') }}" class="btn btn-primary">+ Tambah Event</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Harga</th>
                    <th>Pendaftar / Kuota</th>
                    <th>Status</th>
                    <th style="width: 160px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarEvent as $event)
                    <tr>
                        <td>{{ $daftarEvent->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $event->urlGambar() }}" alt="Gambar {{ $event->judul }}"
                                     class="rounded border object-fit-cover flex-shrink-0" width="64" height="42" loading="lazy">
                                <span>{{ $event->judul }}</span>
                            </div>
                        </td>
                        <td>{{ $event->kategori->nama }}</td>
                        <td>{{ $event->tanggal_event->format('d M Y, H:i') }}</td>
                        <td>{{ $event->lokasi }}</td>
                        <td>{{ $event->harga > 0 ? 'Rp ' . number_format($event->harga, 0, ',', '.') : 'Gratis' }}</td>
                        <td>{{ $event->registrasi_count }} / {{ $event->kuota }}</td>
                        <td>
                            <span class="badge bg-{{ $event->status === 'published' ? 'success' : ($event->status === 'draft' ? 'secondary' : 'danger') }}">
                                {{ $event->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.event.peserta', $event) }}" class="btn btn-sm btn-info">Peserta</a>
                            <a href="{{ route('admin.event.edit', $event) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('admin.event.destroy', $event) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus event ini beserta data pendaftarnya?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Belum ada event.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $daftarEvent->links() }}</div>
@endsection