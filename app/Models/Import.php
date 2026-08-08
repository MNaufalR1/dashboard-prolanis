<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Import extends Model
{
    protected $fillable = [
        'nama_file',
        'periode',
        'tanggal_import',
        'jumlah_data',
        'status_import'
    ];

    protected $casts = [
        'tanggal_import' => 'datetime',
    ];

    public $timestamps = false;
}