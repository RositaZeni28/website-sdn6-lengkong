@extends('layouts.app')

@section('title', 'Galeri & Dokumentasi Kegiatan – SD Negeri 6 Lengkong')
@section('meta_description', 'Dokumentasi foto kegiatan pembelajaran, pembiasaan karakter, ekstrakurikuler, dan prestasi siswa-siswi SD Negeri 6 Lengkong.')

@section('content')
{{-- Hero Header --}}
<section class="dokumentasi-detail-hero" style="padding: 7rem var(--container-px) 4rem; text-align: center;">
    <div class="container" style="max-width: 800px; margin: 0 auto;">
        <span class="section-badge" style="background: rgba(255, 255, 255, 0.15); color: #ffffff; border-color: rgba(255, 255, 255, 0.25);">
            📸 Galeri Resmi Sekolah
        </span>
        <h1 style="font-size: clamp(2rem, 4vw, 2.75rem); font-weight: 800; margin: 0.5rem 0 1rem; color: #ffffff;">
            Dokumentasi &amp; Kegiatan Sekolah
        </h1>
        <p style="font-size: 1.05rem; opacity: 0.9; line-height: 1.6; color: #e2e8f0; margin: 0 auto;">
            Merekam jejak langkah, prestasi, pembiasaan positif, dan keceriaan peserta didik SD Negeri 6 Lengkong dalam mewujudkan generasi SITEKI APIK.
        </p>
    </div>
</section>

{{-- Content Section --}}
<section class="section" style="background: var(--bg-light); padding: 3.5rem var(--container-px) 5rem;">
    <div class="container">
        {{-- Search & Filter Bar --}}
        <div style="background: white; border-radius: var(--radius-lg); padding: 1.5rem 2rem; box-shadow: 0 4px 20px rgba(18, 78, 138, 0.06); border: 1px solid var(--pale); margin-bottom: 2.5rem;">
            <form method="GET" action="{{ route('dokumentasi.index') }}">
                <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; justify-content: space-between;">
                    {{-- Search Input --}}
                    <div style="flex: 1; min-width: 260px; position: relative;">
                        <input 
                            type="text" 
                            name="q" 
                            value="{{ request('q') }}" 
                            placeholder="Cari dokumentasi atau kegiatan..." 
                            style="width: 100%; padding: 0.75rem 1rem 0.75rem 2.6rem; border: 1.5px solid var(--pale); border-radius: var(--radius-md); font-family: var(--font-body); font-size: 0.95rem; outline: none; transition: var(--transition);"
                            onfocus="this.style.borderColor='var(--primary)'" 
                            onblur="this.style.borderColor='var(--pale)'"
                        >
                        <span style="position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%); color: var(--light); font-size: 1.1rem;">
                            🔍
                        </span>
                    </div>

                    {{-- Category Select --}}
                    <div style="min-width: 180px;">
                        <select 
                            name="kategori" 
                            onchange="this.form.submit()" 
                            style="width: 100%; padding: 0.75rem 1rem; border: 1.5px solid var(--pale); border-radius: var(--radius-md); font-family: var(--font-heading); font-size: 0.9rem; font-weight: 600; color: var(--dark); background: white; outline: none; cursor: pointer;"
                        >
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoriList as $kat)
                                <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>
                                    {{ $kat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" style="padding: 0.75rem 1.5rem; background: var(--primary); color: white; border: none; border-radius: var(--radius-md); font-family: var(--font-heading); font-weight: 700; cursor: pointer; transition: var(--transition); display: inline-flex; align-items: center; gap: 0.4rem;">
                        Filter
                    </button>

                    @if(request()->anyFilled(['q', 'kategori']))
                        <a href="{{ route('dokumentasi.index') }}" style="color: var(--danger); font-size: 0.85rem; font-weight: 700; text-decoration: none; padding: 0.5rem 0.75rem;">
                            ✕ Hapus Filter
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Grid Galeri Dokumentasi --}}
        @if($dokumentasiList->count() > 0)
            <div class="dokumentasi-grid">
                @foreach ($dokumentasiList as $item)
                    <article class="dokumentasi-card">
                        <div class="dokumentasi-img-wrap">
                            <span class="dokumentasi-badge-cat {{ $item->badge_class }}">
                                {{ $item->kategori }}
                            </span>
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy">
                        </div>

                        <div class="dokumentasi-body">
                            <div class="dokumentasi-meta">
                                <span class="dokumentasi-date">
                                    📅 {{ $item->formatted_tanggal }}
                                </span>
                                <span>
                                    👁️ {{ $item->views_count }} tayangan
                                </span>
                            </div>

                            <h3 class="dokumentasi-title">
                                <a href="{{ route('dokumentasi.show', $item->slug) }}">
                                    {{ $item->judul }}
                                </a>
                            </h3>

                            <p class="dokumentasi-excerpt">
                                {{ $item->ringkasan_text }}
                            </p>

                            <div class="dokumentasi-footer">
                                <span style="font-size: 0.75rem; color: var(--light); font-weight: 600;">
                                    SDN 6 Lengkong
                                </span>
                                <a href="{{ route('dokumentasi.show', $item->slug) }}" class="dokumentasi-readmore">
                                    <span>Lihat Dokumentasi</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div style="margin-top: 3rem;">
                {{ $dokumentasiList->links('partials.pagination') }}
            </div>
        @else
            {{-- Empty State Bersih & Elegan --}}
            <div style="background: white; border: 2px dashed var(--pale); border-radius: var(--radius-lg); padding: 4.5rem 2rem; text-align: center; max-width: 680px; margin: 2rem auto;">
                <div style="font-size: 3.5rem; margin-bottom: 1rem;">📷</div>
                <h3 style="font-family: var(--font-heading); color: var(--dark); font-size: 1.35rem; margin-bottom: 0.5rem; font-weight: 700;">
                    @if(request()->anyFilled(['q', 'kategori']))
                        Dokumentasi Tidak Ditemukan
                    @else
                        Dokumentasi Resmi Sedang Dipersiapkan
                    @endif
                </h3>
                <p style="color: var(--medium); font-size: 0.95rem; line-height: 1.6; margin: 0 auto; max-width: 480px;">
                    @if(request()->anyFilled(['q', 'kategori']))
                        Tidak ada dokumentasi yang cocok dengan kata kunci atau filter pencarian Anda. Silakan coba kata kunci lain.
                    @else
                        Dokumentasi foto kegiatan sekolah, pembelajaran, dan prestasi siswa sedang dalam proses verifikasi berkas resmi dan akan segera kami perbarui.
                    @endif
                </p>
                @if(request()->anyFilled(['q', 'kategori']))
                    <div style="margin-top: 1.5rem;">
                        <a href="{{ route('dokumentasi.index') }}" style="display: inline-block; background: var(--primary-pale); color: var(--primary); padding: 0.5rem 1.25rem; border-radius: 20px; font-weight: 700; font-size: 0.85rem; text-decoration: none;">
                            Tampilkan Semua Dokumentasi
                        </a>
                    </div>
                @else
                    <div style="margin-top: 1.5rem;">
                        <span style="display: inline-block; font-size: 0.8rem; background: var(--bg-light); color: var(--primary); padding: 0.4rem 1rem; border-radius: 20px; font-weight: 600;">
                            ℹ️ Seluruh dokumentasi publik diverifikasi secara resmi
                        </span>
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection
