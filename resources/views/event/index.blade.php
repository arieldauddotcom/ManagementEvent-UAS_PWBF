@extends('layouts.app')
@section('judul', 'Daftar Event')

@section('isi')
<h3 class="mb-3">Daftar Event</h3>

<form action="{{ route('event.index') }}" method="GET" class="row g-2 mb-4 align-items-center">
    <div class="col-md-5">
        <input type="text" name="cari" value="{{ request('cari') }}"
               class="form-control" placeholder="Cari judul event...">
    </div>

    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($daftarKategori as $kategori)
                <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary">Cari</button>
        <a href="{{ route('event.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="row">
    @forelse ($daftarEvent as $event)
        @php $sisa = $event->kuota - $event->registrasi_count; @endphp

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ $event->urlGambar() }}" alt="Gambar {{ $event->judul }}"
                     class="card-img-top object-fit-cover" style="height: 180px;" loading="lazy">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-info text-dark align-self-start mb-2">{{ $event->kategori->nama }}</span>
                    <h5 class="card-title">{{ $event->judul }}</h5>
                    <p class="text-muted small mb-1">{{ $event->tanggal_event->format('d M Y, H:i') }}</p>
                    <p class="text-muted small mb-2">{{ $event->lokasi }}</p>
                    <p class="fw-bold mb-2">
    {{ $event->harga > 0 ? 'Rp ' . number_format($event->harga, 0, ',', '.') : 'Gratis' }}
</p>
                    <p class="card-text">{{ \Illuminate\Support\Str::limit($event->deskripsi, 80) }}</p>

                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        @if ($sisa > 0)
                            <span class="small">Sisa kuota: {{ $sisa }} / {{ $event->kuota }}</span>
                        @else
                            <span class="badge bg-danger">Penuh</span>
                        @endif
                        <a href="{{ route('event.show', $event) }}" class="btn btn-sm btn-primary">Detail</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-secondary">Tidak ada event yang ditemukan.</div>
        </div>
    @endforelse
</div>

<div class="mt-2">{{ $daftarEvent->links() }}</div>
@endsection