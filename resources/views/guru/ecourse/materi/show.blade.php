@extends('layouts.dashboard')

@section('title', $materi->judul . ' — E-Course Guru')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                {{ $materi->kelas->nama_kelas }} • {{ $materi->mata_pelajaran }}
            </span>
            <h1 class="banner-title">{{ $materi->judul }}</h1>
            <p class="banner-sub">
                Dibuat pada {{ $materi->created_at->format('d F Y, H:i') }} WIB • Status: {{ ucfirst($materi->status) }}
            </p>
        </div>
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
            <a href="{{ route('guru.ecourse.materi.edit', $materi) }}" class="btn-submit" style="background:#ffffff; color:#0369a1; text-decoration:none; font-weight:700;">
                Edit Materi
            </a>
            <a href="{{ route('guru.ecourse.materi.index') }}" class="btn-submit" style="background:rgba(255,255,255,0.2); color:#ffffff; border:1px solid rgba(255,255,255,0.4); text-decoration:none;">
                &larr; Daftar Materi
            </a>
        </div>
    </div>

    {{-- Detail Card --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                📖 Rincian Materi Pembelajaran
            </h2>
            <div>
                @if($materi->status === 'publikasi')
                    <span class="role-pill siswa">Publikasi (Aktif)</span>
                @else
                    <span class="role-pill admin">Draft</span>
                @endif
            </div>
        </div>

        <div style="margin-bottom: 1.5rem; line-height: 1.8; color: var(--dark); font-size: 0.95rem;">
            {!! nl2br(e($materi->deskripsi ?? 'Tidak ada uraian pengantar tambahan.')) !!}
        </div>

        {{-- Berkas Lampiran / Tautan --}}
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e8f0f8;">
            @if($materi->file_path)
                <div style="background: var(--bg-body); border: 1px solid #dce8f4; border-radius: var(--radius-md); padding: 1.25rem; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <div style="font-size: 0.75rem; color: var(--medium); font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem;">Berkas Terlampir</div>
                        <div style="font-family: var(--font-heading); font-weight: 700; color: var(--dark); font-size: 0.95rem;">
                            {{ $materi->nama_file_asli }}
                        </div>
                        <div style="font-size: 0.75rem; color: var(--medium);">
                            Format: {{ strtoupper($materi->tipe_file) }}
                            @if($materi->ukuran_file)
                                • {{ number_format($materi->ukuran_file / 1024, 1) }} KB
                            @endif
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('guru.ecourse.materi.download', $materi) }}" class="btn-submit" style="font-size:0.85rem; padding:0.5rem 1rem; text-decoration:none; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
                            Unduh Berkas
                        </a>
                    </div>
                </div>
            @endif

            @if($materi->tautan_eksternal)
                <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: var(--radius-md); padding: 1.25rem;">
                    <div style="font-size: 0.75rem; color: #7c3aed; font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem;">Tautan Sumber / Video Pembelajaran</div>
                    <div style="margin-bottom: 0.5rem; word-break: break-all;">
                        <a href="{{ $materi->tautan_eksternal }}" target="_blank" rel="noopener noreferrer" style="color:#7c3aed; font-weight:700; text-decoration:underline;">
                            {{ $materi->tautan_eksternal }}
                        </a>
                    </div>
                    <a href="{{ $materi->tautan_eksternal }}" target="_blank" rel="noopener noreferrer" class="btn-view-site" style="color:#7c3aed; border-color:#d8b4fe; font-size:0.8rem;">
                        Buka di Tab Baru &rarr;
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
