@extends('layouts.dashboard')

@section('title', $materi->judul . ' — E-Course Siswa')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                {{ $materi->mata_pelajaran }}
            </span>
            <h1 class="banner-title">{{ $materi->judul }}</h1>
            <p class="banner-sub">
                Pendidik: {{ $materi->guru->nama_guru ?? 'Guru Kelas' }} • Dipublikasikan: {{ $materi->created_at->format('d F Y') }}
            </p>
        </div>
        <div>
            <a href="{{ route('siswa.ecourse.materi.index') }}" class="btn-submit" style="background:#ffffff; color:#15803d; text-decoration:none; font-weight:700;">
                &larr; Daftar Materi
            </a>
        </div>
    </div>

    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                📖 Isi &amp; Panduan Belajar
            </h2>
            <span class="role-pill guru">{{ $materi->mata_pelajaran }}</span>
        </div>

        <div style="font-size: 1rem; line-height: 1.85; color: var(--dark); margin-bottom: 2rem;">
            {!! nl2br(e($materi->deskripsi ?? 'Tidak ada uraian pengantar tambahan.')) !!}
        </div>

        {{-- Unduh Berkas / Tautan Video --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem; padding-top: 1.5rem; border-top: 1px solid #e8f0f8;">
            @if($materi->file_path)
                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-md); padding: 1.25rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
                    <div>
                        <div style="font-size: 0.75rem; color: #166534; font-weight: 700; text-transform: uppercase;">Berkas Materi Sekolah</div>
                        <div style="font-family: var(--font-heading); font-weight: 800; color: #14532d; font-size: 0.95rem;">
                            {{ $materi->nama_file_asli }}
                        </div>
                        <div style="font-size: 0.75rem; color: #166534;">
                            Tipe: {{ strtoupper($materi->tipe_file) }}
                            @if($materi->ukuran_file)
                                • {{ number_format($materi->ukuran_file / 1024, 1) }} KB
                            @endif
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('siswa.ecourse.materi.download', $materi) }}" class="btn-submit" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%); text-decoration: none; padding: 0.6rem 1.25rem;">
                            ⬇ Unduh Berkas
                        </a>
                    </div>
                </div>
            @endif

            @if($materi->tautan_eksternal)
                <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: var(--radius-md); padding: 1.25rem;">
                    <div style="font-size: 0.75rem; color: #7c3aed; font-weight: 700; text-transform: uppercase; margin-bottom: 0.25rem;">Video / Tautan Pembelajaran</div>
                    <p style="font-size: 0.85rem; color: #581c87; margin-bottom: 0.75rem;">
                        Klik tombol di bawah ini untuk memutar video atau membuka referensi belajar daring yang direkomendasikan guru.
                    </p>
                    <a href="{{ $materi->tautan_eksternal }}" target="_blank" rel="noopener noreferrer" class="btn-submit" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%); text-decoration: none; padding: 0.55rem 1.15rem; display: inline-block;">
                        ▶ Buka Tautan Video &rarr;
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
