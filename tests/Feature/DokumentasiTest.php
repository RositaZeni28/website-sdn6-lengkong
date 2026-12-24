<?php

namespace Tests\Feature;

use App\Models\Dokumentasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DokumentasiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $guru;

    private User $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan akun pengujian
        $this->admin = User::create([
            'nama' => 'Admin Penguji',
            'username' => 'admin_test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->guru = User::create([
            'nama' => 'Guru Penguji',
            'username' => 'guru_test',
            'password' => Hash::make('password123'),
            'role' => 'guru',
        ]);

        $this->siswa = User::create([
            'nama' => 'Siswa Penguji',
            'username' => 'siswa_test',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        Storage::fake('public');
    }

    /**
     * Pengunjung umum dapat melihat halaman beranda tanpa error saat belum ada dokumentasi.
     */
    public function test_homepage_renders_empty_state_cleanly(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Dokumentasi Kegiatan Sedang Disiapkan');
        $response->assertDontSee('Tombol Hapus');
    }

    /**
     * Dokumentasi berstatus 'published' tampil di beranda dan galeri publik.
     */
    public function test_published_documentation_appears_on_homepage_and_gallery(): void
    {
        $file = UploadedFile::fake()->image('upacara.jpg');
        $stored = $file->store('dokumentasi', 'public');

        $doc = Dokumentasi::create([
            'id_user' => $this->admin->id_user,
            'judul' => 'Upacara Bendera Senin Pagi',
            'slug' => 'upacara-bendera-senin-pagi',
            'kategori' => 'Kegiatan',
            'tanggal_kegiatan' => '2026-10-24',
            'gambar' => $stored,
            'ringkasan' => 'Upacara khidmat seluruh dewan guru dan siswa.',
            'deskripsi' => 'Upacara bendera rutin dilaksanakan setiap hari Senin untuk melatih kedisiplinan.',
            'status' => 'published',
        ]);

        // Beranda
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Upacara Bendera Senin Pagi');

        // Galeri Publik
        $galleryResponse = $this->get('/dokumentasi');
        $galleryResponse->assertStatus(200);
        $galleryResponse->assertSee('Upacara Bendera Senin Pagi');
    }

    /**
     * Dokumentasi berstatus 'draft' TIDAK BOLEH tampil di halaman beranda maupun galeri publik.
     */
    public function test_draft_documentation_does_not_appear_on_public_pages(): void
    {
        $file = UploadedFile::fake()->image('draft.jpg');
        $stored = $file->store('dokumentasi', 'public');

        Dokumentasi::create([
            'id_user' => $this->admin->id_user,
            'judul' => 'Rencana Lomba Internal yang Masih Rahasia',
            'slug' => 'rencana-lomba-internal-rahasia',
            'kategori' => 'Kegiatan',
            'tanggal_kegiatan' => '2026-10-24',
            'gambar' => $stored,
            'ringkasan' => 'Masih berupa draf.',
            'deskripsi' => 'Kegiatan ini masih dalam tahap perencanaan tim internal.',
            'status' => 'draft',
        ]);

        $homeResponse = $this->get('/');
        $homeResponse->assertDontSee('Rencana Lomba Internal yang Masih Rahasia');

        $galleryResponse = $this->get('/dokumentasi');
        $galleryResponse->assertDontSee('Rencana Lomba Internal yang Masih Rahasia');
    }

    /**
     * Detail dokumentasi 'published' dapat diakses publik, dan tayangan bertambah.
     */
    public function test_public_can_view_published_detail_page(): void
    {
        $file = UploadedFile::fake()->image('pramuka.jpg');
        $stored = $file->store('dokumentasi', 'public');

        $doc = Dokumentasi::create([
            'id_user' => $this->admin->id_user,
            'judul' => 'Kegiatan Persami Pramuka SDN 6 Lengkong',
            'slug' => 'kegiatan-persami-pramuka-sdn-6-lengkong',
            'kategori' => 'Ekstrakurikuler',
            'tanggal_kegiatan' => '2026-10-20',
            'gambar' => $stored,
            'caption_gambar' => 'Foto regu rajawali mendirikan tenda',
            'ringkasan' => 'Pelaksanaan perkemahan sabtu minggu di halaman sekolah.',
            'deskripsi' => 'Seluruh anggota pramuka siaga dan penggalang antusias mengikuti aneka lomba.',
            'status' => 'published',
            'views_count' => 0,
        ]);

        $response = $this->get('/dokumentasi/'.$doc->slug);
        $response->assertStatus(200);
        $response->assertSee('Kegiatan Persami Pramuka SDN 6 Lengkong');
        $response->assertSee('Foto regu rajawali mendirikan tenda');

        $this->assertEquals(1, $doc->fresh()->views_count);
    }

    /**
     * Detail dokumentasi 'draft' DITOLAK (404) bagi publik meskipun URL-nya diketahui.
     */
    public function test_public_cannot_view_draft_detail_page_even_if_url_is_known(): void
    {
        $file = UploadedFile::fake()->image('draft_detail.jpg');
        $stored = $file->store('dokumentasi', 'public');

        $doc = Dokumentasi::create([
            'id_user' => $this->admin->id_user,
            'judul' => 'Dokumen Draf Uji Coba',
            'slug' => 'dokumen-draf-uji-coba',
            'kategori' => 'Umum',
            'tanggal_kegiatan' => '2026-10-24',
            'gambar' => $stored,
            'deskripsi' => 'Isi draf.',
            'status' => 'draft',
        ]);

        $response = $this->get('/dokumentasi/'.$doc->slug);
        $response->assertStatus(404);
    }

    /**
     * Pengunjung umum dan pengguna non-admin tidak melihat tombol kelola Admin pada halaman publik.
     */
    public function test_public_pages_do_not_expose_admin_management_buttons(): void
    {
        $file = UploadedFile::fake()->image('test_admin_btn.jpg');
        $stored = $file->store('dokumentasi', 'public');

        $doc = Dokumentasi::create([
            'id_user' => $this->admin->id_user,
            'judul' => 'Juara 1 Lomba Cerdas Cermat',
            'slug' => 'juara-1-lomba-cerdas-cermat',
            'kategori' => 'Prestasi',
            'tanggal_kegiatan' => '2026-10-18',
            'gambar' => $stored,
            'deskripsi' => 'Meraih juara 1 tingkat kecamatan.',
            'status' => 'published',
        ]);

        $response = $this->get('/dokumentasi/'.$doc->slug);
        $response->assertStatus(200);
        $response->assertDontSee('Edit Dokumentasi');
        $response->assertDontSee('Hapus Dokumentasi');
        $response->assertDontSee('Jadikan Draft');
    }

    /**
     * Pengunjung umum yang belum login dialihkan ke /login saat membuka /admin/dokumentasi.
     */
    public function test_unauthenticated_user_cannot_access_admin_dokumentasi(): void
    {
        $response = $this->get('/admin/dokumentasi');
        $response->assertRedirect('/login');
    }

    /**
     * Pengguna dengan role Guru atau Siswa DITOLAK (403 Forbidden) mengakses /admin/dokumentasi.
     */
    public function test_guru_and_siswa_cannot_access_admin_dokumentasi(): void
    {
        $responseGuru = $this->actingAs($this->guru)->get('/admin/dokumentasi');
        $responseGuru->assertStatus(403);

        $responseSiswa = $this->actingAs($this->siswa)->get('/admin/dokumentasi');
        $responseSiswa->assertStatus(403);
    }

    /**
     * Admin dapat melihat daftar, menambah, dan mengunggah gambar dokumentasi baru.
     */
    public function test_admin_can_store_new_documentation_with_image_upload(): void
    {
        $fakeImage = UploadedFile::fake()->image('kegiatan_baru.png', 800, 600);

        $response = $this->actingAs($this->admin)->post('/admin/dokumentasi', [
            'judul' => 'Peringatan Hari Guru Nasional',
            'kategori' => 'Kegiatan',
            'tanggal_kegiatan' => '2026-11-25',
            'gambar' => $fakeImage,
            'caption_gambar' => 'Pemberian bunga tanda cinta untuk bapak ibu guru',
            'ringkasan' => 'Momen mengharukan peringatan hari guru.',
            'deskripsi' => 'Seluruh siswa mempersembahkan puisi dan lagu terima kasih guruku.',
            'status' => 'published',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('dokumentasi', [
            'judul' => 'Peringatan Hari Guru Nasional',
            'slug' => 'peringatan-hari-guru-nasional',
            'status' => 'published',
        ]);

        $doc = Dokumentasi::where('slug', 'peringatan-hari-guru-nasional')->first();
        $this->assertNotNull($doc);
        Storage::disk('public')->assertExists($doc->gambar);
    }

    /**
     * Admin dapat mengubah status dokumentasi (toggle published <-> draft).
     */
    public function test_admin_can_toggle_documentation_status(): void
    {
        $file = UploadedFile::fake()->image('toggle.jpg');
        $stored = $file->store('dokumentasi', 'public');

        $doc = Dokumentasi::create([
            'id_user' => $this->admin->id_user,
            'judul' => 'Kegiatan Literasi Pagi',
            'slug' => 'kegiatan-literasi-pagi',
            'kategori' => 'Akademik',
            'tanggal_kegiatan' => '2026-10-24',
            'gambar' => $stored,
            'deskripsi' => 'Membaca 15 menit sebelum pelajaran dimulai.',
            'status' => 'published',
        ]);

        // Toggle dari published ke draft
        $response = $this->actingAs($this->admin)->patch('/admin/dokumentasi/'.$doc->id_dokumentasi.'/toggle-status');
        $response->assertRedirect();
        $this->assertEquals('draft', $doc->fresh()->status);

        // Toggle kembali ke published
        $response2 = $this->actingAs($this->admin)->patch('/admin/dokumentasi/'.$doc->id_dokumentasi.'/toggle-status');
        $response2->assertRedirect();
        $this->assertEquals('published', $doc->fresh()->status);
    }

    /**
     * PENGELOLAAN BERKAS AMAN: Jika file masih digunakan dokumentasi lain,
     * file fisik TIDAK DIHAPUS saat salah satu dokumentasi dihapus.
     */
    public function test_safe_delete_does_not_delete_file_used_by_another_documentation(): void
    {
        $file = UploadedFile::fake()->image('shared_photo.jpg');
        $sharedPath = $file->store('dokumentasi', 'public');

        // Buat Dokumentasi A yang menggunakan sharedPath
        $docA = Dokumentasi::create([
            'id_user' => $this->admin->id_user,
            'judul' => 'Dokumentasi A',
            'slug' => 'dokumentasi-a',
            'kategori' => 'Kegiatan',
            'tanggal_kegiatan' => '2026-10-24',
            'gambar' => $sharedPath,
            'deskripsi' => 'Deskripsi A',
            'status' => 'published',
        ]);

        // Buat Dokumentasi B yang juga merujuk ke sharedPath yang sama
        $docB = Dokumentasi::create([
            'id_user' => $this->admin->id_user,
            'judul' => 'Dokumentasi B',
            'slug' => 'dokumentasi-b',
            'kategori' => 'Kegiatan',
            'tanggal_kegiatan' => '2026-10-24',
            'gambar' => $sharedPath,
            'deskripsi' => 'Deskripsi B',
            'status' => 'published',
        ]);

        Storage::disk('public')->assertExists($sharedPath);

        // Hapus Dokumentasi A
        $response = $this->actingAs($this->admin)->delete('/admin/dokumentasi/'.$docA->id_dokumentasi);
        $response->assertRedirect('/admin/dokumentasi');

        // Record A terhapus dari database
        $this->assertDatabaseMissing('dokumentasi', ['id_dokumentasi' => $docA->id_dokumentasi]);

        // KARENA Dokumentasi B masih ada dan menggunakan $sharedPath, file fisik TETAP ADA!
        Storage::disk('public')->assertExists($sharedPath);

        // Sekarang hapus Dokumentasi B
        $this->actingAs($this->admin)->delete('/admin/dokumentasi/'.$docB->id_dokumentasi);

        // Karena sudah tidak ada dokumentasi lain yang merujuk berkas ini, sekarang file dihapus
        Storage::disk('public')->assertMissing($sharedPath);
    }

    /**
     * Dashboard Admin dapat diakses dan menampilkan statistik dokumentasi sekolah.
     */
    public function test_admin_dashboard_renders_successfully_with_recent_users_and_stats(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Panel Kontrol Administrator');
        $response->assertSee('Modul Dokumentasi');
        $response->assertSee($this->admin->nama);
    }
}
