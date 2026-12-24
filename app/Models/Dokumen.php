<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;

    protected $table = 'dokumen';

    protected $primaryKey = 'id_dokumen';

    protected $fillable = [
        'id_kategori',
        'id_user',
        'judul',
        'nomor_dokumen',
        'deskripsi',
        'nama_file_asli',
        'file_path',
        'tipe_file',
        'ukuran_file',
        'tahun_dokumen',
        'jumlah_unduhan',
    ];

    /**
     * Relasi ke kategori dokumen
     */
    public function kategori()
    {
        return $this->belongsTo(KategoriDokumen::class, 'id_kategori', 'id_kategori');
    }

    /**
     * Relasi ke user pengunggah
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Format ukuran berkas (bytes -> KB/MB)
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) $this->ukuran_file;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }

    /**
     * Warna badge ekstensi berkas
     */
    public function getBadgeClassAttribute(): string
    {
        return match (strtolower($this->tipe_file)) {
            'pdf' => 'badge-pdf',
            'doc', 'docx' => 'badge-word',
            'xls', 'xlsx' => 'badge-excel',
            'ppt', 'pptx' => 'badge-powerpoint',
            'zip', 'rar' => 'badge-archive',
            'jpg', 'jpeg', 'png' => 'badge-image',
            default => 'badge-other',
        };
    }
}
