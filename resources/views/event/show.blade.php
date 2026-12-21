@extends('layouts.app')
@section('judul', $event->judul)

@section('isi')
@php $sisa = $event->kuota - $event->registrasi_count; @endphp

<a href="{{ route('event.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Kembali</a>

<div class="card shadow-sm">
    <img src="{{ $event->urlGambar() }}" alt="Gambar {{ $event->judul }}"
         class="d-block mx-auto my-3" style="max-height: 280px; max-width: 100%; width: auto; height: auto;">
    <div class="card-body">
        <span class="badge bg-info text-dark mb-2">{{ $event->kategori->nama }}</span>
        <h3>{{ $event->judul }}</h3>

        <table class="table table-borderless w-auto my-3">
            <tr>
                <td class="text-muted">Tanggal</td>
                <td>{{ $event->tanggal_event->format('l, d F Y, H:i') }}</td>
            </tr>
            <tr>
                <td class="text-muted">Lokasi</td>
                <td>{{ $event->lokasi }}</td>
            </tr>
            <tr>
    <td class="text-muted">Harga</td>
    <td>{{ $event->harga > 0 ? 'Rp ' . number_format($event->harga, 0, ',', '.') : 'Gratis' }}</td>
</tr>
            <tr>
                <td class="text-muted">Kuota</td>
                <td>{{ $event->registrasi_count }} terdaftar dari {{ $event->kuota }} (sisa {{ max($sisa, 0) }})</td>
            </tr>
        </table>

            <p>{!! nl2br(e($event->deskripsi)) !!}</p>

       
       @auth
    @if (auth()->user()->isAdmin())
        <div class="alert alert-secondary mb-0">Akun admin tidak dapat mendaftar event.</div>

    @elseif ($registrasiSaya && $registrasiSaya->status_bayar === 'pending')
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-warning text-dark fs-6">Menunggu pembayaran</span>
            <a href="{{ route('pembayaran.bayar', $registrasiSaya) }}" class="btn btn-primary btn-sm">Bayar Sekarang</a>
            <a href="{{ route('pembayaran.cek', $registrasiSaya) }}" class="btn btn-outline-secondary btn-sm">Cek Status</a>
        </div>

    @elseif ($registrasiSaya)
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-success fs-6">Kamu sudah terdaftar</span>

            @if (!$event->tanggal_event->isPast() && $registrasiSaya->jumlah == 0)
                <form action="{{ route('registrasi.destroy', $event) }}" method="POST"
                      onsubmit="return confirm('Batalkan pendaftaran event ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">Batalkan</button>
                </form>
            @endif
        </div>

    @elseif ($event->tanggal_event->isPast())
        <button class="btn btn-secondary" disabled>Event sudah berlalu</button>

    @elseif ($sisa <= 0)
        <button class="btn btn-secondary" disabled>Kuota penuh</button>

    @else
        <form action="{{ route('registrasi.store', $event) }}" method="POST">
            @csrf
            <button class="btn btn-primary">
                {{ $event->harga > 0 ? 'Daftar & Bayar' : 'Daftar Gratis' }}
            </button>
        </form>
    @endif
@else
    <a href="/login" class="btn btn-primary">Login untuk mendaftar</a>
@endauth
    </div>
</div>
@endsection