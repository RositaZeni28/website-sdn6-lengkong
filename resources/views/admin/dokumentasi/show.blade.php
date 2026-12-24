@extends('layouts.dashboard')

@section('title', 'Detail Dokumentasi — ' . $dokumentasi->judul)

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <a href="{{ route('admin.dokumentasi.index') }}" style="display: inline-flex; align-items: center; gap: 0.4rem; color: var(--primary); text-decoration: none; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">
                &larr; Kembali ke Daftar Dokumentasi
            </a>
            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <h1 style="font-family: var(--font-heading); font-size: 1.6rem; font-weight: 800; color: var(--dark); margin: 0;">
                    {{ $dokumentasi->judul }}
                </h1>
                <span class="role-pill {{ $dokumentasi->kategori === 'Prestasi' ? 'role-kepala_sekolah' : 'role-guru' }}">
                    {{ $dokumentasi->kategori }}
                </span>
                @if($dokumentasi->status === 'published')
                    <span style="display: inline-flex; align-items: center; gap: 0.35rem; background: #dcfce7; color: #15803d; padding: 0.3rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #15803d;"></span>
                        Dipublikasikan
                    </span>
                @else
                    <span style="display: inline-flex; align-items: center; gap: 0.35rem; background: #fef3c7; color: #b45309; padding: 0.3rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #b45309;"></span>
                        Draft (Disembunyikan dari Publik)
                    </span>
                @endif
            </div>
        </div>

        <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
            {{-- Quick Toggle Status --}}
            <form method="POST" action="{{ route('admin.dokumentasi.toggle-status', $dokumentasi->id_dokumentasi) }}" style="display: inline;">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-dash {{ $dokumentasi->status === 'published' ? 'btn-dash-outline' : 'btn-dash-primary' }}" style="padding: 0.55rem 1rem;">
                    {{ $dokumentasi->status === 'published' ? 'Sembunyikan ke Draft' : 'Publikasikan ke Publik' }}
                </button>
            </form>

            @if($dokumentasi->status === 'published')
                <a href="{{ route('dokumentasi.show', $dokumentasi->slug) }}" target="_blank" class="btn-view-site" style="padding: 0.55rem 1rem;">
                    🌐 Lihat di Website &rarr;
                </a>
            @endif

            <a href="{{ route('admin.dokumentasi.edit', $dokumentasi->id_dokumentasi) }}" class="btn-dash btn-dash-primary" style="padding: 0.55rem 1rem;">
                ✏️ Edit
            </a>

            <form method="POST" action="{{ route('admin.dokumentasi.destroy', $dokumentasi->id_dokumentasi) }}" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumentasi ini? Berkas foto fisik akan dibersihkan secara aman jika tidak digunakan dokumentasi lain.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-logout" style="padding: 0.55rem 1rem;">
                    🗑️ Hapus
                </button>
            </form>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; align-items: start;">
        {{-- Konten Utama: Foto & Deskripsi --}}
        <div class="dash-card">
            {{-- Foto Utama --}}
            <div style="border-radius: var(--radius-md); overflow: hidden; background: #0f172a; margin-bottom: 1.5rem; box-shadow: var(--shadow-card);">
                <img src="{{ $dokumentasi->gambar_url }}" alt="{{ $dokumentasi->judul }}" style="width: 100%; max-height: 480px; object-fit: contain; display: block; margin: 0 auto;">
                @if(!empty($dokumentasi->caption_gambar))
                    <div style="background: rgba(15, 23, 42, 0.95); color: #cbd5e1; padding: 0.75rem 1.25rem; font-size: 0.85rem; font-style: italic; border-top: 1px solid rgba(255,255,255,0.1);">
                        📸 {{ $dokumentasi->caption_gambar }}
                    </div>
                @endif
            </div>

            {{-- Ringkasan --}}
            @if(!empty($dokumentasi->ringkasan))
                <div style="background: #f8fafc; border-left: 4px solid var(--primary); padding: 1rem 1.25rem; border-radius: 0 var(--radius-md) var(--radius-md) 0; margin-bottom: 1.5rem;">
                    <strong style="display: block; font-size: 0.82rem; color: var(--primary); text-transform: uppercase; margin-bottom: 0.25rem;">
                        Ringkasan Cuplikan:
                    </strong>
                    <p style="font-size: 0.95rem; color: var(--dark); line-height: 1.6; margin: 0;">
                        {{ $dokumentasi->ringkasan }}
                    </p>
                </div>
            @endif

            {{-- Deskripsi Narasi Lengkap --}}
            <div>
                <h3 style="font-family: var(--font-heading); font-size: 1.15rem; font-weight: 700; color: var(--dark); margin-bottom: 0.75rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e2e8f0;">
                    Narasi &amp; Deskripsi Kegiatan
                </h3>
                <div style="font-size: 0.95rem; line-height: 1.8; color: var(--dark-medium); white-space: pre-line;">
                    {{ $dokumentasi->deskripsi }}
                </div>
            </div>
        </div>

        {{-- Sidebar: Metadata & Info Teknis --}}
        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div class="dash-card">
                <h3 class="card-title-dash" style="font-size: 1rem; margin-bottom: 1rem;">
                    📌 Informasi Metadata
                </h3>
                <div style="display: flex; flex-direction: column; gap: 0.85rem; font-size: 0.875rem;">
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed #e2e8f0; padding-bottom: 0.5rem;">
                        <span style="color: var(--medium);">ID Dokumentasi</span>
                        <strong style="color: var(--dark);">#{{ $dokumentasi->id_dokumentasi }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed #e2e8f0; padding-bottom: 0.5rem;">
                        <span style="color: var(--medium);">Tanggal Kegiatan</span>
                        <strong style="color: var(--dark);">{{ $dokumentasi->formatted_tanggal }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed #e2e8f0; padding-bottom: 0.5rem;">
                        <span style="color: var(--medium);">Diunggah Oleh</span>
                        <strong style="color: var(--dark);">{{ $dokumentasi->user->nama ?? 'Administrator' }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed #e2e8f0; padding-bottom: 0.5rem;">
                        <span style="color: var(--medium);">Jumlah Pembaca</span>
                        <strong style="color: var(--primary);">{{ $dokumentasi->views_count }} kali dilihat</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed #e2e8f0; padding-bottom: 0.5rem;">
                        <span style="color: var(--medium);">Tanggal Buat</span>
                        <span style="color: var(--dark);">{{ $dokumentasi->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed #e2e8f0; padding-bottom: 0.5rem;">
                        <span style="color: var(--medium);">Terakhir Diperbarui</span>
                        <span style="color: var(--dark);">{{ $dokumentasi->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            {{-- Keamanan Berkas & Storage --}}
            <div class="dash-card" style="background: #f8fafc;">
                <h3 class="card-title-dash" style="font-size: 0.95rem; margin-bottom: 0.75rem; color: #1e40af;">
                    🛡️ Pengelolaan Storage &amp; Keamanan
                </h3>
                <div style="font-size: 0.8rem; color: var(--medium); line-height: 1.6;">
                    <p style="margin-bottom: 0.5rem;">
                        <strong>Path Storage:</strong><br>
                        <code>storage/app/public/{{ $dokumentasi->gambar }}</code>
                    </p>
                    <p style="margin-bottom: 0.5rem;">
                        <strong>URL Publik:</strong><br>
                        <a href="{{ $dokumentasi->gambar_url }}" target="_blank" style="color: var(--primary); word-break: break-all;">
                            {{ $dokumentasi->gambar_url }}
                        </a>
                    </p>
                    <p style="margin: 0; color: #15803d; font-weight: 600;">
                        ✓ Dilindungi fitur safe-deletion. Berkas tidak akan terhapus jika masih dirujuk dokumentasi lain.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
