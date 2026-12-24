<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\PengumpulanTugas;
use App\Models\PenugasanGuru;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ECourseIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Jalankan migrasi dan seeder sesuai urutan relasi di sqlite in-memory
        $this->artisan('migrate');
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\KelasSeeder::class);
        $this->seed(\Database\Seeders\DataPenggunaAwalSeeder::class);
        $this->seed(\Database\Seeders\ECourseSeeder::class);
    }

    /**
     * Tamu yang belum login dialihkan ke halaman login saat membuka E-Course.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $responseGuru = $this->get('/guru/ecourse');
        $responseGuru->assertRedirect('/login');

        $responseSiswa = $this->get('/siswa/ecourse');
        $responseSiswa->assertRedirect('/login');
    }

    /**
     * Dashboard Guru menampilkan menu dan navigasi E-Course.
     */
    public function test_guru_dashboard_contains_ecourse_menu_and_navigation(): void
    {
        $userGuru = User::where('role', 'guru')->first();
        $this->assertNotNull($userGuru, 'Akun guru harus tersedia');

        $response = $this->actingAs($userGuru)->get('/guru/dashboard');
        $response->assertStatus(200);
        $response->assertSee('E-Course');
        $response->assertSee(route('guru.ecourse.index'));
    }

    /**
     * Dashboard Siswa menampilkan menu dan navigasi E-Course.
     */
    public function test_siswa_dashboard_contains_ecourse_menu_and_navigation(): void
    {
        $userSiswa = User::where('role', 'siswa')->first();
        $this->assertNotNull($userSiswa, 'Akun siswa harus tersedia');

        $response = $this->actingAs($userSiswa)->get('/siswa/dashboard');
        $response->assertStatus(200);
        $response->assertSee('E-Course');
        $response->assertSee(route('siswa.ecourse.index'));
    }

    /**
     * Guru dapat mengakses beranda E-Course dan materi/tugas miliknya.
     */
    public function test_guru_can_access_ecourse_portal(): void
    {
        $userGuru = User::where('username', 'guru01')->first();
        $this->assertNotNull($userGuru);

        $response = $this->actingAs($userGuru)->get(route('guru.ecourse.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen Pembelajaran Daring');
        $response->assertSee('Penugasan Mengajar Anda');
    }

    /**
     * Siswa dapat mengakses beranda E-Course kelasnya.
     */
    public function test_siswa_can_access_ecourse_portal(): void
    {
        $userSiswa = User::where('username', 'siswa_kelas4')->first();
        $this->assertNotNull($userSiswa);

        $response = $this->actingAs($userSiswa)->get(route('siswa.ecourse.index'));
        $response->assertStatus(200);
        $response->assertSee('Portal Belajar Daring');
        $response->assertSee('Kelas 4');
    }

    /**
     * Otorisasi ketat antar role:
     * - Siswa dilarang masuk portal Guru (403).
     * - Guru dilarang masuk portal Siswa (403).
     * - Admin dan Kepala Sekolah dilarang masuk portal Guru/Siswa tanpa izin khusus (403).
     */
    public function test_role_authorization_boundaries(): void
    {
        $userGuru = User::where('role', 'guru')->first();
        $userSiswa = User::where('role', 'siswa')->first();
        $userAdmin = User::where('role', 'admin')->first();
        $userKepsek = User::where('role', 'kepala_sekolah')->first();

        // Siswa mencoba buka rute Guru -> 403
        $this->actingAs($userSiswa)->get('/guru/ecourse')->assertStatus(403);
        $this->actingAs($userSiswa)->get('/guru/ecourse/materi')->assertStatus(403);
        $this->actingAs($userSiswa)->get('/guru/ecourse/tugas')->assertStatus(403);

        // Guru mencoba buka rute Siswa -> 403
        $this->actingAs($userGuru)->get('/siswa/ecourse')->assertStatus(403);
        $this->actingAs($userGuru)->get('/siswa/ecourse/materi')->assertStatus(403);

        // Admin dan Kepsek mencoba buka portal Guru -> 403
        if ($userAdmin) {
            $this->actingAs($userAdmin)->get('/guru/ecourse')->assertStatus(403);
            $this->actingAs($userAdmin)->get('/siswa/ecourse')->assertStatus(403);
        }
        if ($userKepsek) {
            $this->actingAs($userKepsek)->get('/guru/ecourse')->assertStatus(403);
            $this->actingAs($userKepsek)->get('/siswa/ecourse')->assertStatus(403);
        }
    }

    /**
     * Guru hanya boleh mengelola kelas/mata pelajaran yang ditugaskan kepadanya.
     */
    public function test_guru_cannot_manage_unassigned_classes(): void
    {
        $userGuru = User::where('username', 'guru01')->first();
        $this->assertNotNull($userGuru);

        // Cari penugasan yang bukan milik guru01
        $penugasanLain = PenugasanGuru::where('id_guru', '!=', $userGuru->guru->id_guru)->first();

        if ($penugasanLain) {
            // Mencoba membuat materi untuk penugasan orang lain
            $response = $this->actingAs($userGuru)->post(route('guru.ecourse.materi.store'), [
                'id_penugasan' => $penugasanLain->id_penugasan,
                'judul'        => 'Materi Tidak Sah',
                'tipe'         => 'dokumen',
                'status'       => 'publikasi',
            ]);

            $response->assertStatus(403);
        }
    }

    /**
     * Siswa tidak boleh melihat materi atau tugas kelas lain.
     */
    public function test_siswa_cannot_access_other_class_materials_or_tasks(): void
    {
        $userSiswa4 = User::where('username', 'siswa_kelas4')->first();
        $this->assertNotNull($userSiswa4);

        // Ambil materi kelas lain (misal kelas 1 atau kelas selain kelas 4)
        $materiKelasLain = Materi::where('id_kelas', '!=', $userSiswa4->siswa->id_kelas)->first();

        if ($materiKelasLain) {
            $this->actingAs($userSiswa4)
                ->get(route('siswa.ecourse.materi.show', $materiKelasLain))
                ->assertStatus(403);
        }
    }

    /**
     * Siswa dapat mengumpulkan tugas kelasnya sendiri.
     */
    public function test_siswa_can_submit_assignment(): void
    {
        Storage::fake('local');

        $userSiswa4 = User::where('username', 'siswa_kelas4')->first();
        $this->assertNotNull($userSiswa4);

        $tugasKelas4 = Tugas::where('id_kelas', $userSiswa4->siswa->id_kelas)->first();
        $this->assertNotNull($tugasKelas4);

        $fakeFile = UploadedFile::fake()->create('jawaban_siswa.pdf', 500, 'application/pdf');

        $response = $this->actingAs($userSiswa4)->post(route('siswa.ecourse.tugas.submit', $tugasKelas4), [
            'catatan_siswa' => 'Berikut adalah tugas hasil pengamatan saya.',
            'berkas'        => $fakeFile,
        ]);

        $response->assertRedirect(route('siswa.ecourse.tugas.show', $tugasKelas4));

        $this->assertDatabaseHas('pengumpulan_tugas', [
            'id_tugas' => $tugasKelas4->id_tugas,
            'id_siswa' => $userSiswa4->siswa->id_siswa,
        ]);
    }

    /**
     * Guru dapat menilai tugas yang dikumpulkan siswa.
     */
    public function test_guru_can_grade_student_submission(): void
    {
        $userGuru = User::where('username', 'guru01')->first();
        $this->assertNotNull($userGuru);

        $pengumpulan = PengumpulanTugas::whereHas('tugas', function ($q) use ($userGuru) {
            $q->where('id_guru', $userGuru->guru->id_guru);
        })->first();

        $this->assertNotNull($pengumpulan, 'Harus ada data pengumpulan untuk dinilai');

        $response = $this->actingAs($userGuru)->post(route('guru.ecourse.pengumpulan.nilai', $pengumpulan), [
            'nilai'        => 95,
            'catatan_guru' => 'Luar biasa, pengamatan dan analisis sangat mendalam.',
        ]);

        $response->assertRedirect(route('guru.ecourse.tugas.show', $pengumpulan->id_tugas));

        $this->assertDatabaseHas('pengumpulan_tugas', [
            'id_pengumpulan' => $pengumpulan->id_pengumpulan,
            'nilai'          => 95,
            'status'         => 'dinilai',
        ]);
    }
}
