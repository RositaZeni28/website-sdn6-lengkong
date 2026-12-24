<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenugasanGuru extends Model
{
    use HasFactory;

    protected $table = 'penugasan_guru';

    protected $primaryKey = 'id_penugasan';

    protected $fillable = [
        'id_guru',
        'id_kelas',
        'peran',
        'mata_pelajaran',
        'tahun_ajaran',
    ];

    /**
     * Relasi ke Guru
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    /**
     * Relasi ke Kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    /**
     * Relasi ke Materi pada penugasan ini
     */
    public function materi()
    {
        return $this->hasMany(Materi::class, 'id_penugasan', 'id_penugasan');
    }

    /**
     * Relasi ke Tugas pada penugasan ini
     */
    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'id_penugasan', 'id_penugasan');
    }
}
