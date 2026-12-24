<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Dokumentasi extends Model
{
    use HasFactory;

    protected $table = 'dokumentasi';

    protected $primaryKey = 'id_dokumentasi';

    protected $fillable = [
        'id_user',
        'judul',
        'slug',
        'kategori',
        'tanggal_kegiatan',
        'gambar',
        'caption_gambar',
        'ringkasan',
        'deskripsi',
        'status',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'views_count' => 'integer',
        ];
    }

    /**
     * Relasi ke akun admin pembuat dokumentasi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Scope untuk dokumentasi yang berstatus dipublikasikan.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope untuk dokumentasi yang masih berstatus draf.
     */
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    /**
     * Mendapatkan URL gambar yang valid melalui disk storage public.
     */
    public function getGambarUrlAttribute(): string
    {
        if (empty($this->gambar)) {
            return asset('images/logo.png');
        }

        return Storage::disk('public')->url($this->gambar);
    }

    /**
     * Ringkasan deskripsi yang aman untuk kartu dan cuplikan publik.
     */
    public function getRingkasanTextAttribute(): string
    {
        if (! empty($this->ringkasan)) {
            return $this->ringkasan;
        }

        return Str::limit(strip_tags($this->deskripsi ?? ''), 130);
    }

    /**
     * Format tanggal kegiatan dalam format Indonesia yang elegan.
     */
    public function getFormattedTanggalAttribute(): string
    {
        if (! $this->tanggal_kegiatan) {
            return '-';
        }

        return Carbon::parse($this->tanggal_kegiatan)->translatedFormat('d F Y');
    }

    /**
     * Warna & kelas badge untuk kategori dokumentasi.
     */
    public function getBadgeClassAttribute(): string
    {
        return match (strtolower($this->kategori ?? '')) {
            'prestasi' => 'badge-prestasi',
            'kegiatan' => 'badge-kegiatan',
            'akademik' => 'badge-akademik',
            'ekstrakurikuler' => 'badge-ekskul',
            'fasilitas' => 'badge-fasilitas',
            default => 'badge-umum',
        };
    }
}
