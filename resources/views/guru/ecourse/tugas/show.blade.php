@extends('layouts.dashboard')

@section('title', $tugas->judul . ' — Penilaian Tugas Guru')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                {{ $tugas->kelas->nama_kelas }} • {{ $tugas->mata_pelajaran }}
            </span>
            <h1 class="banner-title">{{ $tugas->judul }}</h1>
            <p class="banner-sub">
                Tenggat: {{ $tugas->tenggat_waktu ? $tugas->tenggat_waktu->format('d F Y, H:i') . ' WIB' : 'Tanpa batas waktu' }} • Poin Maks: {{ $tugas->poin_maksimal }}
            </p>
        </div>
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
            <a href="{{ route('guru.ecourse.tugas.edit', $tugas) }}" class="btn-submit" style="background:#ffffff; color:#6d28d9; text-decoration:none; font-weight:700;">
                Edit Tugas
            </a>
            <a href="{{ route('guru.ecourse.tugas.index') }}" class="btn-submit" style="background:rgba(255,255,255,0.2); color:#ffffff; border:1px solid rgba(255,255,255,0.4); text-decoration:none;">
                &larr; Daftar Tugas
            </a>
        </div>
    </div>

    {{-- Detail Instruksi Tugas --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                📋 Instruksi &amp; Ketentuan Tugas
            </h2>
            <div>
                @if($tugas->status === 'aktif')
                    <span class="role-pill siswa">Status: Aktif</span>
                @else
                    <span class="role-pill admin">Status: Ditutup</span>
                @endif
            </div>
        </div>

        <div style="margin-bottom: 1.25rem; font-size: 0.95rem; line-height: 1.8; color: var(--dark);">
            {!! nl2br(e($tugas->deskripsi)) !!}
        </div>

        @if($tugas->petunjuk)
            <div style="background: var(--bg-body); border-left: 4px solid var(--primary); padding: 1rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.25rem;">
                <div style="font-size: 0.775rem; font-weight: 700; color: var(--primary-dark); text-transform: uppercase; margin-bottom: 0.25rem;">Petunjuk Pengerjaan</div>
                <div style="font-size: 0.875rem; color: var(--dark-medium); line-height: 1.6;">
                    {!! nl2br(e($tugas->petunjuk)) !!}
                </div>
            </div>
        @endif

        @if($tugas->file_lampiran)
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: var(--radius-md); padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 700; color: var(--medium); text-transform: uppercase;">Lampiran Soal Guru:</span>
                    <strong style="margin-left: 0.35rem; color: var(--dark);">{{ $tugas->nama_file_lampiran }}</strong>
                </div>
                <div>
                    <a href="{{ route('guru.ecourse.tugas.download', $tugas) }}" class="btn-view-site" style="font-size: 0.8rem; padding: 0.45rem 0.85rem;">
                        Unduh Lampiran
                    </a>
                </div>
            </div>
        @endif
    </div>

    {{-- Daftar Pengumpulan Siswa --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                👥 Pengumpulan &amp; Penilaian Siswa ({{ $tugas->kelas->nama_kelas }})
            </h2>
            <div style="font-size: 0.85rem; color: var(--medium); font-weight: 600;">
                Terkumpul: {{ $pengumpulanMap->count() }} dari {{ $siswaList->count() }} siswa
            </div>
        </div>

        @if($siswaList->isEmpty())
            <p style="color:var(--medium); text-align:center; padding:2rem 1rem;">
                Belum ada data siswa terdaftar pada kelas ini.
            </p>
        @else
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th>Status Pengumpulan</th>
                            <th>Waktu Kirim</th>
                            <th>Berkas Tugas</th>
                            <th>Nilai (Maks {{ $tugas->poin_maksimal }})</th>
                            <th style="text-align: right;">Aksi Penilaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswaList as $s)
                            @php
                                $pengumpulan = $pengumpulanMap->get($s->id_siswa);
                            @endphp
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: var(--dark);">
                                        {{ $s->user->nama ?? 'Siswa' }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--medium);">
                                        NISN: {{ $s->nisn ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    @if(!$pengumpulan)
                                        <span class="role-pill" style="background: #f1f5f9; color: #64748b; font-size: 0.7rem;">
                                            Belum Mengumpulkan
                                        </span>
                                    @elseif($pengumpulan->status === 'dinilai')
                                        <span class="role-pill siswa" style="font-size: 0.7rem;">
                                            Sudah Dinilai
                                        </span>
                                    @elseif($pengumpulan->status === 'terlambat')
                                        <span class="role-pill admin" style="font-size: 0.7rem;">
                                            Terlambat
                                        </span>
                                    @else
                                        <span class="role-pill purple" style="background:#e0e7ff; color:#4338ca; font-size: 0.7rem;">
                                            Menunggu Nilai
                                        </span>
                                    @endif
                                </td>
                                <td style="font-size: 0.8rem; color: var(--medium);">
                                    @if($pengumpulan)
                                        {{ $pengumpulan->created_at->format('d/m/Y, H:i') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($pengumpulan && $pengumpulan->file_path)
                                        <a href="{{ route('guru.ecourse.pengumpulan.download', $pengumpulan) }}" class="btn-view-site" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="Unduh berkas siswa">
                                            📎 Unduh Berkas
                                        </a>
                                    @elseif($pengumpulan && $pengumpulan->catatan_siswa)
                                        <span style="font-size: 0.75rem; color: var(--medium);">Catatan Teks</span>
                                    @else
                                        <span style="font-size: 0.75rem; color: var(--light);">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($pengumpulan && $pengumpulan->nilai !== null)
                                        <div style="font-family: var(--font-heading); font-size: 1.15rem; font-weight: 800; color: #16a34a;">
                                            {{ $pengumpulan->nilai }} <span style="font-size: 0.75rem; color: var(--medium); font-weight: normal;">/ {{ $tugas->poin_maksimal }}</span>
                                        </div>
                                    @else
                                        <span style="color: var(--light); font-weight: 700;">-</span>
                                    @endif
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    @if($pengumpulan)
                                        <a href="{{ route('guru.ecourse.pengumpulan.show', $pengumpulan) }}" class="btn-submit" style="padding: 0.35rem 0.85rem; font-size: 0.75rem; text-decoration: none; background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
                                            {{ $pengumpulan->nilai !== null ? 'Perbarui Nilai' : 'Beri Nilai' }}
                                        </a>
                                    @else
                                        <span style="font-size: 0.75rem; color: var(--light); font-style: italic;">
                                            Menunggu kiriman
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
