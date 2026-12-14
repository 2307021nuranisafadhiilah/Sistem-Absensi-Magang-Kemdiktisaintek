<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peserta_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->date('tanggal');

            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();

            $table->string('status')->default('hadir');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};