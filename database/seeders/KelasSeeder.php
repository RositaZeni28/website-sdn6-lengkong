<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\PenugasanGuru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $defaultTahun = '2026/2027';

        // 1. Data 6 tingkatan kelas SD Negeri 6 Lengkong
        $daftarKelas = [
            ['nama_kelas' => 'Kelas 1', 'tingkat' => 1, 'tahun_ajaran' => $defaultTahun],
            ['nama_kelas' => 'Kelas 2', 'tingkat' => 2, 'tahun_ajaran' => $defaultTahun],
            ['nama_kelas' => 'Kelas 3', 'tingkat' => 3, 'tahun_ajaran' => $defaultTahun],
            ['nama_kelas' => 'Kelas 4', 'tingkat' => 4, 'tahun_ajaran' => $defaultTahun],
            ['nama_kelas' => 'Kelas 5', 'tingkat' => 5, 'tahun_ajaran' => $defaultTahun],
            ['nama_kelas' => 'Kelas 6', 'tingkat' => 6, 'tahun_ajaran' => $defaultTahun],
        ];

        foreach ($daftarKelas as $k) {
            Kelas::updateOrCreate(
                ['nama_kelas' => $k['nama_kelas'], 'tahun_ajaran' => $k['tahun_ajaran']],
                $k
            );
        }

        // 2. Hubungkan akun siswa yang sudah ada (siswa01) ke Kelas 4
        $userSiswa = User::where('username', 'siswa01')->first();
        $kelas4 = Kelas::where('nama_kelas', 'Kelas 4')->first();

        if ($userSiswa && $kelas4) {
            Siswa::updateOrCreate(
                ['id_user' => $userSiswa->id_user],
                [
                    'id_kelas' => $kelas4->id_kelas,
                    'nisn' => '0123456789',
                    'nis' => '20260401',
                    'jenis_kelamin' => 'L',
                    'tanggal_lahir' => '2016-05-12',
                    'alamat' => 'Lengkong, Jawa Barat',
                    'nama_wali' => 'Budi Pratama',
                    'no_telepon_wali' => '081234567890',
                ]
            );
        }

        // 3. Hubungkan penugasan guru yang sudah ada (guru01 - Sumiyati) sebagai Guru Kelas 4
        $userGuru = User::where('username', 'guru01')->first();
        if ($userGuru && $userGuru->guru && $kelas4) {
            PenugasanGuru::updateOrCreate(
                [
                    'id_guru' => $userGuru->guru->id_guru,
                    'id_kelas' => $kelas4->id_kelas,
                ],
                [
                    'peran' => 'Guru Kelas',
                    'mata_pelajaran' => 'Tematik & IPAS',
                    'tahun_ajaran' => $defaultTahun,
                ]
            );
        }
    }
}
