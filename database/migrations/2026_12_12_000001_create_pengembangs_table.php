<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('peran')->default('Pengembang Website');
            $table->string('kelas_jurusan')->nullable();
            $table->string('nis', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('no_hp', 30)->nullable();
            $table->string('instagram')->nullable();
            $table->string('github')->nullable();
            $table->text('bio')->nullable();
            $table->string('motto')->nullable();
            $table->string('foto')->nullable();
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembangs');
    }
};
