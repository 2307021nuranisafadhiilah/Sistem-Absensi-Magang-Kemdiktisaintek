<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('izin', function (Blueprint $table) {

            $table->id();

            $table->foreignId('peserta_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->string('jenis');

            $table->text('alasan');

            $table->string('bukti')->nullable();

            $table->enum('status', [
                'menunggu',
                'disetujui',
                'ditolak'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izin');
    }
};