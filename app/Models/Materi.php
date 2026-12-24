<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materi';

    protected $primaryKey = 'id_materi';

    protected $fillable = [
        'id_penugasan',
        'id_guru',
        'id_kelas',
        'mata_pelajaran',
        'judul',
        'deskripsi',
        'tipe',
        'file_path',
        'nama_file_asli',
        'ukuran_file',
        'tipe_file',
        'tautan_eksternal',
        'status',
    ];

    /**
     * Relasi ke Penugasan Guru
     */
    public function penugasan()
    {
        return $this->belongsTo(PenugasanGuru::class, 'id_penugasan', 'id_penugasan');
    }

    /**
     * Relasi ke Guru pembuat materi
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    /**
     * Relasi ke Kelas target materi
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }
}
