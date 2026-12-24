<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTampilanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $guru;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Administrator Utama',
            'username' => 'admin_sdn6',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->guru = User::create([
            'nama' => 'Budi Santoso',
            'username' => 'budi_guru',
            'password' => Hash::make('password123'),
            'role' => 'guru',
        ]);
    }

    /**
     * Uji tampilan Dashboard Administrator:
     * - Menu atas (Dashboard, Arsip Dokumen, Manajemen Akun, Website Utama, Logout) dihapus dari nav-actions.
     * - Logo sekolah, identitas pengguna, nama, dan role tetap ada di header.
     * - Sidebar kiri tetap memiliki navigasi lengkap + fungsi Logout.
     */
    public function test_admin_dashboard_navigation_display(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);

        $content = $response->getContent();

        // 1. Verifikasi header top navbar memuat logo dan identitas pengguna
        $this->assertStringContainsString('images/logo.png', $content);
        $this->assertStringContainsString('SD Negeri 6 Lengkong', $content);
        $this->assertStringContainsString('Administrator Utama', $content);
        $this->assertStringContainsString('admin', $content);

        // 2. Verifikasi nav-actions tidak memuat menu yang diduplikasi
        // Ekstrak blok <div class="nav-actions"> ... </div>
        preg_match('/<div class="nav-actions">(.*?)<\/div>\s*<\/div>\s*<\/nav>/s', $content, $matches);
        $this->assertNotEmpty($matches, 'Blok nav-actions harus ditemukan di dalam header');
        $navActionsHtml = $matches[1];

        // Pastikan menu navigasi atas tidak ada di dalam navActionsHtml
        $this->assertStringNotContainsString('route(\'dashboard\')', $navActionsHtml);
        $this->assertStringNotContainsString('>Dashboard<', $navActionsHtml);
        $this->assertStringNotContainsString('>Arsip Dokumen<', $navActionsHtml);
        $this->assertStringNotContainsString('>Manajemen Akun<', $navActionsHtml);
        $this->assertStringNotContainsString('>Website Utama<', $navActionsHtml);
        $this->assertStringNotContainsString('action="' . route('logout') . '"', $navActionsHtml);

        // Namun user badge tetap ada di dalam nav-actions
        $this->assertStringContainsString('user-badge', $navActionsHtml);
        $this->assertStringContainsString('Administrator Utama', $navActionsHtml);

        // 3. Verifikasi sidebar kiri tetap menjadi navigasi utama dan memuat seluruh menu + logout
        preg_match('/<aside class="dash-sidebar".*?>(.*?)<\/aside>/s', $content, $sidebarMatches);
        $this->assertNotEmpty($sidebarMatches, 'Sidebar harus ditemukan');
        $sidebarHtml = $sidebarMatches[1];

        $this->assertStringContainsString('<span>Dashboard</span>', $sidebarHtml);
        $this->assertStringContainsString('<span>Arsip Dokumen</span>', $sidebarHtml);
        $this->assertStringContainsString('<span>Dokumentasi Sekolah</span>', $sidebarHtml);
        $this->assertStringContainsString('<span>Manajemen Akun</span>', $sidebarHtml);
        $this->assertStringContainsString('<span>Website Utama</span>', $sidebarHtml);
        $this->assertStringContainsString('<span>Logout</span>', $sidebarHtml);
        $this->assertStringContainsString('action="' . route('logout') . '"', $sidebarHtml);

        // 4. Verifikasi isi dashboard tetap lengkap
        $response->assertSee('Panel Kontrol Administrator');
        $response->assertSee('Total Akun Pengguna');
        $response->assertSee('Guru Terdaftar');
        $response->assertSee('Kepala Sekolah');
        $response->assertSee('Siswa Terdaftar');
        $response->assertSee('Modul Dokumentasi &amp; Galeri Sekolah', false);
        $response->assertSee('Modul Arsip Dokumen Sekolah', false);
        $response->assertSee('Daftar Pengguna Sistem', false);
    }

    /**
     * Uji bahwa tampilan halaman dashboard role lain (misal Guru) tidak terganggu.
     */
    public function test_non_admin_dashboard_keeps_default_navigation(): void
    {
        $response = $this->actingAs($this->guru)->get(route('guru.dashboard'));

        $response->assertStatus(200);

        $content = $response->getContent();

        // Pada role non-admin, header tetap memuat navigasi default
        preg_match('/<div class="nav-actions">(.*?)<\/div>\s*<\/div>\s*<\/nav>/s', $content, $matches);
        $this->assertNotEmpty($matches, 'Blok nav-actions guru harus ditemukan');
        $navActionsHtml = $matches[1];

        $this->assertStringContainsString('Dashboard', $navActionsHtml);
        $this->assertStringContainsString('action="' . route('logout') . '"', $navActionsHtml);
    }
}
