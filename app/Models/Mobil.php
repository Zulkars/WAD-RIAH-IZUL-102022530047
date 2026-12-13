<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobils';

    protected $fillable = [
        'nama_mobil',
        'merek',
        'nomor_polisi',
        'tahun',
        'transmisi',
        'kapasitas',
        'harga_per_hari',
        'deskripsi',
        'foto',
        'status',
    ];
}
