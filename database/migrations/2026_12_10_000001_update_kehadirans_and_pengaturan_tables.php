<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Perbaiki foreign key kehadirans.siswa_id agar mengarah ke tabel siswas
        Schema::table('kehadirans', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
            $table->foreign('siswa_id')
                ->references('id')
                ->on('siswas')
                ->cascadeOnDelete();
        });

        // Tambahkan kolom pendukung pengaturan sekolah
        Schema::table('pengaturan', function (Blueprint $table) {
            if (!Schema::hasColumn('pengaturan', 'npsn')) {
                $table->string('npsn', 30)->nullable()->after('nama_sekolah');
            }
            if (!Schema::hasColumn('pengaturan', 'telepon')) {
                $table->string('telepon', 30)->nullable()->after('alamat_sekolah');
            }
            if (!Schema::hasColumn('pengaturan', 'email')) {
                $table->string('email', 100)->nullable()->after('telepon');
            }
            if (!Schema::hasColumn('pengaturan', 'kepala_sekolah')) {
                $table->string('kepala_sekolah')->nullable()->after('email');
            }
            if (!Schema::hasColumn('pengaturan', 'nip_kepala_sekolah')) {
                $table->string('nip_kepala_sekolah', 50)->nullable()->after('kepala_sekolah');
            }
            if (!Schema::hasColumn('pengaturan', 'jam_masuk_batas')) {
                $table->time('jam_masuk_batas')->default('07:30:00')->after('logo');
            }
        });

        // Isi data awal pengaturan sekolah jika belum ada
        if (DB::table('pengaturan')->count() === 0) {
            DB::table('pengaturan')->insert([
                'nama_sekolah' => 'SMKN 1 Tilatang Kamang',
                'npsn' => '10300303',
                'alamat_sekolah' => 'Jl. Raya Pekan Kamis, Kec. Tilatang Kamang, Kab. Agam, Sumatera Barat',
                'kepala_sekolah' => 'Kepala Sekolah',
                'jam_masuk_batas' => '07:30:00',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $cols = array_filter([
                'npsn',
                'telepon',
                'email',
                'kepala_sekolah',
                'nip_kepala_sekolah',
                'jam_masuk_batas',
            ], fn ($col) => Schema::hasColumn('pengaturan', $col));

            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
