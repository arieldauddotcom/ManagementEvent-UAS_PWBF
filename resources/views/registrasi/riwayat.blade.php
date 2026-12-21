@extends('layouts.app')
@section('judul', 'Riwayat Pendaftaran')

@section('isi')
<h3 class="mb-3">Riwayat Pendaftaran</h3>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Event</th>
                    <th>Tanggal Event</th>
                    <th>Waktu Daftar</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th style="width: 240px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarRegistrasi as $registrasi)
                    @php
                        $selesai = $registrasi->event->tanggal_event->isPast();
                        $pending = $registrasi->status_bayar === 'pending';
                    @endphp
                    <tr>
                        <td>{{ $daftarRegistrasi->firstItem() + $loop->index }}</td>
                        <td>
                            <a href="{{ route('event.show', $registrasi->event) }}">{{ $registrasi->event->judul }}</a>
                            <div class="small text-muted">{{ $registrasi->event->lokasi }}</div>
                        </td>
                        <td>{{ $registrasi->event->tanggal_event->format('d M Y, H:i') }}</td>
                        <td>{{ $registrasi->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            {{ $registrasi->jumlah > 0 ? 'Rp ' . number_format($registrasi->jumlah, 0, ',', '.') : 'Gratis' }}
                        </td>
                        <td>
                            @if ($pending)
                                <span class="badge bg-warning text-dark">Menunggu pembayaran</span>
                            @elseif ($selesai)
                                <span class="badge bg-secondary">Selesai</span>
                            @else
                                <span class="badge bg-success">{{ $registrasi->jumlah > 0 ? 'Lunas' : 'Terdaftar' }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($pending)
                                <a href="{{ route('pembayaran.bayar', $registrasi) }}" class="btn btn-sm btn-primary">Bayar</a>
                                <a href="{{ route('pembayaran.cek', $registrasi) }}" class="btn btn-sm btn-outline-secondary">Cek Status</a>
                            @endif

                            @if (($pending || $registrasi->jumlah == 0) && !$selesai)
                                <form action="{{ route('registrasi.destroy', $registrasi->event) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Batalkan pendaftaran event ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Kamu belum mendaftar event apa pun.
                            <a href="{{ route('event.index') }}">Lihat daftar event</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $daftarRegistrasi->links() }}</div>
@endsection