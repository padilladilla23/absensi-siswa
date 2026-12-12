<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            if (!Schema::hasColumn('pengaturan', 'tema_warna')) {
                $table->string('tema_warna', 40)->default('sakura_pink')->after('jam_masuk_batas');
            }
            if (!Schema::hasColumn('pengaturan', 'mode_pengembang')) {
                $table->boolean('mode_pengembang')->default(true)->after('tema_warna');
            }
            if (!Schema::hasColumn('pengaturan', 'tampilkan_jam_realtime')) {
                $table->boolean('tampilkan_jam_realtime')->default(true)->after('mode_pengembang');
            }
            if (!Schema::hasColumn('pengaturan', 'catatan_pengembang')) {
                $table->text('catatan_pengembang')->nullable()->after('tampilkan_jam_realtime');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $cols = array_filter([
                'tema_warna',
                'mode_pengembang',
                'tampilkan_jam_realtime',
                'catatan_pengembang',
            ], fn ($col) => Schema::hasColumn('pengaturan', $col));

            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
