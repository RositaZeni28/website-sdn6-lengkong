@extends('layouts.dashboard')

@section('title', 'Dashboard Guru')

@section('content')
    {{-- Banner --}}
    <div class="dash-banner">
        <div class="banner-content">
            <span class="banner-tag">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a10.99 10.99 0 011.665-2.6 1 1 0 011.442.27 1 1 0 01-.27 1.443 8.98 8.98 0 00-1.42 2.213L10 10.878l5.333-2.501a8.98 8.98 0 00-1.42-2.213 1 1 0 01-.27-1.443 1 1 0 011.442-.27 10.99 10.99 0 011.665 2.6l2.644-1.24a1 1 0 000-1.84l-7-3z" />
                </svg>
                Portal Guru &amp; Tenaga Pendidik
            </span>
            <h1 class="banner-title">Selamat Datang, {{ $user->nama }}</h1>
            <p class="banner-sub">Kelola administrasi kelas, presensi peserta didik, rancangan pembelajaran, dan penilaian akademik siswa.</p>
        </div>
    </div>

    {{-- Guru Profile & Details Card --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--primary);">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-5.5-2.5a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0zM10 12a5.99 5.99 0 00-4.793 2.39A6.483 6.483 0 0010 16.5a6.483 6.483 0 004.793-2.11A5.99 5.99 0 0010 12z" clip-rule="evenodd" />
                </svg>
                Biodata &amp; Informasi Pendidik
            </h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">
            <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem;">
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700; margin-bottom: 0.35rem;">Nama Lengkap</div>
                <div style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700; color: var(--dark);">{{ $user->nama }}</div>
            </div>

            <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem;">
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700; margin-bottom: 0.35rem;">Jabatan / Tugas</div>
                <div style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700; color: var(--primary-dark);">
                    {{ $guruData->jabatan ?? 'Guru Kelas' }}
                </div>
            </div>

            <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem;">
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700; margin-bottom: 0.35rem;">NIP</div>
                <div style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700; color: var(--dark);">
                    {{ $guruData->nip ?? '-' }} (Non-PNS / Terdaftar)
                </div>
            </div>

            <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem;">
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700; margin-bottom: 0.35rem;">Username Akun</div>
                <div style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 700; color: var(--dark);">
                    <code>{{ $user->username }}</code>
                </div>
            </div>
        </div>
    </div>

    {{-- Modul E-Course Panel (Guru: Kelola Materi, Tugas & Penilaian) --}}
    <div class="dash-card" style="background: linear-gradient(to right, #ffffff, #ecfdf5); border-left: 5px solid #16a34a; margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="role-pill" style="margin-bottom: 0.5rem; background:#dcfce7; color:#15803d;">E-Learning Pendidik</span>
                <h2 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 800; color: var(--dark); margin-bottom: 0.25rem;">
                    🎓 Modul E-Course (Pembelajaran Daring)
                </h2>
                <p style="font-size: 0.875rem; color: var(--medium); max-width: 650px;">
                    Kelola materi ajar digital, publikasi tugas kelas, unduh pengumpulan tugas siswa, dan berikan penilaian akademik sesuai kelas dan mata pelajaran yang ditugaskan kepada Anda.
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <a href="{{ route('guru.ecourse.index') }}" class="btn-submit" style="width: auto; padding: 0.65rem 1.35rem; text-decoration: none; background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);">
                    Buka E-Course
                </a>
                <a href="{{ route('guru.ecourse.materi.create') }}" class="btn-view-site" style="padding: 0.65rem 1rem;">
                    + Tambah Materi
                </a>
                <a href="{{ route('guru.ecourse.tugas.create') }}" class="btn-view-site" style="padding: 0.65rem 1rem;">
                    + Buat Tugas
                </a>
            </div>
        </div>
    </div>

    {{-- Arsip Dokumen Panel (Guru: Read & Download Only) --}}
    <div class="dash-card" style="background: linear-gradient(to right, #ffffff, #e0f2fe); border-left: 5px solid #0284c7;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="role-pill guru" style="margin-bottom: 0.5rem;">Akses Pendidik: Lihat &amp; Unduh</span>
                <h2 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 800; color: var(--dark); margin-bottom: 0.25rem;">
                    📁 Modul Arsip Dokumen Sekolah
                </h2>
                <p style="font-size: 0.875rem; color: var(--medium); max-width: 650px;">
                    Akses berkas kurikulum, silabus, perangkat ajar, surat keputusan dinas, dan arsip referensi SD Negeri 6 Lengkong. Anda memiliki wewenang untuk <strong>melihat dan mengunduh</strong> berkas yang tersedia.
                </p>
            </div>
            <div>
                <a href="{{ route('arsip.index') }}" class="btn-submit" style="width: auto; padding: 0.65rem 1.35rem; text-decoration: none; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
                    Buka Arsip Dokumen
                </a>
            </div>
        </div>
    </div>

    {{-- Academic Tools Grid --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 017.5 3v1.5h9V3A.75.75 0 0118 3v1.5h.75a3 3 0 013 3v11.25a3 3 0 01-3 3H5.25a3 3 0 01-3-3V7.5a3 3 0 013-3H6V3a.75.75 0 01.75-.75zm13.5 9a1.5 1.5 0 00-1.5-1.5H5.25a1.5 1.5 0 00-1.5 1.5v7.5a1.5 1.5 0 001.5 1.5h13.5a1.5 1.5 0 001.5-1.5v-7.5z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Jadwal Kelas</div>
                <div class="stat-value" style="font-size: 1.25rem;">Semester Aktif</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M7.5 3.75A1.5 1.5 0 006 5.25v13.5a1.5 1.5 0 001.5 1.5h6a1.5 1.5 0 001.5-1.5V5.25a1.5 1.5 0 00-1.5-1.5h-6zm1.5 4.5a.75.75 0 01.75-.75h3a.75.75 0 010 1.5h-3a.75.75 0 01-.75-.75zm0 3a.75.75 0 01.75-.75h3a.75.75 0 010 1.5h-3a.75.75 0 01-.75-.75zm0 3a.75.75 0 01.75-.75h3a.75.75 0 010 1.5h-3a.75.75 0 01-.75-.75z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Presensi Siswa</div>
                <div class="stat-value" style="font-size: 1.25rem;">100% Terisi</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon amber">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0016.5 9h-1.875a1.875 1.875 0 01-1.875-1.875V5.25A3.75 3.75 0 009 1.5H5.625z" clip-rule="evenodd" />
                    <path d="M12.971 1.816A5.23 5.23 0 0114.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 013.434 1.279 9.768 9.768 0 00-6.963-6.963z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Bahan Ajar &amp; RPP</div>
                <div class="stat-value" style="font-size: 1.25rem;">Kurikulum Merdeka</div>
            </div>
        </div>
    </div>
@endsection
