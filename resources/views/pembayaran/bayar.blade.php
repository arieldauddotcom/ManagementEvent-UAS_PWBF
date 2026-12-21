@extends('layouts.app')
@section('judul', 'Pembayaran')

@section('isi')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Pembayaran Tiket</h4>

                <table class="table table-borderless">
                    <tr>
                        <td class="text-muted">Event</td>
                        <td>{{ $registrasi->event->judul }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td>{{ $registrasi->event->tanggal_event->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Nomor Order</td>
                        <td>{{ $registrasi->order_id }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total</td>
                        <td class="fw-bold fs-5">Rp {{ number_format($registrasi->jumlah, 0, ',', '.') }}</td>
                    </tr>
                </table>

                <button id="tombol-bayar" class="btn btn-primary w-100 mb-2">Bayar Sekarang</button>
                <a href="{{ route('registrasi.riwayat') }}" class="btn btn-outline-secondary w-100">Bayar Nanti</a>
            </div>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.getElementById('tombol-bayar').addEventListener('click', function () {
        window.snap.pay('{{ $registrasi->snap_token }}', {
            onSuccess: function () { window.location.href = '{{ route('pembayaran.cek', $registrasi) }}'; },
            onPending: function () { window.location.href = '{{ route('pembayaran.cek', $registrasi) }}'; },
            onError: function () { alert('Pembayaran gagal. Silakan coba lagi.'); },
            onClose: function () {}
        });
    });
</script>
@endsection