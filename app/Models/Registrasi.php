<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registrasi extends Model
{
    protected $table = 'registrasi';

    protected $fillable = [
        'user_id',
        'event_id',
        'order_id',
        'jumlah',
        'status_bayar',
        'snap_token',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function terapkanStatus(string $status, ?string $fraud = null): void
    {
        if ($this->status_bayar === 'lunas') {
            return;
        }

        if ($status === 'settlement' || ($status === 'capture' && $fraud === 'accept')) {
            $this->update(['status_bayar' => 'lunas']);
        } elseif (in_array($status, ['deny', 'cancel', 'expire', 'failure'])) {
            $this->delete();
        }
    }
}