<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    protected $table = 'event';

    protected $fillable = [
        'kategori_id',
        'judul',
        'deskripsi',
        'lokasi',
        'tanggal_event',
        'kuota',
        'harga',
        'gambar',
        'status',
    ];

    protected $casts = [
        'tanggal_event' => 'datetime',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function registrasi()
    {
        return $this->hasMany(Registrasi::class);
    }

    public function urlGambar(): string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return asset('storage/' . ltrim($this->gambar, '/'));
        }

        return asset('images/event-default.svg');
    }
}