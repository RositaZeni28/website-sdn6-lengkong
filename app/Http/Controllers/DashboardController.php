<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Redirect dashboard utama ke dashboard sesuai role masing-masing.
     */
    public function index()
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'guru' => redirect()->route('guru.dashboard'),
            'kepala_sekolah' => redirect()->route('kepala_sekolah.dashboard'),
            'siswa' => redirect()->route('siswa.dashboard'),
            default => redirect()->route('home'),
        };
    }

    /**
     * Dashboard untuk role Admin.
     */
    public function admin()
    {
        $user = Auth::user();
        $totalUsers = User::count();
        $totalGuru = Guru::count();
        $usersByRole = [
            'admin' => User::where('role', 'admin')->count(),
            'guru' => User::where('role', 'guru')->count(),
            'kepala_sekolah' => User::where('role', 'kepala_sekolah')->count(),
            'siswa' => User::where('role', 'siswa')->count(),
        ];
        $recentUsers = User::latest('created_at')->take(5)->get();
        $totalDokumentasi = Dokumentasi::count();
        $totalDokumentasiPublished = Dokumentasi::where('status', 'published')->count();

        return view('dashboard.admin', compact(
            'user',
            'totalUsers',
            'totalGuru',
            'usersByRole',
            'recentUsers',
            'totalDokumentasi',
            'totalDokumentasiPublished'
        ));
    }

    /**
     * Dashboard untuk role Guru.
     */
    public function guru()
    {
        $user = Auth::user();
        $guruData = $user->guru;

        return view('dashboard.guru', compact('user', 'guruData'));
    }

    /**
     * Dashboard untuk role Kepala Sekolah.
     */
    public function kepalaSekolah()
    {
        $user = Auth::user();
        $totalGuru = Guru::count();
        $totalUsers = User::count();

        return view('dashboard.kepala_sekolah', compact('user', 'totalGuru', 'totalUsers'));
    }

    /**
     * Dashboard untuk role Siswa.
     */
    public function siswa()
    {
        $user = Auth::user();

        return view('dashboard.siswa', compact('user'));
    }
}
