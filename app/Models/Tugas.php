<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $primaryKey = 'id_tugas';

    protected $fillable = [
        'id_penugasan',
        'id_guru',
        'id_kelas',
        'mata_pelajaran',
        'judul',
        'deskripsi',
        'petunjuk',
        'file_lampiran',
        'nama_file_lampiran',
        'tenggat_waktu',
        'poin_maksimal',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tenggat_waktu' => 'datetime',
            'poin_maksimal' => 'integer',
        ];
    }

    /**
     * Relasi ke Penugasan Guru
     */
    public function penugasan()
    {
        return $this->belongsTo(PenugasanGuru::class, 'id_penugasan', 'id_penugasan');
    }

    /**
     * Relasi ke Guru pembuat tugas
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    /**
     * Relasi ke Kelas target tugas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    /**
     * Relasi ke seluruh pengumpulan siswa untuk tugas ini
     */
    public function pengumpulan()
    {
        return $this->hasMany(PengumpulanTugas::class, 'id_tugas', 'id_tugas');
    }

    /**
     * Pengumpulan tugas oleh siswa tertentu
     */
    public function pengumpulanSiswa($idSiswa)
    {
        return $this->pengumpulan()->where('id_siswa', $idSiswa)->first();
    }
}
