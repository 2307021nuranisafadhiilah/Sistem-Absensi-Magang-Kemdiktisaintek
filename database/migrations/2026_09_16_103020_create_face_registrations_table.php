<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('face_registrations', function (Blueprint $table) {
            $table->id();

            // Relasi ke peserta
            $table->unsignedBigInteger('peserta_id')->unique();

            // Face embedding dalam format JSON
            $table->longText('face_embedding');

            // Status wajah aktif
            $table->boolean('is_active')->default(true);

            // Waktu wajah didaftarkan
            $table->timestamp('registered_at')->nullable();

            $table->timestamps();

            // Foreign key ke tabel peserta
            $table->foreign('peserta_id')
                ->references('id')
                ->on('peserta')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('face_registrations');
    }
};