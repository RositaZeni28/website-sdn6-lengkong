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
        Schema::create('dokumentasi', function (Blueprint $table) {
            $table->id('id_dokumentasi');
            $table->unsignedBigInteger('id_user');
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori', 50)->index();
            $table->date('tanggal_kegiatan')->index();
            $table->string('gambar');
            $table->string('caption_gambar')->nullable();
            $table->text('ringkasan')->nullable();
            $table->mediumText('deskripsi');
            $table->string('status', 20)->default('draft')->index(); // 'draft' or 'published'
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumentasi');
    }
};
