<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $primaryKey = 'id_guru';

    protected $fillable = [
        'id_user',
        'nama_guru',
        'jabatan',
        'nip',
        'foto',
    ];

    /**
     * Relasi ke user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi ke penugasan mengajar
     */
    public function penugasan()
    {
        return $this->hasMany(PenugasanGuru::class, 'id_guru', 'id_guru');
    }

    /**
     * Relasi kelas yang diajar
     */
    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'penugasan_guru', 'id_guru', 'id_kelas')
            ->withPivot(['peran', 'mata_pelajaran', 'tahun_ajaran'])
            ->withTimestamps();
    }

    /**
     * Relasi materi yang dibuat oleh guru
     */
    public function materi()
    {
        return $this->hasMany(Materi::class, 'id_guru', 'id_guru');
    }

    /**
     * Relasi tugas yang dibuat oleh guru
     */
    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'id_guru', 'id_guru');
    }
}
