@extends('layouts.app')
@section('judul', 'Dashboard')

@section('isi')
<h3 class="mb-4">Halo, {{ auth()->user()->name }}</h3>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card text-bg-primary shadow-sm">
            <div class="card-body">
                <div class="small">Total Event Diikuti</div>
                <div class="fs-2 fw-bold">{{ $totalDiikuti }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-bg-success shadow-sm">
            <div class="card-body">
                <div class="small">Akan Datang</div>
                <div class="fs-2 fw-bold">{{ $akanDatang }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-bg-secondary shadow-sm">
            <div class="card-body">
                <div class="small">Sudah Selesai</div>
                <div class="fs-2 fw-bold">{{ $selesai }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold">Event Saya yang Akan Datang</div>
            <ul class="list-group list-group-flush">
                @forelse ($eventSaya as $registrasi)
                    <li class="list-group-item">
                        <a href="{{ route('event.show', $registrasi->event) }}">{{ $registrasi->event->judul }}</a>
                        <div class="small text-muted">
                            {{ $registrasi->event->tanggal_event->format('d M Y, H:i') }}
                            &middot; {{ $registrasi->event->lokasi }}
                        </div>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Belum ada event yang akan datang.</li>
                @endforelse
            </ul>
            <div class="card-footer">
                <a href="{{ route('registrasi.riwayat') }}">Lihat semua riwayat &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold">Event yang Mungkin Kamu Suka</div>
            <ul class="list-group list-group-flush">
                @forelse ($eventRekomendasi as $event)
                    <li class="list-group-item">
                        <a href="{{ route('event.show', $event) }}">{{ $event->judul }}</a>
                        <span class="badge bg-info text-dark ms-1">{{ $event->kategori->nama }}</span>
                        <div class="small text-muted">{{ $event->tanggal_event->format('d M Y, H:i') }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Belum ada rekomendasi.</li>
                @endforelse
            </ul>
            <div class="card-footer">
                <a href="{{ route('event.index') }}">Jelajahi semua event &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection