<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'tahun_ajaran',
    ];

    /**
     * Relasi ke siswa di kelas ini
     */
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'id_kelas', 'id_kelas');
    }

    /**
     * Relasi ke penugasan guru
     */
    public function penugasan()
    {
        return $this->hasMany(PenugasanGuru::class, 'id_kelas', 'id_kelas');
    }

    /**
     * Relasi guru yang mengajar di kelas ini
     */
    public function guru()
    {
        return $this->belongsToMany(Guru::class, 'penugasan_guru', 'id_kelas', 'id_guru')
            ->withPivot(['peran', 'mata_pelajaran', 'tahun_ajaran'])
            ->withTimestamps();
    }

    /**
     * Relasi ke materi di kelas ini
     */
    public function materi()
    {
        return $this->hasMany(Materi::class, 'id_kelas', 'id_kelas');
    }

    /**
     * Relasi ke tugas di kelas ini
     */
    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'id_kelas', 'id_kelas');
    }
}
