@extends('layouts.dashboard')

@section('title', 'Dashboard Kepala Sekolah')

@section('content')
    {{-- Banner --}}
    <div class="dash-banner">
        <div class="banner-content">
            <span class="banner-tag">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                    <path fill-rule="evenodd" d="M10 2a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0v-1.5A.75.75 0 0110 2zm0 13a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0v-1.5A.75.75 0 0110 15zm0-8a3 3 0 100 6 3 3 0 000-6zm5.657-1.657a.75.75 0 010 1.06l-1.06 1.061a.75.75 0 11-1.061-1.06l1.06-1.061a.75.75 0 011.061 0zm-9.193 9.192a.75.75 0 010 1.06l-1.06 1.06a.75.75 0 01-1.061-1.06l1.06-1.06a.75.75 0 011.061 0zM18 10a.75.75 0 01-.75.75h-1.5a.75.75 0 010-1.5h1.5A.75.75 0 0118 10zM5 10a.75.75 0 01-.75.75h-1.5a.75.75 0 010-1.5h1.5A.75.75 0 015 10zm9.596 4.536a.75.75 0 011.06 0l1.061 1.06a.75.75 0 01-1.06 1.061l-1.061-1.06a.75.75 0 010-1.061zm-9.192-9.193a.75.75 0 011.06 0l1.06 1.06a.75.75 0 01-1.06 1.061l-1.06-1.06a.75.75 0 010-1.061z" clip-rule="evenodd" />
                </svg>
                Manajemen &amp; Pimpinan Sekolah
            </span>
            <h1 class="banner-title">Selamat Datang, {{ $user->nama }}</h1>
            <p class="banner-sub">Supervisi operasional institusi, capaian mutu pendidikan, dan implementasi program SITEKI APIK di SD Negeri 6 Lengkong.</p>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon purple">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M11.7 2.805a.75.75 0 01.6 0A60.65 60.65 0 0122.83 8.72a.75.75 0 01-.231 1.337 49.948 49.948 0 00-9.902 3.912l-.003.002c-.114.06-.24.09-.367.09a.75.75 0 01-.367-.09 50.001 50.001 0 00-9.904-3.912.75.75 0 01-.232-1.337A60.653 60.653 0 0111.7 2.805z" />
                    <path d="M13.06 15.473a48.45 48.45 0 017.666-3.282c.134 1.414.22 2.843.255 4.284a.75.75 0 01-.46.711 47.87 47.87 0 00-8.105 4.342.75.75 0 01-.832 0 47.87 47.87 0 00-8.104-4.342.75.75 0 01-.461-.71c.035-1.442.121-2.87.255-4.286A48.4 48.4 0 0110.94 15.473a.75.75 0 00.62 0l.75-.375.75.375z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Guru &amp; Tenaga Pendidik</div>
                <div class="stat-value">{{ $totalGuru }} Tenaga Aktif</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.74-5.25z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Status Akreditasi</div>
                <div class="stat-value">Unggul (A)</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM14.25 8.625a3.375 3.375 0 116.75 0 3.375 3.375 0 01-6.75 0zM1.5 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM17.25 19.128l-.001.144a2.25 2.25 0 01-.233.96 10.088 10.088 0 005.06-1.66.75.75 0 00.424-.658 5.625 5.625 0 00-5.25-5.253.75.75 0 00-.75.75c0 .614-.14 1.204-.39 1.74a7.14 7.14 0 011.14 4.317z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Total Akun Sistem</div>
                <div class="stat-value">{{ $totalUsers }} Terverifikasi</div>
            </div>
        </div>
    </div>

    {{-- Arsip Dokumen Panel (Kepala Sekolah: Full CRUD Access) --}}
    <div class="dash-card" style="background: linear-gradient(to right, #ffffff, #f3e8ff); border-left: 5px solid #7c3aed;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="role-pill kepala_sekolah" style="margin-bottom: 0.5rem;">Supervisi &amp; Kelola Dokumen</span>
                <h2 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 800; color: var(--dark); margin-bottom: 0.25rem;">
                    📁 Modul Arsip Dokumen Sekolah
                </h2>
                <p style="font-size: 0.875rem; color: var(--medium); max-width: 650px;">
                    Akses pimpinan untuk <strong>melihat, mengunduh, mengunggah dokumen baru, mengedit, dan menghapus</strong> berkas administrasi serta kurikulum SD Negeri 6 Lengkong.
                </p>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ route('arsip.index') }}" class="btn-submit" style="width: auto; padding: 0.65rem 1.25rem; text-decoration: none; background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
                    Buka Arsip Dokumen
                </a>
                <a href="{{ route('arsip.create') }}" class="btn-view-site" style="padding: 0.65rem 1.1rem; background:#fff; font-weight:700;">
                    + Unggah Dokumen
                </a>
            </div>
        </div>
    </div>

    {{-- School Strategic Profile Card --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--primary);">
                    <path fill-rule="evenodd" d="M4.25 2A2.25 2.25 0 002 4.25v11.5A2.25 2.25 0 004.25 18h11.5A2.25 2.25 0 0018 15.75V4.25A2.25 2.25 0 0015.75 2H4.25zm4.03 6.28a.75.75 0 00-1.06-1.06L4.97 9.47a.75.75 0 000 1.06l2.25 2.25a.75.75 0 001.06-1.06L6.56 10l1.72-1.72zm3.44-1.06a.75.75 0 111.06 1.06L14.44 10l-1.72 1.72a.75.75 0 11-1.06-1.06L13.38 10l-1.66-1.78z" clip-rule="evenodd" />
                </svg>
                Pilar Strategis — SITEKI APIK
            </h2>
        </div>
        <p style="color: var(--dark-medium); margin-bottom: 1rem;">
            Sebagai Kepala Sekolah di SD Negeri 6 Lengkong, implementasi program <strong>SITEKI APIK</strong> (Sistem Informasi dan Teknologi Edukasi Karakter Inspiratif &amp; Apik) terus ditingkatkan guna mewujudkan sekolah yang cerdas, berkarakter, dan berdaya saing tinggi.
        </p>
        <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem; border-left: 4px solid var(--primary);">
            <div style="font-weight: 700; color: var(--dark); margin-bottom: 0.25rem;">Visi Sekolah:</div>
            <div style="font-style: italic; color: var(--medium);">"Terwujudnya Peserta Didik yang Beriman, Bertaqwa, Cerdas, Terampil, Mandiri, dan Berwawasan Lingkungan."</div>
        </div>
    </div>
@endsection
