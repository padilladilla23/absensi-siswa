<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            if (!Schema::hasColumn('pengaturan', 'mode_tampilan')) {
                $table->string('mode_tampilan', 10)->default('light')->after('tema_warna');
            }
            if (!Schema::hasColumn('pengaturan', 'warna_kustom')) {
                $table->string('warna_kustom', 20)->nullable()->after('mode_tampilan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $cols = array_filter([
                'mode_tampilan',
                'warna_kustom',
            ], fn ($col) => Schema::hasColumn('pengaturan', $col));

            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
