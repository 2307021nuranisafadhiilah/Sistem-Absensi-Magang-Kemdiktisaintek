<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'peserta';

    protected $fillable = [
        'user_id',
        'nim',
        'universitas',
        'divisi',
        'periode_mulai',
        'periode_selesai',
        'status_active',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
        'status_active' => 'boolean',
    ];
}