@extends('layouts.dashboard')

@section('title', 'Dashboard Siswa')

@section('content')
    {{-- Banner --}}
    <div class="dash-banner">
        <div class="banner-content">
            <span class="banner-tag">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                    <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z" clip-rule="evenodd" />
                </svg>
                Portal Belajar Siswa
            </span>
            <h1 class="banner-title">Halo, {{ $user->nama }}! 👋</h1>
            <p class="banner-sub">Selamat datang di portal belajar daring dan informasi akademik peserta didik SD Negeri 6 Lengkong.</p>
        </div>
    </div>

    {{-- Siswa Info Card --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--primary);">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
                Profil Peserta Didik
            </h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem;">
            <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem;">
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700; margin-bottom: 0.35rem;">Nama Siswa</div>
                <div style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700; color: var(--dark);">{{ $user->nama }}</div>
            </div>

            <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem;">
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700; margin-bottom: 0.35rem;">Username Siswa</div>
                <div style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700; color: var(--dark);">
                    <code>{{ $user->username }}</code>
                </div>
            </div>

            <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem;">
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700; margin-bottom: 0.35rem;">Status Keaktifan</div>
                <div style="display:inline-flex; align-items:center; gap:0.4rem; color:#16a34a; font-family:var(--font-heading); font-weight:700; font-size:1.05rem;">
                    <span style="width:10px; height:10px; background:#16a34a; border-radius:50%; display:inline-block;"></span>
                    Siswa Aktif
                </div>
            </div>

            <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem;">
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700; margin-bottom: 0.35rem;">Sekolah</div>
                <div style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700; color: var(--primary-dark);">
                    SD Negeri 6 Lengkong
                </div>
            </div>
        </div>
    </div>

    {{-- Modul E-Course Panel (Siswa: Akses Materi & Tugas Kelas) --}}
    <div class="dash-card" style="background: linear-gradient(to right, #ffffff, #f0fdf4); border-left: 5px solid #16a34a; margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="role-pill" style="margin-bottom: 0.5rem; background:#dcfce7; color:#15803d;">Kelas Digital Peserta Didik</span>
                <h2 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 800; color: var(--dark); margin-bottom: 0.25rem;">
                    🎓 Portal E-Course Belajar Mandiri
                </h2>
                <p style="font-size: 0.875rem; color: var(--medium); max-width: 650px;">
                    Pelajari bahan ajar dan video pembelajaran dari bapak/ibu guru kelas Anda, unduh modul digital, serta kumpulkan tugas sekolah tepat waktu secara daring.
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ route('siswa.ecourse.index') }}" class="btn-submit" style="width: auto; padding: 0.65rem 1.35rem; text-decoration: none; background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);">
                    Buka E-Course Kelas
                </a>
                <a href="{{ route('siswa.ecourse.materi.index') }}" class="btn-view-site" style="padding: 0.65rem 1rem;">
                    Lihat Materi
                </a>
                <a href="{{ route('siswa.ecourse.tugas.index') }}" class="btn-view-site" style="padding: 0.65rem 1rem;">
                    Kerjakan Tugas
                </a>
            </div>
        </div>
    </div>

    {{-- Activity & Schedule Grid --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon green">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 000-1.5h-3.75V6z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Jadwal Hari Ini</div>
                <div class="stat-value" style="font-size: 1.25rem;">Kelas &amp; Pembelajaran</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c1.22 0 2.37.266 3.4.743a.75.75 0 001-.707V4.533a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Buku &amp; Modul Digital</div>
                <div class="stat-value" style="font-size: 1.25rem;">Perpustakaan Pintar</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon amber">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M5.166 2.621v.858c-1.035.148-2.059.33-3.071.543a.75.75 0 00-.584.859 6.753 6.753 0 006.138 5.6 6.73 6.73 0 002.743 1.346A6.707 6.707 0 019.25 14.25v.75H7.5a.75.75 0 000 1.5h9a.75.75 0 000-1.5h-1.75v-.75a6.707 6.707 0 01-1.127-2.428 6.73 6.73 0 002.743-1.346 6.753 6.753 0 006.139-5.6.75.75 0 00-.585-.858 47.077 47.077 0 00-3.07-.543V2.62a.75.75 0 00-.658-.744 49.22 49.22 0 00-6.093-.377c-2.063 0-4.096.128-6.093.377a.75.75 0 00-.657.744zm0 2.629c1.658-.168 3.33-.25 5.021-.25 1.69 0 3.363.082 5.022.25v2.86a5.25 5.25 0 11-10.043 0V5.25z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Catatan Prestasi</div>
                <div class="stat-value" style="font-size: 1.25rem;">Semangat Belajar!</div>
            </div>
        </div>
    </div>
@endsection
