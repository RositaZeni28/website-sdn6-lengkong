@extends('layouts.dashboard')

@section('title', 'Dashboard Administrator')
@section('isAdminDashboard', true)

@section('content')
    {{-- Banner --}}
    <div class="dash-banner">
        <div class="banner-content">
            <span class="banner-tag">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                    <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd" />
                </svg>
                Panel Kontrol Administrator
            </span>
            <h1 class="banner-title">Selamat Datang, {{ $user->nama }}</h1>
            <p class="banner-sub">Kelola pengguna sistem, data guru, data profil sekolah, dan konfigurasi portal informasi SD Negeri 6 Lengkong.</p>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="stats-grid admin-stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM14.25 8.625a3.375 3.375 0 116.75 0 3.375 3.375 0 01-6.75 0zM1.5 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM17.25 19.128l-.001.144a2.25 2.25 0 01-.233.96 10.088 10.088 0 005.06-1.66.75.75 0 00.424-.658 5.625 5.625 0 00-5.25-5.253.75.75 0 00-.75.75c0 .614-.14 1.204-.39 1.74a7.14 7.14 0 011.14 4.317z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Total Akun Pengguna</div>
                <div class="stat-value">{{ $totalUsers }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M11.7 2.805a.75.75 0 01.6 0A60.65 60.65 0 0122.83 8.72a.75.75 0 01-.231 1.337 49.948 49.948 0 00-9.902 3.912l-.003.002c-.114.06-.24.09-.367.09a.75.75 0 01-.367-.09 50.001 50.001 0 00-9.904-3.912.75.75 0 01-.232-1.337A60.653 60.653 0 0111.7 2.805z" />
                    <path d="M13.06 15.473a48.45 48.45 0 017.666-3.282c.134 1.414.22 2.843.255 4.284a.75.75 0 01-.46.711 47.87 47.87 0 00-8.105 4.342.75.75 0 01-.832 0 47.87 47.87 0 00-8.104-4.342.75.75 0 01-.461-.71c.035-1.442.121-2.87.255-4.286A48.4 48.4 0 0110.94 15.473a.75.75 0 00.62 0l.75-.375.75.375z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Guru Terdaftar</div>
                <div class="stat-value">{{ $totalGuru }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M7.5 5.25a3 3 0 013-3h3a3 3 0 013 3v.205c.933.085 1.857.197 2.774.334 1.454.218 2.476 1.483 2.476 2.917v3.033c0 1.211-.734 2.322-1.863 2.793-1.08.45-2.185.834-3.313 1.152.02.164.03.33.03.496v.928c0 1.205-.724 2.311-1.838 2.788-1.558.667-3.208 1.157-4.916 1.454a.75.75 0 01-.26 0 42.66 42.66 0 01-4.916-1.454C3.474 18.2 2.75 17.094 2.75 15.89v-.928c0-.166.01-.332.03-.496-1.128-.318-2.233-.702-3.313-1.152C-1.663 12.843-2.397 11.732-2.397 10.521V7.489c0-1.434 1.022-2.7 2.476-2.917.917-.137 1.841-.249 2.774-.334V5.25z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Kepala Sekolah</div>
                <div class="stat-value">{{ $usersByRole['kepala_sekolah'] ?? 0 }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon amber">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                    <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Siswa Terdaftar</div>
                <div class="stat-value">{{ $usersByRole['siswa'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    {{-- Dokumentasi & Galeri Shortcut Panel (Admin: Full Access) --}}
    <div class="dash-card" style="background: linear-gradient(to right, #ffffff, #f0fdf4); border-left: 5px solid var(--accent); margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <span class="role-pill admin">Akses Penuh: Administrator</span>
                    <span style="font-size: 0.8rem; font-weight: 700; color: #16a34a; background: #dcfce7; padding: 0.2rem 0.6rem; border-radius: 12px;">
                        {{ $totalDokumentasiPublished }} Dipublikasikan / {{ $totalDokumentasi }} Total
                    </span>
                </div>
                <h2 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 800; color: var(--dark); margin-bottom: 0.25rem;">
                    📸 Modul Dokumentasi &amp; Galeri Sekolah
                </h2>
                <p style="font-size: 0.875rem; color: var(--medium); max-width: 650px;">
                    Kelola dokumentasi foto kegiatan, prestasi siswa, dan pembiasaan sekolah untuk ditampilkan pada Company Profile publik. Hanya Admin yang memiliki wewenang untuk <strong>menambah, melihat, mengedit, mempublikasikan, dan menghapus</strong> dokumentasi.
                </p>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ route('admin.dokumentasi.index') }}" class="btn-submit" style="width: auto; padding: 0.65rem 1.25rem; text-decoration: none; background: var(--accent);">
                    Kelola Dokumentasi
                </a>
                <a href="{{ route('admin.dokumentasi.create') }}" class="btn-view-site" style="padding: 0.65rem 1.1rem; background:#fff; font-weight:700;">
                    + Tambah Dokumentasi
                </a>
            </div>
        </div>
    </div>

    {{-- Arsip Dokumen Shortcut Panel (Admin: Full Access) --}}
    <div class="dash-card" style="background: linear-gradient(to right, #ffffff, var(--primary-pale)); border-left: 5px solid var(--primary); margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="role-pill admin" style="margin-bottom: 0.5rem;">Akses Penuh: Kelola Dokumen</span>
                <h2 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 800; color: var(--dark); margin-bottom: 0.25rem;">
                    📁 Modul Arsip Dokumen Sekolah
                </h2>
                <p style="font-size: 0.875rem; color: var(--medium); max-width: 650px;">
                    Kelola seluruh arsip resmi SD Negeri 6 Lengkong. Anda memiliki wewenang untuk <strong>melihat, mengunduh, mengunggah dokumen baru, mengedit, dan menghapus</strong> berkas.
                </p>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ route('arsip.index') }}" class="btn-submit" style="width: auto; padding: 0.65rem 1.25rem; text-decoration: none;">
                    Buka Arsip Dokumen
                </a>
                <a href="{{ route('arsip.create') }}" class="btn-view-site" style="padding: 0.65rem 1.1rem; background:#fff; font-weight:700;">
                    + Unggah Dokumen
                </a>
            </div>
        </div>
    </div>

    {{-- Users Table Card --}}
    <div class="dash-card">
        <div class="card-header-dash" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
            <h2 class="card-title-dash" style="margin:0;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--primary);">
                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" />
                </svg>
                Daftar Pengguna Sistem (Database sdn6_lengkong)
            </h2>
            <div style="display:flex; gap:0.5rem;">
                <a href="{{ route('admin.users.index') }}" class="btn-dash btn-dash-outline" style="padding:0.4rem 0.85rem; font-size:0.85rem;">
                    Kelola Akun &rarr;
                </a>
                <a href="{{ route('admin.users.create') }}" class="btn-dash btn-dash-primary" style="padding:0.4rem 0.85rem; font-size:0.85rem;">
                    + Tambah Akun
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>ID User</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role Akses</th>
                        <th>Status Autentikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentUsers as $u)
                        <tr>
                            <td><strong>#{{ $u->id_user }}</strong></td>
                            <td>{{ $u->nama }}</td>
                            <td><code>{{ $u->username }}</code></td>
                            <td>
                                <span class="role-pill {{ $u->role }}">
                                    {{ str_replace('_', ' ', $u->role) }}
                                </span>
                            </td>
                            <td>
                                <span style="display:inline-flex; align-items:center; gap:0.35rem; color:#16a34a; font-weight:600; font-size:0.8rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                    </svg>
                                    Tervalidasi (Bcrypt)
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--medium); padding: 1.5rem;">
                                Belum ada data pengguna sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
