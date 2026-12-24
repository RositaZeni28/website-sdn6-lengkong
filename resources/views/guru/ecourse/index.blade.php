@extends('layouts.dashboard')

@section('title', 'E-Course Guru — SD Negeri 6 Lengkong')

@section('content')
    {{-- Banner E-Course Guru --}}
    <div class="dash-banner" style="background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a10.99 10.99 0 011.665-2.6 1 1 0 011.442.27 1 1 0 01-.27 1.443 8.98 8.98 0 00-1.42 2.213L10 10.878l5.333-2.501a8.98 8.98 0 00-1.42-2.213 1 1 0 01-.27-1.443 1 1 0 011.442-.27 10.99 10.99 0 011.665 2.6l2.644-1.24a1 1 0 000-1.84l-7-3z" />
                </svg>
                Portal E-Course Pendidik
            </span>
            <h1 class="banner-title">Manajemen Pembelajaran Daring</h1>
            <p class="banner-sub">
                Kelola bahan ajar, tugas mandiri peserta didik, serta pantau dan nilai pengumpulan tugas untuk seluruh kelas yang Anda ampu.
            </p>
        </div>
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap; z-index:2;">
            <a href="{{ route('guru.ecourse.materi.create') }}" class="btn-submit" style="background:#ffffff; color:#0f766e; font-weight:800; text-decoration:none; white-space:nowrap;">
                + Tambah Materi
            </a>
            <a href="{{ route('guru.ecourse.tugas.create') }}" class="btn-submit" style="background:rgba(255,255,255,0.2); color:#ffffff; border:1px solid rgba(255,255,255,0.4); text-decoration:none; white-space:nowrap;">
                + Buat Tugas
            </a>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M11.7 2.805a.75.75 0 01.6 0A60.65 60.65 0 0122.83 8.72a.75.75 0 01-.231 1.337 49.948 49.948 0 00-9.902 3.912l-.003.002c-.114.06-.24.09-.367.09a.755.755 0 01-.367-.09l-.003-.001a49.95 49.95 0 00-9.902-3.913.75.75 0 01-.23-1.337A60.653 60.653 0 0111.7 2.805z" />
                    <path d="M13.06 15.473a48.45 48.45 0 017.666-3.282c.134 1.414.22 2.843.255 4.284a.75.75 0 01-.46.711 47.87 47.87 0 00-8.105 4.342.75.75 0 01-.832 0 47.87 47.87 0 00-8.104-4.342.75.75 0 01-.461-.71c.035-1.442.121-2.87.255-4.286.9.36 1.815.707 2.742 1.038a48.5 48.5 0 014.924 2.245.75.75 0 00.77 0z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Kelas Ditugaskan</div>
                <div class="stat-value">{{ $penugasanList->count() }} <span style="font-size:0.9rem; font-weight:600; color:var(--medium);">Rombel</span></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c1.22 0 2.37.266 3.4.743a.75.75 0 001-.707V4.533a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Materi Diterbitkan</div>
                <div class="stat-value">{{ $totalMateri }} <span style="font-size:0.9rem; font-weight:600; color:var(--medium);">Modul</span></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0016.5 9h-1.875a1.875 1.875 0 01-1.875-1.875V5.25A3.75 3.75 0 009 1.5H5.625zM7.5 15a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5A.75.75 0 017.5 15zm.75 2.25a.75.75 0 000 1.5H12a.75.75 0 000-1.5H8.25z" clip-rule="evenodd" />
                    <path d="M12.971 1.816A5.23 5.23 0 0114.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 013.434 1.279 9.768 9.768 0 00-6.963-6.963z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Tugas Dibuat</div>
                <div class="stat-value">{{ $totalTugas }} <span style="font-size:0.9rem; font-weight:600; color:var(--medium);">Tugas</span></div>
            </div>
        </div>

        <div class="stat-card" style="{{ $totalTugasPerluDinilai > 0 ? 'border-color: #fca5a5; background: #fffafb;' : '' }}">
            <div class="stat-icon amber">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 000-1.5h-3.75V6z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Perlu Dinilai</div>
                <div class="stat-value" style="{{ $totalTugasPerluDinilai > 0 ? 'color: var(--danger);' : '' }}">
                    {{ $totalTugasPerluDinilai }} <span style="font-size:0.9rem; font-weight:600; color:var(--medium);">Kiriman</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Penugasan Mengajar Card --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--primary);">
                    <path fill-rule="evenodd" d="M6 3.75A2.75 2.75 0 018.75 1h2.5A2.75 2.75 0 0114 3.75v.443c.572.055 1.14.122 1.706.2C17.053 4.582 18 5.75 18 7.07v3.469c0 1.126-.694 2.132-1.745 2.53l-4.755 1.802v2.379a2.75 2.75 0 01-2.75 2.75h-2.5a2.75 2.75 0 01-2.75-2.75v-2.379L-1.255 13.07C-2.306 12.67-3 11.666-3 10.539V7.07c0-1.32.947-2.488 2.294-2.678.566-.078 1.134-.145 1.706-.2V3.75z" clip-rule="evenodd" />
                </svg>
                Penugasan Mengajar Anda (T.A. 2026/2027)
            </h2>
        </div>

        @if($penugasanList->isEmpty())
            <div style="text-align:center; padding: 2.5rem 1rem; color:var(--medium);">
                <p style="font-weight:700; margin-bottom:0.35rem;">Belum ada kelas atau mata pelajaran yang ditugaskan kepada akun Anda.</p>
                <p style="font-size:0.875rem;">Silakan hubungi administrator sekolah untuk mengatur pembagian tugas mengajar.</p>
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
                @foreach ($penugasanList as $p)
                    <div style="background: var(--bg-body); border: 1px solid #dce8f4; border-radius: var(--radius-md); padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span class="role-pill guru">{{ $p->peran }}</span>
                                <span style="font-size: 0.75rem; color: var(--medium); font-weight: 700;">{{ $p->tahun_ajaran }}</span>
                            </div>
                            <h3 style="font-family: var(--font-heading); font-size: 1.15rem; font-weight: 800; color: var(--dark); margin-bottom: 0.25rem;">
                                {{ $p->kelas->nama_kelas ?? 'Kelas' }}
                            </h3>
                            <p style="font-size: 0.9rem; font-weight: 600; color: var(--primary-dark); margin-bottom: 0.75rem;">
                                📖 {{ $p->mata_pelajaran }}
                            </p>
                        </div>
                        <div style="display: flex; gap: 0.5rem; border-top: 1px solid #e2edf7; padding-top: 0.75rem; margin-top: 0.5rem;">
                            <a href="{{ route('guru.ecourse.materi.create', ['penugasan' => $p->id_penugasan]) }}" class="btn-view-site" style="font-size:0.75rem; padding:0.4rem 0.65rem;">
                                + Materi
                            </a>
                            <a href="{{ route('guru.ecourse.tugas.create', ['penugasan' => $p->id_penugasan]) }}" class="btn-view-site" style="font-size:0.75rem; padding:0.4rem 0.65rem;">
                                + Tugas
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Two Column Content: Materi Terbaru & Tugas Aktif --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 1.5rem;">
        {{-- Card Materi Terbaru --}}
        <div class="dash-card" style="margin-bottom:0;">
            <div class="card-header-dash">
                <h3 class="card-title-dash" style="font-size:1.05rem;">
                    📚 Materi Pembelajaran Terbaru
                </h3>
                <a href="{{ route('guru.ecourse.materi.index') }}" style="font-size:0.8rem; font-weight:700; color:var(--primary); text-decoration:none;">
                    Lihat Semua &rarr;
                </a>
            </div>

            @if($recentMateri->isEmpty())
                <p style="color:var(--medium); font-size:0.875rem; text-align:center; padding:1.5rem;">
                    Belum ada materi pembelajaran yang dibuat.
                </p>
            @else
                <div style="display:flex; flex-direction:column; gap:0.75rem;">
                    @foreach ($recentMateri as $m)
                        <div style="padding:0.75rem; border:1px solid #edf2f7; border-radius:0.5rem; background:#ffffff; transition:all 0.15s ease;">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.25rem;">
                                <span class="role-pill guru" style="font-size:0.65rem;">{{ $m->kelas->nama_kelas }}</span>
                                <span style="font-size:0.7rem; color:var(--light);">{{ $m->created_at->diffForHumans() }}</span>
                            </div>
                            <a href="{{ route('guru.ecourse.materi.show', $m) }}" style="font-family:var(--font-heading); font-weight:700; color:var(--dark); text-decoration:none; font-size:0.9rem; display:block; margin-bottom:0.25rem;">
                                {{ $m->judul }}
                            </a>
                            <div style="font-size:0.75rem; color:var(--medium);">
                                {{ $m->mata_pelajaran }} • {{ strtoupper($m->tipe) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Card Tugas Aktif Terbaru --}}
        <div class="dash-card" style="margin-bottom:0;">
            <div class="card-header-dash">
                <h3 class="card-title-dash" style="font-size:1.05rem;">
                    📝 Tugas &amp; Evaluasi Siswa
                </h3>
                <a href="{{ route('guru.ecourse.tugas.index') }}" style="font-size:0.8rem; font-weight:700; color:var(--primary); text-decoration:none;">
                    Lihat Semua &rarr;
                </a>
            </div>

            @if($recentTugas->isEmpty())
                <p style="color:var(--medium); font-size:0.875rem; text-align:center; padding:1.5rem;">
                    Belum ada tugas yang diterbitkan.
                </p>
            @else
                <div style="display:flex; flex-direction:column; gap:0.75rem;">
                    @foreach ($recentTugas as $t)
                        <div style="padding:0.75rem; border:1px solid #edf2f7; border-radius:0.5rem; background:#ffffff;">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.25rem;">
                                <span class="role-pill siswa" style="font-size:0.65rem;">{{ $t->kelas->nama_kelas }}</span>
                                <span style="font-size:0.7rem; color:var(--medium); font-weight:600;">
                                    Tenggat: {{ $t->tenggat_waktu ? $t->tenggat_waktu->format('d M Y') : 'Tanpa Batas' }}
                                </span>
                            </div>
                            <a href="{{ route('guru.ecourse.tugas.show', $t) }}" style="font-family:var(--font-heading); font-weight:700; color:var(--dark); text-decoration:none; font-size:0.9rem; display:block; margin-bottom:0.25rem;">
                                {{ $t->judul }}
                            </a>
                            <div style="font-size:0.75rem; color:var(--medium); display:flex; justify-content:space-between; align-items:center;">
                                <span>{{ $t->mata_pelajaran }}</span>
                                <span style="font-weight:700; color:var(--primary-dark);">
                                    {{ $t->pengumpulan->count() }} Terkumpul
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
