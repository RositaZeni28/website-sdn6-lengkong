@extends('layouts.dashboard')

@section('title', 'Manajemen Dokumentasi Sekolah')

@section('content')
    {{-- Banner Dokumentasi --}}
    <div class="dash-banner" style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #0284c7 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.25);">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                    <path fill-rule="evenodd" d="M1 5.25A2.25 2.25 0 013.25 3h13.5A2.25 2.25 0 0119 5.25v9.5A2.25 2.25 0 0116.75 17H3.25A2.25 2.25 0 011 14.75v-9.5zm1.5 5.81v3.69c0 .414.336.75.75.75h13.5a.75.75 0 00.75-.75v-3.69l-5.28-4.399a.75.75 0 00-.96 0L8.5 8.924l-2.28-1.9a.75.75 0 00-.96 0L2.5 11.06z" clip-rule="evenodd" />
                </svg>
                Galeri &amp; Kegiatan Publik
            </span>
            <h1 class="banner-title">Manajemen Dokumentasi Sekolah</h1>
            <p class="banner-sub">
                Kelola foto kegiatan, prestasi, upacara, dan dokumentasi akademik untuk ditampilkan pada Company Profile publik SD Negeri 6 Lengkong.
                <span style="display:block; margin-top:0.35rem; font-weight:600; color:#dcfce7;">
                    🛡️ Akses Terbatas: Hanya Administrator yang berwenang mempublikasikan atau mengubah dokumentasi.
                </span>
            </p>
        </div>

        <div>
            <a href="{{ route('admin.dokumentasi.create') }}" class="btn-submit" style="white-space:nowrap; text-decoration:none; padding:0.75rem 1.35rem; background: #16a34a; box-shadow: 0 4px 14px rgba(22, 163, 74, 0.35);">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                + Tambah Dokumentasi
            </a>
        </div>
    </div>

    {{-- Stats Mini Bar --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
        <div class="dash-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                📸
            </div>
            <div>
                <span style="font-size: 0.8rem; color: var(--medium); font-weight: 600; text-transform: uppercase;">Total Dokumentasi</span>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--dark); line-height: 1.2;">{{ $totalDokumentasi }}</h3>
            </div>
        </div>

        <div class="dash-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                🌐
            </div>
            <div>
                <span style="font-size: 0.8rem; color: var(--medium); font-weight: 600; text-transform: uppercase;">Dipublikasikan</span>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #16a34a; line-height: 1.2;">{{ $totalPublished }}</h3>
            </div>
        </div>

        <div class="dash-card" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                📝
            </div>
            <div>
                <span style="font-size: 0.8rem; color: var(--medium); font-weight: 600; text-transform: uppercase;">Status Draft</span>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #d97706; line-height: 1.2;">{{ $totalDraft }}</h3>
            </div>
        </div>
    </div>

    {{-- Filter & Search Card --}}
    <div class="dash-card">
        <form method="GET" action="{{ route('admin.dokumentasi.index') }}">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)) 120px; gap: 1rem; align-items: end;">
                <div>
                    <label class="form-label" for="q">Pencarian Judul / Narasi</label>
                    <input 
                        type="text" 
                        id="q" 
                        name="q" 
                        class="form-control" 
                        style="padding-left: 1rem;" 
                        placeholder="Ketik judul, kegiatan, atau cuplikan..."
                        value="{{ request('q') }}"
                    >
                </div>

                <div>
                    <label class="form-label" for="status">Status Publikasi</label>
                    <select id="status" name="status" class="form-control" style="padding-left: 1rem;">
                        <option value="">Semua Status</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Dipublikasikan (Publik)</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft (Disembunyikan)</option>
                    </select>
                </div>

                <div>
                    <label class="form-label" for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="form-control" style="padding-left: 1rem;">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>
                                {{ $kat }}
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

            @if(request()->anyFilled(['q', 'status', 'kategori']))
                <div style="margin-top: 1rem; padding-top: 0.75rem; border-top: 1px dashed #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 0.85rem; color: var(--medium);">
                        Menampilkan hasil filter: 
                        @if(request('q')) <strong>"{{ request('q') }}"</strong> @endif
                        @if(request('status')) <span class="role-pill {{ request('status') === 'published' ? 'guru' : 'siswa' }}" style="font-size: 0.75rem;">{{ ucfirst(request('status')) }}</span> @endif
                        @if(request('kategori')) <span style="font-weight: 600;">[{{ request('kategori') }}]</span> @endif
                    </span>
                    <a href="{{ route('admin.dokumentasi.index') }}" style="font-size: 0.85rem; color: var(--danger); text-decoration: none; font-weight: 600;">
                        ✕ Reset Filter
                    </a>
                </div>
            @endif
        </form>
    </div>

    {{-- Daftar Dokumentasi Tabel & Galeri Mini --}}
    <div class="dash-card">
        <div class="card-header-dash" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem; margin-bottom: 1.25rem;">
            <h2 class="card-title-dash" style="margin:0;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--primary);">
                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
                </svg>
                Daftar Dokumentasi Resmi ({{ $dokumentasiList->total() }} Data)
            </h2>
            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <a href="{{ route('dokumentasi.index') }}" target="_blank" class="btn-dash btn-dash-outline" style="font-size: 0.85rem;" title="Lihat tampilan publik di tab baru">
                    🌐 Pratinjau Publik &rarr;
                </a>
            </div>
        </div>

        @if($dokumentasiList->count() > 0)
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Foto</th>
                            <th>Judul &amp; Ringkasan</th>
                            <th style="width: 140px;">Kategori</th>
                            <th style="width: 140px;">Tgl Kegiatan</th>
                            <th style="width: 130px;">Status</th>
                            <th style="width: 80px; text-align: center;">Tayangan</th>
                            <th style="width: 220px; text-align: center;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dokumentasiList as $item)
                            <tr>
                                <td>
                                    <div style="width: 58px; height: 58px; border-radius: 8px; overflow: hidden; background: #e2e8f0; border: 1px solid #cbd5e1; box-shadow: 0 2px 4px rgba(0,0,0,0.06);">
                                        <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                </td>
                                <td>
                                    <strong style="display: block; font-size: 0.95rem; color: var(--dark); line-height: 1.3; margin-bottom: 0.25rem;">
                                        <a href="{{ route('admin.dokumentasi.show', $item->id_dokumentasi) }}" style="color: var(--dark); text-decoration: none;">
                                            {{ $item->judul }}
                                        </a>
                                    </strong>
                                    <p style="font-size: 0.82rem; color: var(--medium); margin: 0; line-height: 1.4;">
                                        {{ Str::limit($item->ringkasan_text, 80) }}
                                    </p>
                                    <span style="font-size: 0.72rem; color: var(--light);">
                                        Slug: <code>{{ $item->slug }}</code>
                                    </span>
                                </td>
                                <td>
                                    <span class="role-pill {{ $item->kategori === 'Prestasi' ? 'role-kepala_sekolah' : 'role-guru' }}" style="font-size: 0.75rem;">
                                        {{ $item->kategori }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--dark-medium); display: block;">
                                        {{ $item->formatted_tanggal }}
                                    </span>
                                    <span style="font-size: 0.72rem; color: var(--light);">
                                        Oleh: {{ $item->user->nama ?? 'Admin' }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->status === 'published')
                                        <span style="display: inline-flex; align-items: center; gap: 0.35rem; background: #dcfce7; color: #15803d; padding: 0.3rem 0.65rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700;">
                                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #15803d;"></span>
                                            Dipublikasikan
                                        </span>
                                    @else
                                        <span style="display: inline-flex; align-items: center; gap: 0.35rem; background: #fef3c7; color: #b45309; padding: 0.3rem 0.65rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700;">
                                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #b45309;"></span>
                                            Draft (Tertutup)
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-size: 0.85rem; font-weight: 700; color: var(--medium);">
                                        👁️ {{ $item->views_count }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.4rem; justify-content: center; align-items: center; flex-wrap: wrap;">
                                        {{-- Toggle Status Publish/Draft --}}
                                        <form method="POST" action="{{ route('admin.dokumentasi.toggle-status', $item->id_dokumentasi) }}" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                class="btn-dash {{ $item->status === 'published' ? 'btn-dash-outline' : 'btn-dash-primary' }}" 
                                                style="padding: 0.35rem 0.65rem; font-size: 0.75rem;" 
                                                title="{{ $item->status === 'published' ? 'Ubah menjadi Draft' : 'Publikasikan ke Website' }}">
                                                {{ $item->status === 'published' ? 'Jadikan Draft' : 'Publikasikan' }}
                                            </button>
                                        </form>

                                        {{-- Detail Link --}}
                                        <a href="{{ route('admin.dokumentasi.show', $item->id_dokumentasi) }}" 
                                           class="btn-dash btn-dash-outline" 
                                           style="padding: 0.35rem 0.65rem; font-size: 0.75rem;" 
                                           title="Lihat Detail">
                                            Detail
                                        </a>

                                        {{-- Edit Link --}}
                                        <a href="{{ route('admin.dokumentasi.edit', $item->id_dokumentasi) }}" 
                                           class="btn-dash btn-dash-outline" 
                                           style="padding: 0.35rem 0.65rem; font-size: 0.75rem; color: #0284c7; border-color: #bae6fd;" 
                                           title="Edit Dokumentasi">
                                            Edit
                                        </a>

                                        {{-- Hapus Form --}}
                                        <form method="POST" action="{{ route('admin.dokumentasi.destroy', $item->id_dokumentasi) }}" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumentasi \'{{ addslashes($item->judul) }}\'? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-dash" 
                                                    style="padding: 0.35rem 0.65rem; font-size: 0.75rem; background: #fee2e2; color: #dc2626; border: 1px solid #fecaca;" 
                                                    title="Hapus Dokumentasi">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1.5rem;">
                {{ $dokumentasiList->links('partials.pagination') }}
            </div>
        @else
            {{-- Empty State Bersih & Informatif --}}
            <div style="padding: 4rem 2rem; text-align: center; border: 2px dashed #e2e8f0; border-radius: var(--radius-lg); background: #fafafa; margin: 1rem 0;">
                <div style="font-size: 3.5rem; margin-bottom: 1rem;">📷</div>
                <h3 style="font-family: var(--font-heading); color: var(--dark); font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">
                    Belum Ada Dokumentasi Sekolah
                </h3>
                <p style="color: var(--medium); font-size: 0.92rem; max-width: 480px; margin: 0 auto 1.5rem auto;">
                    Mulai abadikan momen penting, kegiatan belajar mengajar, prestasi murid, dan upacara di SD Negeri 6 Lengkong.
                </p>
                <a href="{{ route('admin.dokumentasi.create') }}" class="btn-submit" style="display: inline-flex; width: auto; padding: 0.75rem 1.5rem; text-decoration: none;">
                    + Unggah Dokumentasi Pertama
                </a>
            </div>
        @endif
    </div>
@endsection
