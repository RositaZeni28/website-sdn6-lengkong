<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DataPenggunaAwalSeeder extends Seeder
{
    /**
     * Menjalankan seeder untuk melengkapi data guru asli dan 6 akun siswa dummy.
     */
    public function run(): void
    {
        DB::beginTransaction();

        try {
            $defaultGuruPassword = Hash::make('GuruSDN6#2026');
            $defaultSiswaPassword = Hash::make('Belajar123!');

            // =========================================================================
            // 1. DATA GURU ASLI & KEPALA SEKOLAH (DARI DOKUMEN REFERENSI)
            // =========================================================================

            // A. Amin Firdaus, S.Pd.SD — Kepala Sekolah (Akun sudah ada: kepsek)
            $userKepsek = User::where('username', 'kepsek')->first();
            if ($userKepsek) {
                $userKepsek->update([
                    'nama' => 'Amin Firdaus, S.Pd.SD',
                    'role' => 'kepala_sekolah',
                ]);
            }

            // B. Rokhayanah, S.Pd.SD — Guru Kelas & Administrator (Akun sudah ada: admin)
            $userAdmin = User::where('username', 'admin')->first();
            if ($userAdmin) {
                $userAdmin->update([
                    'nama' => 'Rokhayanah, S.Pd.SD',
                ]);

                // Hubungkan profil guru untuk Rokhayanah
                Guru::updateOrCreate(
                    ['id_user' => $userAdmin->id_user],
                    [
                        'nama_guru' => 'Rokhayanah, S.Pd.SD',
                        'nip' => '197304042021212005',
                        'jabatan' => 'Guru Kelas',
                        'foto' => null,
                    ]
                );
            }

            // C. Sumiyati, S.Pd.SD — Guru Kelas (Akun sudah ada: guru01)
            $userSumiyati = User::where('username', 'guru01')->first();
            if ($userSumiyati) {
                $userSumiyati->update([
                    'nama' => 'Sumiyati, S.Pd.SD',
                ]);

                Guru::updateOrCreate(
                    ['id_user' => $userSumiyati->id_user],
                    [
                        'nama_guru' => 'Sumiyati, S.Pd.SD',
                        'nip' => '198112012023212010',
                        'jabatan' => 'Guru Kelas',
                    ]
                );
            }

            // D. Guru Baru yang belum memiliki akun
            $guruBaruList = [
                [
                    'nama' => 'Arif Budiman, S.Pd.',
                    'username' => 'guru_arif',
                    'role' => 'guru',
                    'password' => $defaultGuruPassword,
                    'nip' => '198504072021211001',
                    'jabatan' => 'Guru PJOK',
                ],
                [
                    'nama' => 'Sugiarti, S.Pd.SD',
                    'username' => 'guru_sugiarti',
                    'role' => 'guru',
                    'password' => $defaultGuruPassword,
                    'nip' => '198311232023212015',
                    'jabatan' => 'Guru Kelas',
                ],
                [
                    'nama' => 'Dwi Fajriyati, S.Pd.',
                    'username' => 'guru_dwifajriyati',
                    'role' => 'guru',
                    'password' => $defaultGuruPassword,
                    'nip' => '198803032023212023',
                    'jabatan' => 'Guru Kelas',
                ],
                [
                    'nama' => 'Ravel Prapanca, S.Pd.',
                    'username' => 'guru_ravel',
                    'role' => 'guru',
                    'password' => $defaultGuruPassword,
                    'nip' => '199611202023211003',
                    'jabatan' => 'Guru Kelas',
                ],
                [
                    'nama' => 'Maulida Rizqi Solikhah, S.Pd.',
                    'username' => 'guru_maulida',
                    'role' => 'guru',
                    'password' => $defaultGuruPassword,
                    'nip' => null,
                    'jabatan' => 'Guru PAI',
                ],
                [
                    'nama' => 'Risma Maulintika, ST.',
                    'username' => 'guru_risma',
                    'role' => 'guru',
                    'password' => $defaultGuruPassword,
                    'nip' => null,
                    'jabatan' => 'Guru Kelas',
                ],
                [
                    'nama' => 'Sustia Rahayu AP.',
                    'username' => 'guru_sustia',
                    'role' => 'guru',
                    'password' => $defaultGuruPassword,
                    'nip' => null,
                    'jabatan' => 'Guru Muatan Lokal',
                ],
            ];

            foreach ($guruBaruList as $gData) {
                // Cari atau buat User
                $u = User::firstOrCreate(
                    ['username' => $gData['username']],
                    [
                        'nama' => $gData['nama'],
                        'role' => $gData['role'],
                        'password' => $gData['password'],
                    ]
                );

                // Hubungkan profil Guru
                Guru::updateOrCreate(
                    ['id_user' => $u->id_user],
                    [
                        'nama_guru' => $gData['nama'],
                        'nip' => $gData['nip'],
                        'jabatan' => $gData['jabatan'],
                        'foto' => null,
                    ]
                );
            }

            // =========================================================================
            // 2. ENAM AKUN SISWA DUMMY (KELAS I SAMPAI VI)
            // =========================================================================

            $kelasList = Kelas::orderBy('tingkat')->get()->keyBy('tingkat');

            // A. Siswa Kelas 4: Akun dummy siswa_kelas4 (sebelumnya siswa01)
            $userSiswa4 = User::whereIn('username', ['siswa_kelas4', 'siswa01'])->first();
            $kelas4 = $kelasList->get(4);
            if ($userSiswa4 && $kelas4) {
                $userSiswa4->update([
                    'nama' => 'Siswa Demo Kelas 4',
                    'username' => 'siswa_kelas4',
                    'password' => $defaultSiswaPassword,
                ]);

                Siswa::updateOrCreate(
                    ['id_user' => $userSiswa4->id_user],
                    [
                        'id_kelas' => $kelas4->id_kelas,
                        'nisn' => '0123456789',
                        'nis' => '20260401',
                        'alamat' => 'Lengkong, Kec. Rakit, Banjarnegara',
                        'nama_wali' => 'Wali Siswa Kelas 4',
                        'no_telepon_wali' => '081234567894',
                    ]
                );
            }

            // B. Siswa Dummy Kelas 1, 2, 3, 5, 6
            $siswaDummyList = [
                [
                    'tingkat' => 1,
                    'nama' => 'Siswa Demo Kelas 1',
                    'username' => 'siswa_kelas1',
                    'nisn' => '0123456781',
                    'nis' => '20260101',
                    'wali' => 'Wali Siswa Kelas 1',
                    'telp' => '081234567891',
                ],
                [
                    'tingkat' => 2,
                    'nama' => 'Siswa Demo Kelas 2',
                    'username' => 'siswa_kelas2',
                    'nisn' => '0123456782',
                    'nis' => '20260201',
                    'wali' => 'Wali Siswa Kelas 2',
                    'telp' => '081234567892',
                ],
                [
                    'tingkat' => 3,
                    'nama' => 'Siswa Demo Kelas 3',
                    'username' => 'siswa_kelas3',
                    'nisn' => '0123456783',
                    'nis' => '20260301',
                    'wali' => 'Wali Siswa Kelas 3',
                    'telp' => '081234567893',
                ],
                [
                    'tingkat' => 5,
                    'nama' => 'Siswa Demo Kelas 5',
                    'username' => 'siswa_kelas5',
                    'nisn' => '0123456785',
                    'nis' => '20260501',
                    'wali' => 'Wali Siswa Kelas 5',
                    'telp' => '081234567895',
                ],
                [
                    'tingkat' => 6,
                    'nama' => 'Siswa Demo Kelas 6',
                    'username' => 'siswa_kelas6',
                    'nisn' => '0123456786',
                    'nis' => '20260601',
                    'wali' => 'Wali Siswa Kelas 6',
                    'telp' => '081234567896',
                ],
            ];

            foreach ($siswaDummyList as $sData) {
                $targetKelas = $kelasList->get($sData['tingkat']);

                $sUser = User::firstOrCreate(
                    ['username' => $sData['username']],
                    [
                        'nama' => $sData['nama'],
                        'role' => 'siswa',
                        'password' => $defaultSiswaPassword,
                    ]
                );

                Siswa::updateOrCreate(
                    ['id_user' => $sUser->id_user],
                    [
                        'id_kelas' => $targetKelas ? $targetKelas->id_kelas : null,
                        'nisn' => $sData['nisn'],
                        'nis' => $sData['nis'],
                        'alamat' => 'Lengkong, Kec. Rakit, Banjarnegara',
                        'nama_wali' => $sData['wali'],
                        'no_telepon_wali' => $sData['telp'],
                    ]
                );
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
