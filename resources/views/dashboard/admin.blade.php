@extends('layouts.app')
@section('judul', 'Dashboard Admin')

@section('isi')
<h3 class="mb-4">Dashboard Admin</h3>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-bg-primary shadow-sm">
            <div class="card-body">
                <div class="small">Total Event</div>
                <div class="fs-2 fw-bold">{{ $totalEvent }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-bg-success shadow-sm">
            <div class="card-body">
                <div class="small">Event Published</div>
                <div class="fs-2 fw-bold">{{ $eventPublished }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-bg-info shadow-sm">
            <div class="card-body">
                <div class="small">Jumlah User</div>
                <div class="fs-2 fw-bold">{{ $totalUser }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-bg-warning shadow-sm">
            <div class="card-body">
                <div class="small">Total Pendaftaran</div>
                <div class="fs-2 fw-bold">{{ $totalRegistrasi }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card text-bg-dark shadow-sm">
            <div class="card-body">
                <div class="small">Total Pendapatan (sudah lunas)</div>
                <div class="fs-2 fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card text-bg-secondary shadow-sm">
            <div class="card-body">
                <div class="small">Tiket Berbayar Terjual</div>
                <div class="fs-2 fw-bold">{{ $tiketTerjual }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold">Event Terdekat</div>
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($eventTerdekat as $event)
                        <tr>
                            <td>
                                <a href="{{ route('admin.event.peserta', $event) }}">{{ $event->judul }}</a>
                            </td>
                            <td>{{ $event->tanggal_event->format('d M Y') }}</td>
                            <td>{{ $event->registrasi_count }} / {{ $event->kuota }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Belum ada event mendatang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-5 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold">Pendaftaran Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse ($registrasiTerbaru as $registrasi)
                    <li class="list-group-item">
                        <div>{{ $registrasi->user->name }}</div>
                        <div class="small text-muted">
                            {{ $registrasi->event->judul }} &middot; {{ $registrasi->created_at->diffForHumans() }}
                        </div>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Belum ada pendaftaran.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection