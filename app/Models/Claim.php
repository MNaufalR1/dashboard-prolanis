<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    protected $fillable = [
        'import_id',
        'fktp',
        'nama_desa',
        'jumlah_lapangan',
        'jumlah_terklaim',
        'gagal_klaim',
        'harga',
        'fee_terbayar'
    ];

    public $timestamps = false;
}