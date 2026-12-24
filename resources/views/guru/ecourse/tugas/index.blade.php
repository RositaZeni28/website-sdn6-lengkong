@extends('layouts.dashboard')

@section('title', 'Kelola Tugas & Penilaian — E-Course Guru')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                Modul Evaluasi Peserta Didik
            </span>
            <h1 class="banner-title">Kelola Tugas &amp; Evaluasi Siswa</h1>
            <p class="banner-sub">
                Buat instruksi penugasan, atur tenggat waktu penyelesaian, periksa berkas kiriman siswa, dan berikan penilaian akademik.
            </p>
        </div>
        <div>
            <a href="{{ route('guru.ecourse.tugas.create') }}" class="btn-submit" style="white-space:nowrap; text-decoration:none; background:#ffffff; color:#6d28d9; font-weight:800;">
                + Buat Tugas Baru
            </a>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="dash-card">
        <form method="GET" action="{{ route('guru.ecourse.tugas.index') }}">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 110px; gap: 1rem; align-items: end;">
                <div>
                    <label class="form-label" for="q">Pencarian Tugas</label>
                    <input type="text" id="q" name="q" class="form-control" placeholder="Cari judul tugas atau mapel..." value="{{ request('q') }}">
                </div>

                <div>
                    <label class="form-label" for="penugasan">Kelas &amp; Mapel</label>
                    <select id="penugasan" name="penugasan" class="form-control">
                        <option value="">Semua Penugasan</option>
                        @foreach ($penugasanList as $p)
                            <option value="{{ $p->id_penugasan }}" {{ request('penugasan') == $p->id_penugasan ? 'selected' : '' }}>
                                {{ $p->kelas->nama_kelas }} — {{ $p->mata_pelajaran }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-submit" style="width: 100%; padding: 0.65rem 1rem;">
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Tugas --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                Daftar Tugas yang Dibuat ({{ $tugasList->total() }})
            </h2>
            <a href="{{ route('guru.ecourse.index') }}" class="btn-view-site" style="font-size:0.8rem;">
                &larr; Beranda E-Course
            </a>
        </div>

        @if($tugasList->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem; color: var(--medium);">
                <p style="font-size: 1.05rem; font-weight: 700; margin-bottom: 0.35rem;">Belum ada tugas yang dibuat.</p>
                <p style="font-size: 0.875rem; margin-bottom: 1.25rem;">Klik tombol di bawah untuk membuat dan menerbitkan tugas pertama Anda.</p>
                <a href="{{ route('guru.ecourse.tugas.create') }}" class="btn-submit" style="text-decoration:none;">
                    + Buat Tugas Baru
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Kelas &amp; Mapel</th>
                            <th>Judul Tugas</th>
                            <th>Tenggat Waktu</th>
                            <th>Pengumpulan</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tugasList as $t)
                            @php
                                $totalPengumpulan = $t->pengumpulan->count();
                                $sudahDinilai = $t->pengumpulan->where('status', 'dinilai')->count();
                                $perluDinilai = $t->pengumpulan->where('status', 'dikumpulkan')->count();
                            @endphp
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: var(--dark);">{{ $t->kelas->nama_kelas }}</div>
                                    <div style="font-size: 0.775rem; color: var(--primary-dark); font-weight: 600;">{{ $t->mata_pelajaran }}</div>
                                </td>
                                <td>
                                    <a href="{{ route('guru.ecourse.tugas.show', $t) }}" style="font-weight: 700; color: var(--dark); text-decoration: none;">
                                        {{ $t->judul }}
                                    </a>
                                    @if($t->file_lampiran)
                                        <div style="font-size: 0.75rem; color: var(--primary); font-weight: 600; margin-top: 2px;">
                                            📎 Lampiran: {{ $t->nama_file_lampiran }}
                                        </div>
                                    @endif
                                </td>
                                <td style="font-size: 0.825rem;">
                                    @if($t->tenggat_waktu)
                                        <div style="font-weight: 700; color: {{ $t->tenggat_waktu->isPast() ? 'var(--danger)' : 'var(--dark)' }};">
                                            {{ $t->tenggat_waktu->format('d/m/Y, H:i') }}
                                        </div>
                                        <div style="font-size: 0.725rem; color: var(--medium);">
                                            {{ $t->tenggat_waktu->diffForHumans() }}
                                        </div>
                                    @else
                                        <span style="color: var(--medium);">Tanpa batas waktu</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight: 700; font-size: 0.85rem; color: var(--dark);">
                                        {{ $totalPengumpulan }} Kiriman
                                    </div>
                                    @if($perluDinilai > 0)
                                        <span class="role-pill" style="background:#fee2e2; color:#dc2626; font-size:0.675rem;">
                                            {{ $perluDinilai }} perlu dinilai
                                        </span>
                                    @elseif($totalPengumpulan > 0)
                                        <span class="role-pill" style="background:#dcfce7; color:#16a34a; font-size:0.675rem;">
                                            Semua dinilai
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($t->status === 'aktif')
                                        <span class="role-pill siswa" style="font-size:0.7rem;">Aktif</span>
                                    @else
                                        <span class="role-pill admin" style="font-size:0.7rem;">Ditutup</span>
                                    @endif
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <a href="{{ route('guru.ecourse.tugas.show', $t) }}" class="btn-submit" style="padding: 0.35rem 0.75rem; font-size: 0.75rem; text-decoration: none;" title="Periksa Pengumpulan">
                                        Periksa &amp; Nilai
                                    </a>
                                    <a href="{{ route('guru.ecourse.tugas.edit', $t) }}" class="btn-view-site" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="Edit">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('guru.ecourse.tugas.destroy', $t) }}" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini? Seluruh data pengumpulan siswa terkait juga akan terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-logout" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="Hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1.25rem;">
                {{ $tugasList->links('partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
