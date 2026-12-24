<?php

use App\Http\Controllers\Admin\DokumentasiController as AdminDokumentasiController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\DokumentasiPublikController;
use App\Http\Controllers\Guru\ECourseController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — SD Negeri 6 Lengkong
|--------------------------------------------------------------------------
*/

// Halaman Utama (Company Profile)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Galeri & Dokumentasi Sekolah Publik (Akses Bebas Tanpa Login)
Route::get('/dokumentasi', [DokumentasiPublikController::class, 'index'])->name('dokumentasi.index');
Route::get('/dokumentasi/{slug}', [DokumentasiPublikController::class, 'show'])->name('dokumentasi.show');

// Autentikasi Pengguna (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Logout (Hanya pengguna terautentikasi)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard Terlindungi Berdasarkan Role
Route::middleware('auth')->group(function () {
    // Redirect ke dashboard masing-masing role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dashboard & Manajemen Admin (Hanya Admin)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // Manajemen Akun Pengguna
        Route::resource('users', UserController::class)->except(['show']);

        // Manajemen Dokumentasi & Galeri Sekolah
        Route::patch('dokumentasi/{dokumentasi}/toggle-status', [AdminDokumentasiController::class, 'toggleStatus'])->name('dokumentasi.toggle-status');
        Route::resource('dokumentasi', AdminDokumentasiController::class);
    });

    // Dashboard Guru & Modul E-Course Guru
    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'guru'])->name('dashboard');

        // Modul E-Course Guru
        Route::prefix('ecourse')->name('ecourse.')->group(function () {
            Route::get('/', [ECourseController::class, 'index'])->name('index');

            // Materi
            Route::get('/materi', [ECourseController::class, 'materi'])->name('materi.index');
            Route::get('/materi/tambah', [ECourseController::class, 'createMateri'])->name('materi.create');
            Route::post('/materi', [ECourseController::class, 'storeMateri'])->name('materi.store');
            Route::get('/materi/{materi}', [ECourseController::class, 'showMateri'])->name('materi.show');
            Route::get('/materi/{materi}/edit', [ECourseController::class, 'editMateri'])->name('materi.edit');
            Route::put('/materi/{materi}', [ECourseController::class, 'updateMateri'])->name('materi.update');
            Route::delete('/materi/{materi}', [ECourseController::class, 'destroyMateri'])->name('materi.destroy');
            Route::get('/materi/{materi}/unduh', [ECourseController::class, 'downloadMateri'])->name('materi.download');

            // Tugas
            Route::get('/tugas', [ECourseController::class, 'tugas'])->name('tugas.index');
            Route::get('/tugas/tambah', [ECourseController::class, 'createTugas'])->name('tugas.create');
            Route::post('/tugas', [ECourseController::class, 'storeTugas'])->name('tugas.store');
            Route::get('/tugas/{tugas}', [ECourseController::class, 'showTugas'])->name('tugas.show');
            Route::get('/tugas/{tugas}/edit', [ECourseController::class, 'editTugas'])->name('tugas.edit');
            Route::put('/tugas/{tugas}', [ECourseController::class, 'updateTugas'])->name('tugas.update');
            Route::delete('/tugas/{tugas}', [ECourseController::class, 'destroyTugas'])->name('tugas.destroy');
            Route::get('/tugas/{tugas}/unduh-lampiran', [ECourseController::class, 'downloadLampiranTugas'])->name('tugas.download');

            // Pengumpulan & Penilaian Tugas
            Route::get('/pengumpulan/{pengumpulan}', [ECourseController::class, 'showPengumpulan'])->name('pengumpulan.show');
            Route::post('/pengumpulan/{pengumpulan}/nilai', [ECourseController::class, 'nilaiPengumpulan'])->name('pengumpulan.nilai');
            Route::get('/pengumpulan/{pengumpulan}/unduh', [ECourseController::class, 'downloadSubmission'])->name('pengumpulan.download');
        });
    });

    // Dashboard Kepala Sekolah
    Route::middleware('role:kepala_sekolah')->prefix('kepala-sekolah')->name('kepala_sekolah.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'kepalaSekolah'])->name('dashboard');
    });

    // Dashboard Siswa & Modul E-Course Siswa
    Route::middleware('role:siswa')->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'siswa'])->name('dashboard');

        // Modul E-Course Siswa
        Route::prefix('ecourse')->name('ecourse.')->group(function () {
            Route::get('/', [App\Http\Controllers\Siswa\ECourseController::class, 'index'])->name('index');

            // Materi
            Route::get('/materi', [App\Http\Controllers\Siswa\ECourseController::class, 'materi'])->name('materi.index');
            Route::get('/materi/{materi}', [App\Http\Controllers\Siswa\ECourseController::class, 'showMateri'])->name('materi.show');
            Route::get('/materi/{materi}/unduh', [App\Http\Controllers\Siswa\ECourseController::class, 'downloadMateri'])->name('materi.download');

            // Tugas
            Route::get('/tugas', [App\Http\Controllers\Siswa\ECourseController::class, 'tugas'])->name('tugas.index');
            Route::get('/tugas/{tugas}', [App\Http\Controllers\Siswa\ECourseController::class, 'showTugas'])->name('tugas.show');
            Route::get('/tugas/{tugas}/unduh-lampiran', [App\Http\Controllers\Siswa\ECourseController::class, 'downloadLampiranTugas'])->name('tugas.download');
            Route::post('/tugas/{tugas}/kumpul', [App\Http\Controllers\Siswa\ECourseController::class, 'submitTugas'])->name('tugas.submit');
            Route::get('/pengumpulan/{pengumpulan}/unduh-berkas-saya', [App\Http\Controllers\Siswa\ECourseController::class, 'downloadMySubmission'])->name('pengumpulan.download');
        });
    });

    // Modul Arsip Dokumen (Role: admin, kepala_sekolah, guru)
    // Siswa ditolak oleh role middleware dan controller
    Route::middleware('role:admin,kepala_sekolah,guru')->prefix('arsip')->name('arsip.')->group(function () {
        Route::get('/', [DokumenController::class, 'index'])->name('index');
        Route::get('/tambah', [DokumenController::class, 'create'])->name('create');
        Route::post('/', [DokumenController::class, 'store'])->name('store');
        Route::get('/{dokumen}', [DokumenController::class, 'show'])->name('show');
        Route::get('/{dokumen}/edit', [DokumenController::class, 'edit'])->name('edit');
        Route::put('/{dokumen}', [DokumenController::class, 'update'])->name('update');
        Route::delete('/{dokumen}', [DokumenController::class, 'destroy'])->name('destroy');
        Route::get('/{dokumen}/unduh', [DokumenController::class, 'download'])->name('download');
        Route::get('/{dokumen}/pratinjau', [DokumenController::class, 'preview'])->name('preview');
    });
});
