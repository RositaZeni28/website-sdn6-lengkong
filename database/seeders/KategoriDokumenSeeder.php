<?php

namespace Database\Seeders;

use App\Models\KategoriDokumen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriDokumenSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'nama_kategori' => 'Kurikulum & Pembelajaran',
                'deskripsi' => 'RPP, silabus, modul ajar, dan perangkat pembelajaran kurikulum merdeka.',
            ],
            [
                'nama_kategori' => 'Administrasi & Tata Usaha',
                'deskripsi' => 'Surat keputusan (SK), surat edaran dinas, dan SOP sekolah.',
            ],
            [
                'nama_kategori' => 'Kepegawaian & PTK',
                'deskripsi' => 'Berkas profil pendidik, sertifikasi guru, dan pelatihan kepegawaian.',
            ],
            [
                'nama_kategori' => 'Kesiswaan & Ekstrakurikuler',
                'deskripsi' => 'Tata tertib sekolah, panduan kegiatan siswa, dan jadwal ekskul.',
            ],
            [
                'nama_kategori' => 'Laporan & Akreditasi',
                'deskripsi' => 'Laporan pertanggungjawaban kegiatan, evaluasi diri sekolah, dan berkas akreditasi.',
            ],
        ];

        foreach ($categories as $cat) {
            KategoriDokumen::updateOrCreate(
                ['slug' => Str::slug($cat['nama_kategori'])],
                [
                    'nama_kategori' => $cat['nama_kategori'],
                    'deskripsi' => $cat['deskripsi'],
                ]
            );
        }
    }
}
