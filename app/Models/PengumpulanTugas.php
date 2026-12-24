<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    use HasFactory;

    protected $table = 'pengumpulan_tugas';

    protected $primaryKey = 'id_pengumpulan';

    protected $fillable = [
        'id_tugas',
        'id_siswa',
        'catatan_siswa',
        'file_path',
        'nama_file_asli',
        'ukuran_file',
        'tipe_file',
        'status',
        'nilai',
        'catatan_guru',
        'dinilai_pada',
    ];

    protected function casts(): array
    {
        return [
            'dinilai_pada' => 'datetime',
            'nilai' => 'integer',
        ];
    }

    /**
     * Relasi ke Tugas
     */
    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'id_tugas', 'id_tugas');
    }

    /**
     * Relasi ke Siswa
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
}
