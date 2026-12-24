<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use App\Models\Guru;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman Company Profile SD Negeri 6 Lengkong.
     */
    public function index()
    {
        // 1. Data Profil Resmi Sekolah (Sumber: Dapodik SD Negeri 6 Lengkong)
        $sekolah = [
            'nama' => 'SD Negeri 6 Lengkong',
            'npsn' => '20340899',
            'status' => 'Negeri',
            'bentuk_pendidikan' => 'Sekolah Dasar (SD)',
            'status_kepemilikan' => 'Pemerintah Daerah',
            'sk_pendirian' => '421.2/029/XI/39/84',
            'tanggal_sk_pendirian' => '15 Oktober 1984',
            'sk_operasional' => '421.2/029/XI/39/84',
            'tanggal_sk_operasional' => '15 Oktober 1984',
            'alamat' => 'Lengkong, RT 01 / RW 05',
            'desa_kelurahan' => 'Lengkong',
            'kecamatan' => 'Rakit',
            'kabupaten' => 'Banjarnegara',
            'provinsi' => 'Jawa Tengah',
            'kode_pos' => '53463',
            'posisi_geografis' => [
                'lintang' => '-7.4067',
                'bujur' => '109.5704',
            ],
            'kontak' => [
                'telepon' => '082138700553',
                'email' => 'sdnegeri6lengkong@gmail.com',
                'website' => '-',
            ],
            'operasional' => [
                'waktu' => 'Pagi / 6 hari',
                'jam_kerja' => 'Senin – Sabtu: 07.00 – 13.00 WIB',
                'daya_listrik' => '900 Watt (PLN)',
                'internet' => 'Roda Dinar Network',
            ],
            'kepala_sekolah' => [
                'nama' => 'AMIN FIRDAUS, S.Pd.SD.',
                'nip' => '19700419 200501 1 006',
            ],
        ];

        // 2. Data Statistik Terverifikasi (Sumber: Dapodik SD Negeri 6 Lengkong)
        $statistik = [
            'total_siswa' => 69,
            'siswa_laki' => 30,
            'siswa_perempuan' => 39,
            'total_guru_staf' => 11,
            'total_rombel' => 6,
            'tahun_berdiri' => '1984',
        ];

        // 3. Visi & Misi Resmi (Sumber: Dokumen Visi & Misi SD Negeri 6 Lengkong)
        $visiMisi = [
            'visi' => 'Terwujudnya Murid Yang Spiritual Religius, Tegas Empati, Kritis Intelektual, Aktif, Peduli, Inklusif dan Kreatif.',
            'singkatan_visi' => 'SITEKI APIK',
            'indikator_visi' => [
                [
                    'judul' => 'Spiritual Religius',
                    'icon' => '🕌',
                    'deskripsi' => 'Lulusan dapat menggabungkan pengalaman spiritual dengan keyakinan dan praktik agama mereka. Mencari makna hidup dan kedamaian batin melalui ajaran agama yang mereka anut, dan mencoba menghidupi nilai-nilai agama dalam kehidupan sehari-hari.',
                ],
                [
                    'judul' => 'Tegas Empati',
                    'icon' => '🤝',
                    'deskripsi' => 'Lulusan memiliki kemampuan mengkombinasikan keduanya, yaitu ketegasan yang penuh empati, sangat penting untuk membangun hubungan yang sehat dan efektif, baik dalam hubungan pribadi maupun profesional.',
                ],
                [
                    'judul' => 'Kritis Intelektual',
                    'icon' => '🧠',
                    'deskripsi' => 'Lulusan memiliki kemampuan mengevaluasi informasi, memecahkan masalah, dan mengambil keputusan yang logis berdasarkan data.',
                ],
                [
                    'judul' => 'Aktif',
                    'icon' => '⚡',
                    'deskripsi' => 'Lulusan memiliki sifat atau ciri khas seseorang yang cenderung proaktif, energik, dan suka bertindak, tidak hanya menunggu sesuatu terjadi, tetapi juga mengambil inisiatif untuk membuat sesuatu terjadi.',
                ],
                [
                    'judul' => 'Peduli Lingkungan',
                    'icon' => '🌱',
                    'deskripsi' => 'Lulusan memiliki kesadaran dan kepedulian tinggi terhadap isu-isu lingkungan, serta mampu berkontribusi dalam menjaga kelestarian alam.',
                ],
                [
                    'judul' => 'Inklusif',
                    'icon' => '🤗',
                    'deskripsi' => 'Lulusan mampu menerima dan menghargai perbedaan, serta mendorong terciptanya lingkungan yang ramah bagi semua orang.',
                ],
                [
                    'judul' => 'Kreatif',
                    'icon' => '💡',
                    'deskripsi' => 'Lulusan kemampuan berpikir kreatif, inovatif, dan menghasilkan solusi baru untuk berbagai tantangan.',
                ],
            ],
            // 8 poin Misi sesuai urutan dan kata-kata asli dokumen resmi
            'misi' => [
                'Memberikan keteladanan ucapan dan perilaku yang mencerminkan sikap orang beragama.',
                'Melaksanakan pembiasaan ibadah, kajian, dan kegiatan keagamaan lainnya.',
                'Membangun rasa kepedulian dan empati terhadap sesama dan lingkungan sekitar.',
                'Mendorong peserta didik untuk berani mengemukakan ide-ide orisinal dan out-of-the-box.',
                'Mendorong peserta didik untuk terlibat aktif dalam kegiatan sosial, lingkungan, dan kemasyarakatan.',
                'Membangun rasa kepedulian dan empati terhadap sesama dan lingkungan sekitar.',
                'Menyediakan lingkungan belajar yang ramah, aman, nyaman, dan terbuka bagi semua peserta didik tanpa memandang latar belakang sosial, suku, ras, ataupun agama.',
                'Melaksanakan beragam kegiatan yang mendorong peserta didik untuk selalu mencari, menemukan, dan mengembangkan ide-ide baru.',
            ],
        ];

        // 4. Data Guru & Tenaga Kependidikan Resmi (Sumber: Pembagian Tugas & Dapodik TA 2026/2027)
        $daftarGuru = [
            [
                'nama' => 'AMIN FIRDAUS, S.Pd.SD.',
                'jabatan' => 'Kepala Sekolah',
                'tugas' => 'Kepala Sekolah',
                'status_kepegawaian' => 'PNS',
                'nip' => '19700419 200501 1 006',
                'gender' => 'L',
            ],
            [
                'nama' => 'SUMIYATI, S.Pd.SD.',
                'jabatan' => 'Guru Kelas',
                'tugas' => 'Wali Kelas I',
                'status_kepegawaian' => 'PPPK',
                'nip' => '19811201 202321 2 010',
                'gender' => 'P',
            ],
            [
                'nama' => 'ROKHAYANAH, S.Pd.SD.',
                'jabatan' => 'Guru Kelas',
                'tugas' => 'Wali Kelas II',
                'status_kepegawaian' => 'PPPK',
                'nip' => '19730404 202121 2 005',
                'gender' => 'P',
            ],
            [
                'nama' => 'DWI FAJRIYATI, S.Pd.',
                'jabatan' => 'Guru Kelas',
                'tugas' => 'Wali Kelas III',
                'status_kepegawaian' => 'PPPK',
                'nip' => '19880303 202321 2 023',
                'gender' => 'P',
            ],
            [
                'nama' => 'RISMA MAULINTIKA, S.T.',
                'jabatan' => 'Guru Kelas',
                'tugas' => 'Wali Kelas IV',
                'status_kepegawaian' => 'Guru',
                'nip' => null,
                'gender' => 'P',
            ],
            [
                'nama' => 'SUGIARTI, S.Pd.SD.',
                'jabatan' => 'Guru Kelas',
                'tugas' => 'Wali Kelas V',
                'status_kepegawaian' => 'PPPK',
                'nip' => '19831123 202321 2 015',
                'gender' => 'P',
            ],
            [
                'nama' => 'RAVEL PRAPANCA, S.Pd.',
                'jabatan' => 'Guru Kelas',
                'tugas' => 'Wali Kelas VI',
                'status_kepegawaian' => 'PPPK',
                'nip' => '19961120 202321 1 003',
                'gender' => 'L',
            ],
            [
                'nama' => 'ARIF BUDIMAN, S.Pd.',
                'jabatan' => 'Guru Mata Pelajaran',
                'tugas' => 'Guru PJOK (Kelas I–VI)',
                'status_kepegawaian' => 'PPPK',
                'nip' => '19850407 202121 1 001',
                'gender' => 'L',
            ],
            [
                'nama' => 'MAULIDA RIZQI SOLIKHAH, S.Pd.',
                'jabatan' => 'Guru Mata Pelajaran',
                'tugas' => 'Guru PAI (Kelas I–VI)',
                'status_kepegawaian' => 'Guru',
                'nip' => null,
                'gender' => 'P',
            ],
            [
                'nama' => 'SUSTIA RAHAYU AP.',
                'jabatan' => 'Guru Mata Pelajaran',
                'tugas' => 'Guru Mulok (Kelas I–VI)',
                'status_kepegawaian' => 'Guru',
                'nip' => null,
                'gender' => 'P',
            ],
            [
                'nama' => 'SUKARSAN',
                'jabatan' => 'Tenaga Kependidikan',
                'tugas' => 'Penjaga Sekolah',
                'status_kepegawaian' => 'PPPK',
                'nip' => '19820215 202521 1 014',
                'gender' => 'L',
            ],
        ];

        // 5. Dokumentasi Resmi Sekolah yang telah Dipublikasikan
        // Hanya memuat data berstatus 'published' untuk umum
        $dokumentasiPublished = Dokumentasi::published()
            ->latest('tanggal_kegiatan')
            ->latest('id_dokumentasi')
            ->take(6)
            ->get();

        // Dokumentasi kategori prestasi & kegiatan umum
        $kegiatan = $dokumentasiPublished->filter(function ($item) {
            return strtolower($item->kategori) !== 'prestasi';
        })->values();

        $prestasi = $dokumentasiPublished->filter(function ($item) {
            return strtolower($item->kategori) === 'prestasi';
        })->values();

        return view('pages.home', compact(
            'sekolah',
            'statistik',
            'visiMisi',
            'daftarGuru',
            'kegiatan',
            'prestasi',
            'dokumentasiPublished'
        ));
    }
}
