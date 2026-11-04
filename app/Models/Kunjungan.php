<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tamu_id',
        'tanggal',
        'jam_registrasi',
        'keperluan',
        'tujuan',
        'pihak_ditemui',
        'status',
        'jam_datang',
        'jam_selesai',
        'catatan',
    ];

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }

    public function dokumentasis()
    {
        return $this->hasMany(Dokumentasi::class);
    }
}