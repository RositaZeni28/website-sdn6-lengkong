<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Membuat tepat 4 akun awal lokal (Admin, Guru, Kepala Sekolah, Siswa)
     * dan menghubungkan data guru untuk akun guru01 (Sumiyati, S.Pd.SD).
     */
    public function run(): void
    {
        $passwordHashed = Hash::make('Belajar123!');

        // 1. Data 4 akun pengguna awal
        $users = [
            [
                'username' => 'admin',
                'nama' => 'Rokhayanah, S.Pd.SD',
                'role' => 'admin',
                'password' => $passwordHashed,
            ],
            [
                'username' => 'guru01',
                'nama' => 'Sumiyati, S.Pd.SD',
                'role' => 'guru',
                'password' => $passwordHashed,
            ],
            [
                'username' => 'kepsek',
                'nama' => 'Amin Firdaus, S.Pd.SD',
                'role' => 'kepala_sekolah',
                'password' => $passwordHashed,
            ],
            [
                'username' => 'siswa01',
                'nama' => 'Andi Pratama (dummy)',
                'role' => 'siswa',
                'password' => $passwordHashed,
            ],
        ];

        // 2. Simpan 4 akun secara idempoten
        foreach ($users as $userData) {
            User::updateOrCreate(
                ['username' => $userData['username']],
                [
                    'nama' => $userData['nama'],
                    'role' => $userData['role'],
                    'password' => $userData['password'],
                ]
            );
        }

        // 3. Hubungkan data guru khusus untuk akun guru01 (Sumiyati, S.Pd.SD)
        $userGuru = User::where('username', 'guru01')->first();

        if ($userGuru) {
            Guru::updateOrCreate(
                ['id_user' => $userGuru->id_user],
                [
                    'nama_guru' => 'Sumiyati, S.Pd.SD',
                    'jabatan' => 'Guru Kelas',
                    'nip' => null,
                    'foto' => null,
                ]
            );
        }
    }
}
