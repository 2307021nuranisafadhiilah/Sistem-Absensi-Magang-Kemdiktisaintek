<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    protected $table = 'izin';

    protected $fillable = [
        'peserta_id',
        'jenis_izin',
        'tanggal_mulai',
        'tanggal_selesai',
        'alasan',
        'file_lampiran',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];


    /*
    |--------------------------------------------------------------------------
    | RELASI KE PESERTA
    |--------------------------------------------------------------------------
    */

    public function peserta()
    {
        return $this->belongsTo(
            Peserta::class,
            'peserta_id'
        );
    }
}