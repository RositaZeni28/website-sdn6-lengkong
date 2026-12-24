@extends('layouts.dashboard')

@section('title', $dokumen->judul . ' — Arsip Dokumen')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <a href="{{ route('arsip.index') }}" class="btn-view-site" style="display:inline-flex;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Arsip
        </a>

        <div style="display: flex; align-items: center; gap: 0.5rem;">
            {{-- Tombol Unduh Berkas --}}
            <a href="{{ route('arsip.download', $dokumen) }}" class="btn-submit" style="width: auto; padding: 0.65rem 1.25rem; text-decoration:none;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                    <path d="M10.75 2.75a.75.75 0 00-1.5 0v8.614L6.295 8.235a.75.75 0 10-1.09 1.03l4.25 4.5a.75.75 0 001.09 0l4.25-4.5a.75.75 0 00-1.09-1.03l-2.955 3.129V2.75z" />
                    <path d="M3.5 12.75a.75.75 0 00-1.5 0v2.5A2.75 2.75 0 004.75 18h10.5A2.75 2.75 0 0018 15.25v-2.5a.75.75 0 00-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5z" />
                </svg>
                Unduh Berkas ({{ $dokumen->formatted_size }})
            </a>

            {{-- Tombol Edit & Hapus (Hanya Admin & Kepala Sekolah) --}}
            @if($canManage)
                <a href="{{ route('arsip.edit', $dokumen) }}" class="btn-view-site" style="color: #d97706; border-color: #fde68a; padding: 0.65rem 1rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                    </svg>
                    Edit
                </a>

                <form method="POST" action="{{ route('arsip.destroy', $dokumen) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini secara permanen?');" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-logout" style="padding: 0.65rem 1rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                            <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4z" clip-rule="evenodd" />
                        </svg>
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Detail Card --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h1 class="card-title-dash" style="font-size: 1.35rem;">
                {{ $dokumen->judul }}
            </h1>
            <span class="role-pill {{ $dokumen->badge_class }}">
                {{ strtoupper($dokumen->tipe_file) }}
            </span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem;">
            <div>
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700;">Kategori Dokumen</div>
                <div style="font-weight: 700; color: var(--primary-dark); font-size: 0.95rem;">
                    {{ $dokumen->kategori->nama_kategori ?? '-' }}
                </div>
            </div>

            <div>
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700;">Nomor Dokumen</div>
                <div style="font-weight: 700; color: var(--dark); font-size: 0.95rem;">
                    <code>{{ $dokumen->nomor_dokumen ?: 'Tidak ada nomor surat' }}</code>
                </div>
            </div>

            <div>
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700;">Tahun Dokumen</div>
                <div style="font-weight: 700; color: var(--dark); font-size: 0.95rem;">
                    {{ $dokumen->tahun_dokumen ?: '-' }}
                </div>
            </div>

            <div>
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700;">Pengunggah &amp; Waktu</div>
                <div style="font-weight: 700; color: var(--dark); font-size: 0.95rem;">
                    {{ $dokumen->user->nama ?? 'Sistem' }} ({{ $dokumen->created_at->format('d M Y') }})
                </div>
            </div>

            <div>
                <div style="font-size: 0.75rem; color: var(--medium); text-transform: uppercase; font-weight: 700;">Total Diunduh</div>
                <div style="font-weight: 700; color: var(--accent); font-size: 0.95rem;">
                    {{ $dokumen->jumlah_unduhan }} kali
                </div>
            </div>
        </div>

        @if($dokumen->deskripsi)
            <div style="margin-bottom: 1.5rem;">
                <h3 style="font-family: var(--font-heading); font-size: 1rem; color: var(--dark); margin-bottom: 0.5rem;">
                    Keterangan &amp; Ringkasan Dokumen:
                </h3>
                <p style="color: var(--dark-medium); font-size: 0.95rem; line-height: 1.6; background: #fff; border: 1px solid #edf2f7; padding: 1rem; border-radius: 0.5rem;">
                    {{ $dokumen->deskripsi }}
                </p>
            </div>
        @endif

        {{-- Pratinjau Berkas (Inline Preview jika PDF / Gambar) --}}
        @if(in_array(strtolower($dokumen->tipe_file), ['pdf', 'jpg', 'jpeg', 'png']))
            <div style="margin-top: 2rem;">
                <h3 style="font-family: var(--font-heading); font-size: 1rem; color: var(--dark); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18" style="color:var(--primary);">
                        <path d="M10 12.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" />
                        <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 010-1.186A10.004 10.004 0 0110 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0110 17c-4.257 0-7.893-2.66-9.336-6.41zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                    </svg>
                    Pratinjau Dokumen
                </h3>

                @if(strtolower($dokumen->tipe_file) === 'pdf')
                    <iframe 
                        src="{{ route('arsip.preview', $dokumen) }}" 
                        style="width: 100%; height: 600px; border: 1px solid #d1d9e2; border-radius: 0.75rem;"
                    ></iframe>
                @else
                    <div style="text-align: center; background: var(--bg-body); padding: 1rem; border-radius: 0.75rem;">
                        <img 
                            src="{{ route('arsip.preview', $dokumen) }}" 
                            alt="{{ $dokumen->judul }}" 
                            style="max-width: 100%; height: auto; border-radius: 0.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.1);"
                        >
                    </div>
                @endif
            </div>
        @else
            <div style="background: var(--bg-body); border-radius: 0.75rem; padding: 1.5rem; text-align: center; margin-top: 1.5rem;">
                <p style="color: var(--medium); font-size: 0.9rem; margin-bottom: 0.75rem;">
                    Pratinjau langsung tidak tersedia untuk format <strong>.{{ strtoupper($dokumen->tipe_file) }}</strong>. Silakan unduh berkas untuk membukanya di aplikasi Anda.
                </p>
                <a href="{{ route('arsip.download', $dokumen) }}" class="btn-submit" style="display:inline-flex; width:auto; text-decoration:none;">
                    Unduh Berkas Sekarang
                </a>
            </div>
        @endif
    </div>
@endsection
