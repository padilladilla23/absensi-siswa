
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {

            $table->foreignId('kelas_id')
                  ->constrained('kelas')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->string('nis', 50)->unique();

            $table->string('nama_siswa', 255);

            $table->enum('jenis_kelamin', [
                'Laki-laki',
                'Perempuan'
            ]);

            $table->text('alamat')->nullable();

            $table->string('foto')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {

            $table->dropForeign(['kelas_id']);

            $table->dropUnique(['nis']);

            $table->dropColumn([
                'kelas_id',
                'nis',
                'nama_siswa',
                'jenis_kelamin',
                'alamat',
                'foto'
            ]);

        });
    }
};
