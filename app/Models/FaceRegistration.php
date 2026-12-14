<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaceRegistration extends Model
{
    protected $table = 'face_registrations';

    protected $fillable = [
        'peserta_id',
        'face_embedding',
        'is_active',
        'registered_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'registered_at' => 'datetime',
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }
}