@extends('layouts.app')
@section('judul', 'Peserta Event')

@section('isi')
<a href="{{ route('admin.event.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Kembali</a>

<h3>Peserta: {{ $event->judul }}</h3>
<p class="text-muted">
    {{ $event->tanggal_event->format('d M Y, H:i') }} &middot; {{ $event->lokasi }}
    &middot; Terdaftar {{ $daftarPeserta->total() }} dari {{ $event->kuota }}
</p>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Waktu Daftar</th>
                    <th>Harga</th>
                    <th>Status Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPeserta as $peserta)
                    <tr>
                        <td>{{ $daftarPeserta->firstItem() + $loop->index }}</td>
                        <td>{{ $peserta->user->name }}</td>
                        <td>{{ $peserta->user->email }}</td>
                        <td>{{ $peserta->created_at->format('d M Y, H:i') }}</td>
                        <td>{{ $peserta->jumlah > 0 ? 'Rp ' . number_format($peserta->jumlah, 0, ',', '.') : 'Gratis' }}</td>
                        <td>
                            @if ($peserta->status_bayar === 'lunas')
                                <span class="badge bg-success">{{ $peserta->jumlah > 0 ? 'Lunas' : 'Terdaftar' }}</span>
                            @elseif ($peserta->status_bayar === 'pending')
                                <span class="badge bg-warning text-dark">Menunggu pembayaran</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($peserta->status_bayar) }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada peserta.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $daftarPeserta->links() }}</div>
@endsection