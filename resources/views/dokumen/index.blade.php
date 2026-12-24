@extends('layouts.dashboard')

@section('title', 'Arsip Dokumen')

@section('content')
    {{-- Banner Arsip --}}
    <div class="dash-banner">
        <div class="banner-content">
            <span class="banner-tag">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                    <path d="M2 3a1 1 0 011-1h10a1 1 0 011 1v1a1 1 0 01-1 1H3a1 1 0 01-1-1V3z" />
                    <path fill-rule="evenodd" d="M13 6H3v10a2 2 0 002 2h6a2 2 0 002-2V6zm-5 3a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 018 9zm3 0a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0111 9z" clip-rule="evenodd" />
                </svg>
                Pusat Arsip &amp; Dokumen Digital
            </span>
            <h1 class="banner-title">Arsip Dokumen SD Negeri 6 Lengkong</h1>
            <p class="banner-sub">
                Penyimpanan aman surat keputusan, perangkat kurikulum, regulasi dinas, dan dokumentasi akademik sekolah.
                @if($canManage)
                    <span style="display:block; margin-top:0.35rem; font-weight:600; color:#ffd88a;">★ Akses Penuh: Anda memiliki izin untuk melihat, mengunduh, mengunggah, mengedit, dan menghapus dokumen.</span>
                @else
                    <span style="display:block; margin-top:0.35rem; font-weight:600; color:#e0f2fe;">ℹ Akses Pendidik: Anda memiliki izin untuk melihat dan mengunduh seluruh arsip dokumen sekolah.</span>
                @endif
            </p>
        </div>

        @if($canManage)
            <div>
                <a href="{{ route('arsip.create') }}" class="btn-submit" style="white-space:nowrap; text-decoration:none; padding:0.75rem 1.25rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Unggah Dokumen Baru
                </a>
            </div>
        @endif
    </div>

    {{-- Filter & Search Card --}}
    <div class="dash-card">
        <form method="GET" action="{{ route('arsip.index') }}">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 120px; gap: 1rem; align-items: end;">
                <div>
                    <label class="form-label" for="q">Pencarian Kata Kunci</label>
                    <input 
                        type="text" 
                        id="q" 
                        name="q" 
                        class="form-control" 
                        style="padding-left: 1rem;" 
                        placeholder="Cari judul, nomor surat, deskripsi..."
                        value="{{ request('q') }}"
                    >
                </div>

                <div>
                    <label class="form-label" for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="form-control" style="padding-left: 1rem;">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }} ({{ $kat->dokumen_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label" for="tahun">Tahun Terbit</label>
                    <select id="tahun" name="tahun" class="form-control" style="padding-left: 1rem;">
                        <option value="">Semua Tahun</option>
                        @foreach ($tahunList as $thn)
                            <option value="{{ $thn }}" {{ request('tahun') == $thn ? 'selected' : '' }}>
                                {{ $thn }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-submit" style="width: 100%; padding: 0.75rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                        </svg>
                        Filter
                    </button>
                </div>
            </div>

            @if(request()->anyFilled(['q', 'kategori', 'tahun']))
                <div style="margin-top: 0.85rem;">
                    <a href="{{ route('arsip.index') }}" style="font-size: 0.825rem; color: var(--danger); text-decoration: none; font-weight: 600;">
                        ✕ Reset Filter Pencarian
                    </a>
                </div>
            @endif
        </form>
    </div>

    {{-- Daftar Dokumen --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--primary);">
                    <path d="M3 3.5A1.5 1.5 0 014.5 2h6.879a1.5 1.5 0 011.06.44l4.122 4.12A1.5 1.5 0 0117 7.622V16.5a1.5 1.5 0 01-1.5 1.5h-11A1.5 1.5 0 013 16.5v-13z" />
                </svg>
                Daftar Dokumen Tersimpan ({{ $dokumenList->total() }} Dokumen)
            </h2>
        </div>

        @if($dokumenList->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📂</div>
                <h3 style="font-family: var(--font-heading); color: var(--dark); font-size: 1.15rem;">Belum ada dokumen yang ditemukan</h3>
                <p style="color: var(--medium); font-size: 0.875rem; max-width: 450px; margin: 0 auto 1.5rem;">
                    Silakan gunakan kata kunci lain atau unggah dokumen pertama ke dalam sistem arsip sekolah.
                </p>
                @if($canManage)
                    <a href="{{ route('arsip.create') }}" class="btn-submit" style="display:inline-flex; width:auto; text-decoration:none;">
                        + Unggah Dokumen Sekarang
                    </a>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th style="width: 320px;">Judul &amp; Informasi Dokumen</th>
                            <th>Kategori</th>
                            <th>Nomor Surat / Dokumen</th>
                            <th>Tahun</th>
                            <th>Pengunggah</th>
                            <th>Ukuran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dokumenList as $doc)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: var(--dark); margin-bottom: 0.2rem;">
                                        <a href="{{ route('arsip.show', $doc) }}" style="color: var(--dark); text-decoration: none;">
                                            {{ $doc->judul }}
                                        </a>
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--medium); display: flex; align-items: center; gap: 0.4rem;">
                                        <span class="role-pill {{ $doc->badge_class }}" style="font-size: 0.65rem; padding: 0.15rem 0.45rem;">
                                            {{ strtoupper($doc->tipe_file) }}
                                        </span>
                                        <span>{{ $doc->nama_file_asli }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-size: 0.8rem; font-weight: 600; color: var(--primary-dark); background: var(--primary-pale); padding: 0.25rem 0.5rem; border-radius: 0.4rem;">
                                        {{ $doc->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td>
                                    <code style="font-size: 0.8rem;">{{ $doc->nomor_dokumen ?: '-' }}</code>
                                </td>
                                <td>
                                    <strong>{{ $doc->tahun_dokumen ?: '-' }}</strong>
                                </td>
                                <td>
                                    <span style="font-size: 0.8rem; color: var(--dark-medium);">{{ $doc->user->nama ?? 'Sistem' }}</span>
                                </td>
                                <td>
                                    <span style="font-size: 0.8rem; color: var(--medium);">{{ $doc->formatted_size }}</span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.4rem; flex-wrap: nowrap;">
                                        {{-- Tombol Lihat (Semua role yang berhak) --}}
                                        <a href="{{ route('arsip.show', $doc) }}" class="btn-view-site" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="Lihat detail">
                                            Lihat
                                        </a>

                                        {{-- Tombol Unduh (Semua role yang berhak) --}}
                                        <a href="{{ route('arsip.download', $doc) }}" class="btn-view-site" style="padding: 0.35rem 0.6rem; font-size: 0.75rem; background: #e0f2fe; color: #0284c7; border-color: #bae6fd;" title="Unduh berkas">
                                            Unduh
                                        </a>

                                        {{-- Tombol Edit & Hapus (Hanya Admin & Kepala Sekolah) --}}
                                        @if($canManage)
                                            <a href="{{ route('arsip.edit', $doc) }}" class="btn-view-site" style="padding: 0.35rem 0.6rem; font-size: 0.75rem; color: #d97706; border-color: #fde68a;" title="Edit dokumen">
                                                Edit
                                            </a>

                                            <form method="POST" action="{{ route('arsip.destroy', $doc) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini dari arsip? Berkas fisik juga akan dihapus.');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-logout" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="Hapus dokumen">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination Links --}}
            <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid #edf2f7;">
                {{ $dokumenList->links('partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
