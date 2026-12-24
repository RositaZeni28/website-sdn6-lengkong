@extends('layouts.dashboard')

@section('title', 'Kelola Materi Pembelajaran — E-Course Guru')

@section('content')
    {{-- Banner --}}
    <div class="dash-banner" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a10.99 10.99 0 011.665-2.6 1 1 0 011.442.27 1 1 0 01-.27 1.443 8.98 8.98 0 00-1.42 2.213L10 10.878l5.333-2.501a8.98 8.98 0 00-1.42-2.213 1 1 0 01-.27-1.443 1 1 0 011.442-.27 10.99 10.99 0 011.665 2.6l2.644-1.24a1 1 0 000-1.84l-7-3z" />
                </svg>
                Modul Pembelajaran Guru
            </span>
            <h1 class="banner-title">Kelola Materi Pembelajaran</h1>
            <p class="banner-sub">
                Unggah dokumen bahan ajar, presentasi, lembar kerja siswa, atau sematkan video edukasi digital untuk peserta didik di kelas binaan Anda.
            </p>
        </div>
        <div>
            <a href="{{ route('guru.ecourse.materi.create') }}" class="btn-submit" style="white-space:nowrap; text-decoration:none; background:#ffffff; color:#0369a1; font-weight:800;">
                + Tambah Materi Baru
            </a>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="dash-card">
        <form method="GET" action="{{ route('guru.ecourse.materi.index') }}">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 110px; gap: 1rem; align-items: end;">
                <div>
                    <label class="form-label" for="q">Pencarian Materi</label>
                    <input type="text" id="q" name="q" class="form-control" placeholder="Cari judul materi atau mapel..." value="{{ request('q') }}">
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

    {{-- Table Materi --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                Daftar Materi Pembelajaran ({{ $materiList->total() }})
            </h2>
            <a href="{{ route('guru.ecourse.index') }}" class="btn-view-site" style="font-size:0.8rem;">
                &larr; Beranda E-Course
            </a>
        </div>

        @if($materiList->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem; color: var(--medium);">
                <p style="font-size: 1.05rem; font-weight: 700; margin-bottom: 0.35rem;">Tidak ada materi pembelajaran ditemukan.</p>
                <p style="font-size: 0.875rem; margin-bottom: 1.25rem;">Klik tombol di bawah untuk membuat dan menerbitkan materi pertama Anda.</p>
                <a href="{{ route('guru.ecourse.materi.create') }}" class="btn-submit" style="text-decoration:none;">
                    + Tambah Materi Baru
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Kelas &amp; Mapel</th>
                            <th>Judul Materi</th>
                            <th>Tipe &amp; Berkas</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($materiList as $m)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: var(--dark);">{{ $m->kelas->nama_kelas }}</div>
                                    <div style="font-size: 0.775rem; color: var(--primary-dark); font-weight: 600;">{{ $m->mata_pelajaran }}</div>
                                </td>
                                <td>
                                    <a href="{{ route('guru.ecourse.materi.show', $m) }}" style="font-weight: 700; color: var(--dark); text-decoration: none;">
                                        {{ $m->judul }}
                                    </a>
                                    @if($m->deskripsi)
                                        <div style="font-size: 0.775rem; color: var(--medium); max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $m->deskripsi }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($m->file_path)
                                        <span class="role-pill guru" style="font-size:0.7rem;">📎 {{ strtoupper($m->tipe_file ?? 'BERKAS') }}</span>
                                    @elseif($m->tautan_eksternal)
                                        <span class="role-pill purple" style="font-size:0.7rem; background:#f3e8ff; color:#7c3aed;">🔗 Video/Web</span>
                                    @else
                                        <span class="role-pill" style="font-size:0.7rem; background:#f1f5f9; color:#475569;">Teks</span>
                                    @endif
                                </td>
                                <td>
                                    @if($m->status === 'publikasi')
                                        <span class="role-pill siswa" style="font-size:0.7rem;">Publik</span>
                                    @else
                                        <span class="role-pill admin" style="font-size:0.7rem;">Draft</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.8rem; color: var(--medium);">
                                    {{ $m->created_at->format('d/m/Y') }}
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <a href="{{ route('guru.ecourse.materi.show', $m) }}" class="btn-view-site" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="Lihat">
                                        Lihat
                                    </a>
                                    <a href="{{ route('guru.ecourse.materi.edit', $m) }}" class="btn-view-site" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="Edit">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('guru.ecourse.materi.destroy', $m) }}" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi ini?');">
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
                {{ $materiList->links('partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
