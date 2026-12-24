<?php

namespace Database\Seeders;

use App\Models\Dokumen;
use App\Models\KategoriDokumen;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DokumenSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin')->first();
        $kepsek = User::where('username', 'kepsek')->first();
        $guru = User::where('username', 'guru01')->first();

        $catKurikulum = KategoriDokumen::where('slug', 'kurikulum-pembelajaran')->first();
        $catAdmin = KategoriDokumen::where('slug', 'administrasi-tata-usaha')->first();
        $catKesiswaan = KategoriDokumen::where('slug', 'kesiswaan-ekstrakurikuler')->first();
        $catLaporan = KategoriDokumen::where('slug', 'laporan-akreditasi')->first();

        // Buat folder privat penyimpanan jika belum ada
        if (! Storage::disk('local')->exists('dokumen')) {
            Storage::disk('local')->makeDirectory('dokumen');
        }

        // File sample 1 (PDF)
        $samplePdfContent = "%PDF-1.4\n1 0 obj\n<< /Title (Dokumen Resmi SD Negeri 6 Lengkong) >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF";
        $pdfPath = 'dokumen/sk_pembagian_tugas_2026.pdf';
        Storage::disk('local')->put($pdfPath, $samplePdfContent);

        // File sample 2 (PDF)
        $kospPdfContent = "%PDF-1.4\n1 0 obj\n<< /Title (Kurikulum Operasional Satuan Pendidikan SDN 6 Lengkong) >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF";
        $kospPath = 'dokumen/kosp_kurikulum_merdeka_2026.pdf';
        Storage::disk('local')->put($kospPath, $kospPdfContent);

        // File sample 3 (DOCX / text)
        $rppContent = "RENCANA PELAKSANAAN PEMBELAJARAN (RPP) INOVATIF - SD NEGERI 6 LENGKONG\nSemester Ganjil 2026/2027\nMata Pelajaran: IPAS & Karakter Profil Pelajar Pancasila";
        $rppPath = 'dokumen/modul_ajar_ipas_kelas_4.docx';
        Storage::disk('local')->put($rppPath, $rppContent);

        // File sample 4 (PDF)
        $tatibContent = "%PDF-1.4\n1 0 obj\n<< /Title (Buku Panduan Tata Tertib Peserta Didik) >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF";
        $tatibPath = 'dokumen/panduan_tata_tertib_sekolah.pdf';
        Storage::disk('local')->put($tatibPath, $tatibContent);

        $documents = [
            [
                'id_kategori' => $catAdmin?->id_kategori ?? 1,
                'id_user' => $kepsek?->id_user ?? $admin?->id_user,
                'judul' => 'Surat Keputusan (SK) Pembagian Tugas Pendidik & Tenaga Kependidikan',
                'nomor_dokumen' => '421.2/015/SDN6/VII/2026',
                'deskripsi' => 'SK Kepala Sekolah tentang penetapan beban kerja mengajar dan tugas tambahan guru tahun ajaran 2026/2027.',
                'nama_file_asli' => 'SK_Pembagian_Tugas_2026.pdf',
                'file_path' => $pdfPath,
                'tipe_file' => 'pdf',
                'ukuran_file' => strlen($samplePdfContent),
                'tahun_dokumen' => '2026',
                'jumlah_unduhan' => 14,
            ],
            [
                'id_kategori' => $catKurikulum?->id_kategori ?? 1,
                'id_user' => $admin?->id_user,
                'judul' => 'Kurikulum Operasional Satuan Pendidikan (KOSP) SD Negeri 6 Lengkong',
                'nomor_dokumen' => '421.2/KOSP/SDN6/2026',
                'deskripsi' => 'Pedoman penyelenggaraan kurikulum merdeka dan program unggulan SITEKI APIK.',
                'nama_file_asli' => 'KOSP_Kurikulum_Merdeka_2026.pdf',
                'file_path' => $kospPath,
                'tipe_file' => 'pdf',
                'ukuran_file' => strlen($kospPdfContent),
                'tahun_dokumen' => '2026',
                'jumlah_unduhan' => 28,
            ],
            [
                'id_kategori' => $catKurikulum?->id_kategori ?? 1,
                'id_user' => $guru?->id_user ?? $admin?->id_user,
                'judul' => 'Modul Ajar & Perangkat Pembelajaran IPAS Kelas IV',
                'nomor_dokumen' => 'MOD-IPAS-IV-2026',
                'deskripsi' => 'Rancangan modul ajar berbasis proyek pembelajaran interaktif bagi siswa kelas IV.',
                'nama_file_asli' => 'Modul_Ajar_IPAS_Kelas_IV.docx',
                'file_path' => $rppPath,
                'tipe_file' => 'docx',
                'ukuran_file' => strlen($rppContent),
                'tahun_dokumen' => '2026',
                'jumlah_unduhan' => 9,
            ],
            [
                'id_kategori' => $catKesiswaan?->id_kategori ?? 1,
                'id_user' => $admin?->id_user,
                'judul' => 'Buku Panduan Tata Tertib & Kode Etik Peserta Didik',
                'nomor_dokumen' => 'TATIB/SDN6/2026',
                'deskripsi' => 'Pedoman disiplin, etika kesantunan, dan pembentukan karakter anak didik di lingkungan sekolah.',
                'nama_file_asli' => 'Panduan_Tata_Tertib_Sekolah.pdf',
                'file_path' => $tatibPath,
                'tipe_file' => 'pdf',
                'ukuran_file' => strlen($tatibContent),
                'tahun_dokumen' => '2026',
                'jumlah_unduhan' => 35,
            ],
        ];

        foreach ($documents as $doc) {
            Dokumen::updateOrCreate(
                ['judul' => $doc['judul']],
                $doc
            );
        }
    }
}
