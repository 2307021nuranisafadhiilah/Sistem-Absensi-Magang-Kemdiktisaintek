<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_harian', function (Blueprint $table) {

            $table->id();

            $table->foreignId('peserta_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->text('kegiatan');

            $table->text('hasil')->nullable();

            $table->text('kendala')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_harian');
    }
};