@extends('layouts.app')

@section('title', $dokumentasi->judul . ' – SD Negeri 6 Lengkong')
@section('meta_description', Str::limit(strip_tags($dokumentasi->ringkasan_text), 150))

@section('content')
{{-- Hero Header --}}
<section class="dokumentasi-detail-hero">
    <div class="container" style="max-width: 900px; margin: 0 auto; text-align: center;">
        {{-- Breadcrumbs --}}
        <nav aria-label="Breadcrumb" style="margin-bottom: 1.25rem;">
            <ol style="display: inline-flex; gap: 0.5rem; align-items: center; font-size: 0.85rem; color: rgba(255, 255, 255, 0.7); list-style: none; padding: 0; margin: 0;">
                <li><a href="{{ route('home') }}" style="color: #ffffff; text-decoration: underline;">Beranda</a></li>
                <li><span>&rsaquo;</span></li>
                <li><a href="{{ route('dokumentasi.index') }}" style="color: #ffffff; text-decoration: underline;">Dokumentasi</a></li>
                <li><span>&rsaquo;</span></li>
                <li style="color: rgba(255, 255, 255, 0.9); font-weight: 600;">Detail</li>
            </ol>
        </nav>

        <div style="display: flex; gap: 0.5rem; justify-content: center; align-items: center; margin-bottom: 1rem;">
            <span class="dokumentasi-badge-cat {{ $dokumentasi->badge_class }}" style="position: static; box-shadow: none;">
                {{ $dokumentasi->kategori }}
            </span>
            <span style="font-size: 0.85rem; color: rgba(255,255,255,0.85); font-weight: 600;">
                📅 {{ $dokumentasi->formatted_tanggal }}
            </span>
        </div>

        <h1 style="font-size: clamp(1.75rem, 3.5vw, 2.5rem); font-weight: 800; color: #ffffff; line-height: 1.3; margin-bottom: 1rem;">
            {{ $dokumentasi->judul }}
        </h1>

        <div style="font-size: 0.85rem; color: rgba(255, 255, 255, 0.75); display: flex; justify-content: center; gap: 1.5rem;">
            <span>🏛️ SD Negeri 6 Lengkong</span>
            <span>👁️ {{ $dokumentasi->views_count }} Kali Dilihat</span>
        </div>
    </div>
</section>

{{-- Detail Wrapper --}}
<section style="background: var(--bg-light); padding: 0 var(--container-px) 5rem;">
    <div class="container" style="max-width: 960px;">
        <article class="dokumentasi-detail-wrap">
            {{-- Foto Utama & Caption --}}
            <div class="dokumentasi-main-img-box">
                <img src="{{ $dokumentasi->gambar_url }}" alt="{{ $dokumentasi->judul }}">
                @if(!empty($dokumentasi->caption_gambar))
                    <div class="dokumentasi-caption">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16" style="flex-shrink:0; color: var(--primary);">
                            <path fill-rule="evenodd" d="M1 5.25A2.25 2.25 0 013.25 3h13.5A2.25 2.25 0 0119 5.25v9.5A2.25 2.25 0 0116.75 17H3.25A2.25 2.25 0 011 14.75v-9.5zm1.5 5.81v3.69c0 .414.336.75.75.75h13.5a.75.75 0 00.75-.75v-3.69l-5.28-4.399a.75.75 0 00-.96 0L8.5 8.924l-2.28-1.9a.75.75 0 00-.96 0L2.5 11.06z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $dokumentasi->caption_gambar }}</span>
                    </div>
                @endif
            </div>

            {{-- Ringkasan Highlight --}}
            @if(!empty($dokumentasi->ringkasan))
                <div style="background: var(--primary-pale); border-left: 4px solid var(--primary); padding: 1.25rem 1.5rem; border-radius: 0 var(--radius-md) var(--radius-md) 0; margin-bottom: 2rem;">
                    <p style="font-size: 1.05rem; font-weight: 600; color: var(--primary-dark); line-height: 1.6; margin: 0;">
                        {{ $dokumentasi->ringkasan }}
                    </p>
                </div>
            @endif

            {{-- Narasi / Isi Cerita Dokumentasi --}}
            <div class="dokumentasi-content-body">
                {!! nl2br(e($dokumentasi->deskripsi)) !!}
            </div>

            {{-- Share & Back Navigation --}}
            <div style="margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--pale); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <a href="{{ route('dokumentasi.index') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; color: var(--primary); font-family: var(--font-heading); font-weight: 700; text-decoration: none; font-size: 0.95rem;">
                    &larr; Kembali ke Semua Dokumentasi
                </a>
                <span style="font-size: 0.85rem; color: var(--light);">
                    Publikasi Resmi • TA 2026/2027
                </span>
            </div>
        </article>

        {{-- Dokumentasi Terkait --}}
        @if($terkait->count() > 0)
            <div style="margin-top: 3.5rem;">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <span class="section-badge">Lihat Lainnya</span>
                    <h3 style="font-family: var(--font-heading); font-size: 1.5rem; font-weight: 800; color: var(--dark); margin: 0.25rem 0 0;">
                        Dokumentasi Kegiatan Lainnya
                    </h3>
                </div>

                <div class="dokumentasi-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                    @foreach ($terkait as $item)
                        <article class="dokumentasi-card">
                            <div class="dokumentasi-img-wrap" style="height: 180px;">
                                <span class="dokumentasi-badge-cat {{ $item->badge_class }}">
                                    {{ $item->kategori }}
                                </span>
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy">
                            </div>
                            <div class="dokumentasi-body" style="padding: 1.25rem;">
                                <span style="font-size: 0.78rem; color: var(--medium); margin-bottom: 0.4rem; display: block;">
                                    📅 {{ $item->formatted_tanggal }}
                                </span>
                                <h4 style="font-family: var(--font-heading); font-size: 1rem; font-weight: 800; margin-bottom: 0.5rem; line-height: 1.35;">
                                    <a href="{{ route('dokumentasi.show', $item->slug) }}" style="color: var(--dark); text-decoration: none;">
                                        {{ $item->judul }}
                                    </a>
                                </h4>
                                <a href="{{ route('dokumentasi.show', $item->slug) }}" class="dokumentasi-readmore" style="margin-top: auto; font-size: 0.82rem;">
                                    Baca Selengkapnya &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
