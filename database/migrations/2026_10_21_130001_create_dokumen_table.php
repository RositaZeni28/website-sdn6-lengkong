<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id('id_dokumen');
            $table->unsignedBigInteger('id_kategori');
            $table->unsignedBigInteger('id_user');
            $table->string('judul');
            $table->string('nomor_dokumen')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('nama_file_asli');
            $table->string('file_path');
            $table->string('tipe_file', 20);
            $table->unsignedBigInteger('ukuran_file'); // bytes
            $table->string('tahun_dokumen', 4)->nullable();
            $table->unsignedInteger('jumlah_unduhan')->default(0);
            $table->timestamps();

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori_dokumen')
                ->cascadeOnDelete();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen');
    }
};
