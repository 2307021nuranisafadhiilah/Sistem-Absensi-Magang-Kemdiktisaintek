<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'peserta_id',
        'tanggal',
        'check_in',
        'check_in_lat',
        'check_in_lng',
        'foto_checkin',
        'check_out',
        'check_out_lat',
        'check_out_lng',
        'foto_checkout',
        'metode',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'check_in_lat' => 'float',
        'check_in_lng' => 'float',
        'check_out_lat' => 'float',
        'check_out_lng' => 'float',
    ];
}