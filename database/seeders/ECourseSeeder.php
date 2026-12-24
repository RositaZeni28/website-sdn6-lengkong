<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\PengumpulanTugas;
use App\Models\PenugasanGuru;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ECourseSeeder extends Seeder
{
    public function run(): void
    {
        $defaultTahun = '2026/2027';

        // 1. Lengkapi Penugasan Guru untuk guru-guru yang ada
        $penugasanData = [
            // guru01 (Sumiyati) -> Kelas 4 (Tematik & IPAS)
            ['username' => 'guru01', 'tingkat' => 4, 'peran' => 'Guru Kelas', 'mapel' => 'Tematik & IPAS'],
            // guru_risma -> Kelas 1
            ['username' => 'guru_risma', 'tingkat' => 1, 'peran' => 'Guru Kelas', 'mapel' => 'Tematik & Literasi Dasar'],
            // guru_dwifajriyati -> Kelas 2
            ['username' => 'guru_dwifajriyati', 'tingkat' => 2, 'peran' => 'Guru Kelas', 'mapel' => 'Tematik & Berhitung Asik'],
            // guru_sugiarti -> Kelas 3
            ['username' => 'guru_sugiarti', 'tingkat' => 3, 'peran' => 'Guru Kelas', 'mapel' => 'Tematik & IPAS'],
            // guru_ravel -> Kelas 5
            ['username' => 'guru_ravel', 'tingkat' => 5, 'peran' => 'Guru Kelas', 'mapel' => 'Tematik & IPAS'],
            // guru_arif -> Kelas 4 (PJOK)
            ['username' => 'guru_arif', 'tingkat' => 4, 'peran' => 'Guru Mapel', 'mapel' => 'Pendidikan Jasmani (PJOK)'],
            // guru_maulida -> Kelas 4 (PAI)
            ['username' => 'guru_maulida', 'tingkat' => 4, 'peran' => 'Guru Mapel', 'mapel' => 'Pendidikan Agama Islam (PAI)'],
            // guru_sustia -> Kelas 4 (Muatan Lokal)
            ['username' => 'guru_sustia', 'tingkat' => 4, 'peran' => 'Guru Mapel', 'mapel' => 'Muatan Lokal Bahasa Jawa'],
        ];

        $kelasList = Kelas::all()->keyBy('tingkat');

        foreach ($penugasanData as $item) {
            $guru = Guru::whereHas('user', function ($q) use ($item) {
                $q->where('username', $item['username']);
            })->first();

            $kelas = $kelasList->get($item['tingkat']);

            if ($guru && $kelas) {
                PenugasanGuru::updateOrCreate(
                    [
                        'id_guru' => $guru->id_guru,
                        'id_kelas' => $kelas->id_kelas,
                        'mata_pelajaran' => $item['mapel'],
                    ],
                    [
                        'peran' => $item['peran'],
                        'tahun_ajaran' => $defaultTahun,
                    ]
                );
            }
        }

        // 2. Buat contoh materi pembelajaran untuk Kelas 4 oleh Sumiyati (guru01)
        $penugasanSumiyati = PenugasanGuru::whereHas('guru.user', function ($q) {
            $q->where('username', 'guru01');
        })->whereHas('kelas', function ($q) {
            $q->where('tingkat', 4);
        })->first();

        if ($penugasanSumiyati) {
            $materi1 = Materi::firstOrCreate(
                [
                    'id_penugasan' => $penugasanSumiyati->id_penugasan,
                    'judul' => 'Bagian Tubuh Tumbuhan dan Fungsinya',
                ],
                [
                    'id_guru' => $penugasanSumiyati->id_guru,
                    'id_kelas' => $penugasanSumiyati->id_kelas,
                    'mata_pelajaran' => $penugasanSumiyati->mata_pelajaran,
                    'deskripsi' => 'Pada modul pembelajaran ini, kita mempelajari struktur dasar tumbuhan: akar, batang, daun, bunga, dan buah beserta fungsi biologisnya dalam proses fotosintesis dan kelangsungan hidup ekosistem.',
                    'tipe' => 'dokumen',
                    'tautan_eksternal' => 'https://www.youtube.com/watch?v=kYJzX8vj0gM',
                    'status' => 'publikasi',
                ]
            );

            $materi2 = Materi::firstOrCreate(
                [
                    'id_penugasan' => $penugasanSumiyati->id_penugasan,
                    'judul' => 'Wujud Zat dan Perubahannya (Padat, Cair, Gas)',
                ],
                [
                    'id_guru' => $penugasanSumiyati->id_guru,
                    'id_kelas' => $penugasanSumiyati->id_kelas,
                    'mata_pelajaran' => $penugasanSumiyati->mata_pelajaran,
                    'deskripsi' => 'Pelajari konsep kalor, perubahan wujud benda mencair, membeku, menguap, mengembun, dan menyublim disertai contoh eksperimen sederhana di lingkungan rumah.',
                    'tipe' => 'video',
                    'tautan_eksternal' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                    'status' => 'publikasi',
                ]
            );

            // 3. Buat contoh tugas untuk Kelas 4
            $tugas1 = Tugas::firstOrCreate(
                [
                    'id_penugasan' => $penugasanSumiyati->id_penugasan,
                    'judul' => 'Latihan Pengamatan: Identifikasi Jenis Akar dan Daun di Halaman Rumah',
                ],
                [
                    'id_guru' => $penugasanSumiyati->id_guru,
                    'id_kelas' => $penugasanSumiyati->id_kelas,
                    'mata_pelajaran' => $penugasanSumiyati->mata_pelajaran,
                    'deskripsi' => 'Amati minimal 3 jenis tanaman di sekitar rumah atau pekarangan Anda. Catat bentuk daun (menyirip, menjari, sejajar, melengkung) dan jenis akar (tunggang atau serabut). Tuliskan hasil pengamatan Anda pada buku catatan atau lembar kerja digital lalu kumpulkan di portal E-Course.',
                    'petunjuk' => '1. Tuliskan nama tanaman dan ciri fisiknya.\n2. Berikan kesimpulan singkat fungsi akar pada tanaman tersebut.\n3. Format pengumpulan bisa berupa teks ketikan atau foto/dokumen catatan.',
                    'tenggat_waktu' => Carbon::now()->addDays(7)->setTime(23, 59, 0),
                    'poin_maksimal' => 100,
                    'status' => 'aktif',
                ]
            );

            $tugas2 = Tugas::firstOrCreate(
                [
                    'id_penugasan' => $penugasanSumiyati->id_penugasan,
                    'judul' => 'Kuis Mandiri: Proses Fotosintesis Tumbuhan',
                ],
                [
                    'id_guru' => $penugasanSumiyati->id_guru,
                    'id_kelas' => $penugasanSumiyati->id_kelas,
                    'mata_pelajaran' => $penugasanSumiyati->mata_pelajaran,
                    'deskripsi' => 'Jelaskan peran sinar matahari, klorofil, air, dan karbon dioksida dalam pembentukan glukosa dan oksigen pada daun hijau.',
                    'petunjuk' => 'Jawab dengan bahasa Anda sendiri dalam 1-2 paragraf yang jelas dan runut.',
                    'tenggat_waktu' => Carbon::now()->addDays(14)->setTime(23, 59, 0),
                    'poin_maksimal' => 100,
                    'status' => 'aktif',
                ]
            );

            // 4. Hubungkan pengumpulan tugas demo untuk siswa Kelas 4
            $siswa4 = Siswa::whereHas('kelas', function ($q) {
                $q->where('tingkat', 4);
            })->first();

            if ($siswa4 && $tugas1) {
                PengumpulanTugas::firstOrCreate(
                    [
                        'id_tugas' => $tugas1->id_tugas,
                        'id_siswa' => $siswa4->id_siswa,
                    ],
                    [
                        'catatan_siswa' => 'Saya telah mengamati tanaman mangga (akar tunggang, daun menyirip), rumput teki (akar serabut, daun sejajar), dan tanaman pepaya (daun menjari). Seluruh catatan lengkap sudah saya lampirkan.',
                        'status' => 'dikumpulkan',
                        'nilai' => 92,
                        'catatan_guru' => 'Bagus sekali! Pengamatan sangat cermat dan identifikasi jenis daun sesuai dengan klasifikasi biologi kelas 4.',
                        'dinilai_pada' => Carbon::now()->subDay(),
                    ]
                );
            }
        }
    }
}
