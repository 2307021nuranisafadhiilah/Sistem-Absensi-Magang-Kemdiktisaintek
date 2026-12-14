<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogHarian extends Model
{
    protected $table = 'log_harian';

    protected $fillable = [
        'peserta_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kegiatan',
        'hasil_pekerjaan',
        'kendala',
        'lampiran',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}