<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kehadirans', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tabel siswa
            $table->foreignId('siswa_id')
                  ->constrained('siswa')
                  ->cascadeOnDelete();

            // Relasi dengan tabel users (guru/admin)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Tanggal dan jam kehadiran
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();

            // Status kehadiran siswa
            $table->enum('status', [
                'Hadir',
                'Sakit',
                'Izin',
                'Alpa'
            ]);

            // Keterangan tambahan
            $table->text('keterangan')->nullable();

            // File bukti izin atau sakit
            $table->string('bukti_file')->nullable();

            $table->timestamps();

            // Mencegah absensi ganda dalam satu hari
            $table->unique(['siswa_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kehadirans');
    }
};