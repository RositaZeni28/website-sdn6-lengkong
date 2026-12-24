@extends('layouts.dashboard')

@section('title', 'E-Course Kelas Saya — SD Negeri 6 Lengkong')

@section('content')
    {{-- Banner E-Course Siswa --}}
    <div class="dash-banner" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a10.99 10.99 0 011.665-2.6 1 1 0 011.442.27 1 1 0 01-.27 1.443 8.98 8.98 0 00-1.42 2.213L10 10.878l5.333-2.501a8.98 8.98 0 00-1.42-2.213 1 1 0 01-.27-1.443 1 1 0 011.442-.27 10.99 10.99 0 011.665 2.6l2.644-1.24a1 1 0 000-1.84l-7-3z" />
                </svg>
                Portal Belajar Daring • {{ $kelas->nama_kelas }}
            </span>
            <h1 class="banner-title">E-Course {{ $kelas->nama_kelas }}</h1>
            <p class="banner-sub">
                Selamat belajar, <strong>{{ $user->nama }}</strong>! Akses seluruh materi pelajaran, tonton video edukasi, dan kumpulkan tugas sekolah Anda di sini.
            </p>
        </div>
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap; z-index:2;">
            <a href="{{ route('siswa.ecourse.materi.index') }}" class="btn-submit" style="background:#ffffff; color:#15803d; font-weight:800; text-decoration:none; white-space:nowrap;">
                Lihat Materi Pelajaran
            </a>
            <a href="{{ route('siswa.ecourse.tugas.index') }}" class="btn-submit" style="background:rgba(255,255,255,0.2); color:#ffffff; border:1px solid rgba(255,255,255,0.4); text-decoration:none; white-space:nowrap;">
                Tugas Kelas Saya
            </a>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon green">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c1.22 0 2.37.266 3.4.743a.75.75 0 001-.707V4.533a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Materi Kelas</div>
                <div class="stat-value">{{ $totalMateri }} <span style="font-size:0.9rem; font-weight:600; color:var(--medium);">Modul</span></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0016.5 9h-1.875a1.875 1.875 0 01-1.875-1.875V5.25A3.75 3.75 0 009 1.5H5.625z" clip-rule="evenodd" />
                    <path d="M12.971 1.816A5.23 5.23 0 0114.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 013.434 1.279 9.768 9.768 0 00-6.963-6.963z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Tugas Aktif</div>
                <div class="stat-value">{{ $totalTugas }} <span style="font-size:0.9rem; font-weight:600; color:var(--medium);">Tugas</span></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Tugas Dikirim</div>
                <div class="stat-value" style="color:#16a34a;">
                    {{ $totalSudahDikumpul }} <span style="font-size:0.9rem; font-weight:600; color:var(--medium);">Selesai</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Pengajar Kelas --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                👨‍🏫 Guru Pengampu di {{ $kelas->nama_kelas }} (T.A. {{ $kelas->tahun_ajaran }})
            </h2>
        </div>

        @if($pengajarList->isEmpty())
            <p style="color:var(--medium); font-size:0.875rem;">Belum ada pengajar yang ditugaskan di kelas ini.</p>
        @else
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
                @foreach ($pengajarList as $penugasan)
                    <div style="background:var(--bg-body); border:1px solid #e2edf7; border-radius:var(--radius-md); padding:1rem; display:flex; align-items:center; gap:0.75rem;">
                        <div style="width:38px; height:38px; background:var(--primary); color:#ffffff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0;">
                            {{ strtoupper(substr($penugasan->guru->nama_guru ?? 'G', 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:700; color:var(--dark); font-size:0.9rem;">
                                {{ $penugasan->guru->nama_guru ?? 'Guru' }}
                            </div>
                            <div style="font-size:0.75rem; color:var(--primary-dark); font-weight:600;">
                                {{ $penugasan->mata_pelajaran }} ({{ $penugasan->peran }})
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Two Column: Materi Pelajaran & Tugas Kelas --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 1.5rem;">
        {{-- Materi Terbaru --}}
        <div class="dash-card" style="margin-bottom:0;">
            <div class="card-header-dash">
                <h3 class="card-title-dash" style="font-size:1.05rem;">
                    📚 Materi Pelajaran Terbaru
                </h3>
                <a href="{{ route('siswa.ecourse.materi.index') }}" style="font-size:0.8rem; font-weight:700; color:var(--primary); text-decoration:none;">
                    Lihat Semua &rarr;
                </a>
            </div>

            @if($recentMateri->isEmpty())
                <p style="color:var(--medium); font-size:0.875rem; text-align:center; padding:1.5rem;">
                    Belum ada materi pelajaran yang dipublikasikan untuk kelas ini.
                </p>
            @else
                <div style="display:flex; flex-direction:column; gap:0.75rem;">
                    @foreach ($recentMateri as $m)
                        <div style="padding:0.85rem; border:1px solid #edf2f7; border-radius:0.5rem; background:#ffffff; transition:all 0.15s ease;">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.25rem;">
                                <span class="role-pill guru" style="font-size:0.65rem;">{{ $m->mata_pelajaran }}</span>
                                <span style="font-size:0.7rem; color:var(--light);">{{ $m->created_at->format('d/m/Y') }}</span>
                            </div>
                            <a href="{{ route('siswa.ecourse.materi.show', $m) }}" style="font-family:var(--font-heading); font-weight:700; color:var(--dark); text-decoration:none; font-size:0.9rem; display:block; margin-bottom:0.35rem;">
                                {{ $m->judul }}
                            </a>
                            <div style="display:flex; align-items:center; justify-content:space-between; font-size:0.75rem; color:var(--medium);">
                                <span>Oleh: {{ $m->guru->nama_guru ?? 'Guru' }}</span>
                                @if($m->file_path)
                                    <span style="color:var(--primary); font-weight:700;">📎 Berkas</span>
                                @elseif($m->tautan_eksternal)
                                    <span style="color:#7c3aed; font-weight:700;">🔗 Video/Web</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Tugas Kelas --}}
        <div class="dash-card" style="margin-bottom:0;">
            <div class="card-header-dash">
                <h3 class="card-title-dash" style="font-size:1.05rem;">
                    📝 Tugas &amp; Latihan Kelas
                </h3>
                <a href="{{ route('siswa.ecourse.tugas.index') }}" style="font-size:0.8rem; font-weight:700; color:var(--primary); text-decoration:none;">
                    Lihat Semua &rarr;
                </a>
            </div>

            @if($recentTugas->isEmpty())
                <p style="color:var(--medium); font-size:0.875rem; text-align:center; padding:1.5rem;">
                    Tidak ada tugas aktif saat ini.
                </p>
            @else
                <div style="display:flex; flex-direction:column; gap:0.75rem;">
                    @foreach ($recentTugas as $t)
                        @php
                            $pengumpulan = $pengumpulanMap->get($t->id_tugas);
                        @endphp
                        <div style="padding:0.85rem; border:1px solid #edf2f7; border-radius:0.5rem; background:#ffffff;">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.25rem;">
                                <span class="role-pill guru" style="font-size:0.65rem;">{{ $t->mata_pelajaran }}</span>
                                @if(!$pengumpulan)
                                    <span class="role-pill" style="background:#fef3c7; color:#b45309; font-size:0.65rem;">
                                        Belum Dikumpulkan
                                    </span>
                                @elseif($pengumpulan->status === 'dinilai')
                                    <span class="role-pill siswa" style="font-size:0.65rem;">
                                        Nilai: {{ $pengumpulan->nilai }}
                                    </span>
                                @else
                                    <span class="role-pill" style="background:#dcfce7; color:#15803d; font-size:0.65rem;">
                                        Sudah Dikumpulkan
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('siswa.ecourse.tugas.show', $t) }}" style="font-family:var(--font-heading); font-weight:700; color:var(--dark); text-decoration:none; font-size:0.9rem; display:block; margin-bottom:0.35rem;">
                                {{ $t->judul }}
                            </a>
                            <div style="font-size:0.75rem; color:var(--medium); display:flex; justify-content:space-between; align-items:center;">
                                <span>Tenggat: {{ $t->tenggat_waktu ? $t->tenggat_waktu->format('d M, H:i') : 'Tanpa Batas' }}</span>
                                <a href="{{ route('siswa.ecourse.tugas.show', $t) }}" style="font-weight:700; color:var(--primary); text-decoration:none;">
                                    {{ $pengumpulan ? 'Lihat Detail &rarr;' : 'Kerjakan &rarr;' }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
