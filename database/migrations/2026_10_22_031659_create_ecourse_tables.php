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
        // 1. Tabel Materi Pembelajaran E-Course
        Schema::create('materi', function (Blueprint $table) {
            $table->id('id_materi');
            $table->unsignedBigInteger('id_penugasan');
            $table->unsignedBigInteger('id_guru');
            $table->unsignedBigInteger('id_kelas');
            $table->string('mata_pelajaran');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('tipe')->default('dokumen'); // 'dokumen', 'video', 'tautan'
            $table->string('file_path')->nullable();
            $table->string('nama_file_asli')->nullable();
            $table->unsignedBigInteger('ukuran_file')->nullable();
            $table->string('tipe_file', 50)->nullable();
            $table->string('tautan_eksternal', 500)->nullable();
            $table->string('status', 30)->default('publikasi'); // 'publikasi', 'draft'
            $table->timestamps();

            $table->foreign('id_penugasan')
                ->references('id_penugasan')
                ->on('penugasan_guru')
                ->cascadeOnDelete();

            $table->foreign('id_guru')
                ->references('id_guru')
                ->on('guru')
                ->cascadeOnDelete();

            $table->foreign('id_kelas')
                ->references('id_kelas')
                ->on('kelas')
                ->cascadeOnDelete();

            $table->index(['id_kelas', 'mata_pelajaran']);
            $table->index('id_guru');
        });

        // 2. Tabel Tugas Siswa E-Course
        Schema::create('tugas', function (Blueprint $table) {
            $table->id('id_tugas');
            $table->unsignedBigInteger('id_penugasan');
            $table->unsignedBigInteger('id_guru');
            $table->unsignedBigInteger('id_kelas');
            $table->string('mata_pelajaran');
            $table->string('judul');
            $table->text('deskripsi');
            $table->text('petunjuk')->nullable();
            $table->string('file_lampiran')->nullable();
            $table->string('nama_file_lampiran')->nullable();
            $table->dateTime('tenggat_waktu')->nullable();
            $table->unsignedSmallInteger('poin_maksimal')->default(100);
            $table->string('status', 30)->default('aktif'); // 'aktif', 'ditutup'
            $table->timestamps();

            $table->foreign('id_penugasan')
                ->references('id_penugasan')
                ->on('penugasan_guru')
                ->cascadeOnDelete();

            $table->foreign('id_guru')
                ->references('id_guru')
                ->on('guru')
                ->cascadeOnDelete();

            $table->foreign('id_kelas')
                ->references('id_kelas')
                ->on('kelas')
                ->cascadeOnDelete();

            $table->index(['id_kelas', 'mata_pelajaran']);
            $table->index('id_guru');
        });

        // 3. Tabel Pengumpulan Tugas & Penilaian Siswa
        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id('id_pengumpulan');
            $table->unsignedBigInteger('id_tugas');
            $table->unsignedBigInteger('id_siswa');
            $table->text('catatan_siswa')->nullable();
            $table->string('file_path')->nullable();
            $table->string('nama_file_asli')->nullable();
            $table->unsignedBigInteger('ukuran_file')->nullable();
            $table->string('tipe_file', 50)->nullable();
            $table->string('status', 30)->default('dikumpulkan'); // 'dikumpulkan', 'dinilai', 'terlambat'
            $table->unsignedSmallInteger('nilai')->nullable();
            $table->text('catatan_guru')->nullable();
            $table->dateTime('dinilai_pada')->nullable();
            $table->timestamps();

            $table->foreign('id_tugas')
                ->references('id_tugas')
                ->on('tugas')
                ->cascadeOnDelete();

            $table->foreign('id_siswa')
                ->references('id_siswa')
                ->on('siswa')
                ->cascadeOnDelete();

            $table->unique(['id_tugas', 'id_siswa'], 'unique_tugas_siswa');
            $table->index('id_siswa');
            $table->index('id_tugas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumpulan_tugas');
        Schema::dropIfExists('tugas');
        Schema::dropIfExists('materi');
    }
};
