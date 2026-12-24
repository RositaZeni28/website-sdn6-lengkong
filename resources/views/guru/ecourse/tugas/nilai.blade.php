@extends('layouts.dashboard')

@section('title', 'Penilaian Tugas: ' . ($pengumpulan->siswa->user->nama ?? 'Siswa') . ' — E-Course Guru')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                Penilaian Tugas Siswa
            </span>
            <h1 class="banner-title">Evaluasi &amp; Nilai Hasil Pengerjaan</h1>
            <p class="banner-sub">
                Tugas: {{ $pengumpulan->tugas->judul }} • Siswa: {{ $pengumpulan->siswa->user->nama ?? '-' }}
            </p>
        </div>
        <div>
            <a href="{{ route('guru.ecourse.tugas.show', $pengumpulan->id_tugas) }}" class="btn-submit" style="background:#ffffff; color:#6d28d9; text-decoration:none; font-weight:700;">
                &larr; Kembali ke Daftar Siswa
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem;">
        {{-- Kolom Kiri: Rincian Kiriman Siswa --}}
        <div class="dash-card">
            <div class="card-header-dash">
                <h2 class="card-title-dash">
                    📄 Berkas &amp; Jawaban Siswa
                </h2>
                <div>
                    @if($pengumpulan->status === 'dinilai')
                        <span class="role-pill siswa">Sudah Dinilai</span>
                    @elseif($pengumpulan->status === 'terlambat')
                        <span class="role-pill admin">Terkirim Terlambat</span>
                    @else
                        <span class="role-pill purple" style="background:#e0e7ff; color:#4338ca;">Belum Dinilai</span>
                    @endif
                </div>
            </div>

            <div style="background: var(--bg-body); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.25rem;">
                <div style="font-size: 0.75rem; color: var(--medium); font-weight: 700; text-transform: uppercase;">Peserta Didik</div>
                <div style="font-family: var(--font-heading); font-size: 1.1rem; font-weight: 800; color: var(--dark);">
                    {{ $pengumpulan->siswa->user->nama ?? '-' }}
                </div>
                <div style="font-size: 0.8rem; color: var(--medium); margin-top: 0.25rem;">
                    NISN: {{ $pengumpulan->siswa->nisn ?? '-' }} • Waktu Kirim: {{ $pengumpulan->created_at->format('d/m/Y, H:i') }} WIB
                </div>
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label class="form-label" style="color:var(--medium);">Catatan / Jawaban Teks Siswa:</label>
                <div style="background:#ffffff; border:1px solid #e2edf7; border-radius:var(--radius-md); padding:1rem; min-height:100px; font-size:0.9rem; line-height:1.7;">
                    {!! nl2br(e($pengumpulan->catatan_siswa ?? 'Siswa tidak menyertakan catatan teks tambahan.')) !!}
                </div>
            </div>

            @if($pengumpulan->file_path)
                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-md); padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
                    <div>
                        <div style="font-size: 0.75rem; color: #166534; font-weight: 700; text-transform: uppercase;">Berkas Jawaban Terlampir:</div>
                        <strong style="color: #14532d; font-size: 0.9rem;">{{ $pengumpulan->nama_file_asli }}</strong>
                        @if($pengumpulan->ukuran_file)
                            <div style="font-size: 0.75rem; color: #166534;">
                                {{ number_format($pengumpulan->ukuran_file / 1024, 1) }} KB
                            </div>
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('guru.ecourse.pengumpulan.download', $pengumpulan) }}" class="btn-submit" style="background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); font-size: 0.8rem; padding: 0.45rem 1rem; text-decoration: none;">
                            Unduh Berkas Siswa
                        </a>
                    </div>
                </div>
            @else
                <div style="font-size: 0.85rem; color: var(--medium); font-style: italic;">
                    Tidak ada berkas file yang diunggah.
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Form Penilaian Guru --}}
        <div class="dash-card">
            <div class="card-header-dash">
                <h2 class="card-title-dash">
                    ⭐ Lembar Penilaian &amp; Umpan Balik
                </h2>
                <div style="font-size: 0.8rem; color: var(--medium); font-weight: 700;">
                    Poin Maksimal: {{ $pengumpulan->tugas->poin_maksimal }}
                </div>
            </div>

            <form method="POST" action="{{ route('guru.ecourse.pengumpulan.nilai', $pengumpulan) }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="nilai">Beri Nilai Angka (0 - {{ $pengumpulan->tugas->poin_maksimal }}) <span style="color:var(--danger)">*</span></label>
                    <input type="number" id="nilai" name="nilai" class="form-control @error('nilai') is-invalid @enderror" min="0" max="{{ $pengumpulan->tugas->poin_maksimal }}" value="{{ old('nilai', $pengumpulan->nilai) }}" placeholder="Contoh: 85" style="font-size:1.25rem; font-family:var(--font-heading); font-weight:800; color:var(--primary-dark);" required>
                    @error('nilai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="catatan_guru">Catatan / Evaluasi Pembelajaran Guru</label>
                    <textarea id="catatan_guru" name="catatan_guru" rows="6" class="form-control @error('catatan_guru') is-invalid @enderror" placeholder="Tuliskan apresiasi, masukan koreksi, atau saran perbaikan untuk peserta didik ini...">{{ old('catatan_guru', $pengumpulan->catatan_guru) }}</textarea>
                    <small style="color:var(--medium); font-size:0.775rem;">Umpan balik ini akan langsung terlihat oleh siswa di dashboard E-Course mereka.</small>
                    @error('catatan_guru')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex; gap:0.75rem; justify-content:flex-end; margin-top:1.5rem; padding-top:1rem; border-top:1px solid #edf2f7;">
                    <a href="{{ route('guru.ecourse.tugas.show', $pengumpulan->id_tugas) }}" class="btn-view-site" style="padding:0.65rem 1.25rem;">
                        Batal
                    </a>
                    <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
                        Simpan Nilai &amp; Umpan Balik
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
