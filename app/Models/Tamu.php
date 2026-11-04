<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'no_hp',
        'instansi',
        'alamat',
    ];

    /**
     * Satu tamu dapat memiliki banyak kunjungan
     */
    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }
}