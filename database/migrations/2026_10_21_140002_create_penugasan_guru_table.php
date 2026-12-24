<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan_guru', function (Blueprint $table) {
            $table->id('id_penugasan');
            $table->unsignedBigInteger('id_guru');
            $table->unsignedBigInteger('id_kelas');
            $table->string('peran')->default('Guru Kelas'); // 'Guru Kelas', 'Wali Kelas', 'Guru Mapel'
            $table->string('mata_pelajaran')->nullable();
            $table->string('tahun_ajaran', 20)->default('2026/2027');
            $table->timestamps();

            $table->foreign('id_guru')
                ->references('id_guru')
                ->on('guru')
                ->cascadeOnDelete();

            $table->foreign('id_kelas')
                ->references('id_kelas')
                ->on('kelas')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan_guru');
    }
};
