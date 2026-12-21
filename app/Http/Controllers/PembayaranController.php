<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;
use Midtrans\Transaction;

class PembayaranController extends Controller
{
    private function aturKonfigurasi(): void
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function bayar(Request $request, Registrasi $registrasi)
    {
        abort_unless($registrasi->user_id == $request->user()->id, 403);

        if ($registrasi->status_bayar === 'lunas') {
            return redirect()->route('registrasi.riwayat')
                ->with('sukses', 'Pembayaran sudah lunas.');
        }

        if (!$registrasi->snap_token) {
            $this->aturKonfigurasi();

            $event = $registrasi->event;
            $user = $request->user();

            $params = [
                'transaction_details' => [
                    'order_id' => $registrasi->order_id,
                    'gross_amount' => (int) $registrasi->jumlah,
                ],
                'item_details' => [[
                    'id' => 'event-' . $event->id,
                    'price' => (int) $registrasi->jumlah,
                    'quantity' => 1,
                    'name' => Str::limit($event->judul, 45, ''),
                ]],
                'customer_details' => [
                    'first_name' => $user->name,
                    'email' => $user->email,
                ],
            ];

            try {
                $registrasi->snap_token = Snap::getSnapToken($params);
                $registrasi->save();
            } catch (\Exception $e) {
                return redirect()->route('registrasi.riwayat')
                    ->with('error', 'Gagal membuat pembayaran: ' . $e->getMessage());
            }
        }

        return view('pembayaran.bayar', compact('registrasi'));
    }

    public function cekStatus(Request $request, Registrasi $registrasi)
    {
        abort_unless($registrasi->user_id == $request->user()->id, 403);

        if ($registrasi->status_bayar === 'lunas') {
            return redirect()->route('registrasi.riwayat')
                ->with('sukses', 'Pembayaran sudah lunas.');
        }

        $this->aturKonfigurasi();

        try {
            $hasil = Transaction::status($registrasi->order_id);
        } catch (\Exception $e) {
            return redirect()->route('registrasi.riwayat')
                ->with('error', 'Belum ada pembayaran untuk tiket ini. Selesaikan pembayaran lebih dulu.');
        }

        $registrasi->terapkanStatus($hasil->transaction_status, $hasil->fraud_status ?? null);

        if (!$registrasi->exists) {
            return redirect()->route('event.index')
                ->with('error', 'Pembayaran gagal atau kedaluwarsa. Silakan daftar ulang.');
        }

        if ($registrasi->status_bayar === 'lunas') {
            return redirect()->route('registrasi.riwayat')
                ->with('sukses', 'Pembayaran berhasil. Tiket kamu sudah aktif.');
        }

        return redirect()->route('registrasi.riwayat')
            ->with('sukses', 'Pembayaran masih menunggu. Selesaikan sebelum batas waktu.');
    }

    public function notifikasi()
    {
        $this->aturKonfigurasi();

        try {
            $notif = new Notification();
        } catch (\Exception $e) {
            return response()->json(['pesan' => 'notifikasi tidak valid'], 400);
        }

        $registrasi = Registrasi::where('order_id', $notif->order_id)->first();

        if ($registrasi) {
            $registrasi->terapkanStatus($notif->transaction_status, $notif->fraud_status);
        }

        return response()->json(['pesan' => 'ok']);
    }
}