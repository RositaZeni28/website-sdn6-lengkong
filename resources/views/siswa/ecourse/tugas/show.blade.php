@extends('layouts.dashboard')

@section('title', $tugas->judul . ' — E-Course Siswa')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                {{ $tugas->mata_pelajaran }}
            </span>
            <h1 class="banner-title">{{ $tugas->judul }}</h1>
            <p class="banner-sub">
                Pendidik: {{ $tugas->guru->nama_guru ?? 'Guru Kelas' }} • Tenggat: {{ $tugas->tenggat_waktu ? $tugas->tenggat_waktu->format('d F Y, H:i') . ' WIB' : 'Tanpa batas waktu' }}
            </p>
        </div>
        <div>
            <a href="{{ route('siswa.ecourse.tugas.index') }}" class="btn-submit" style="background:#ffffff; color:#15803d; text-decoration:none; font-weight:700;">
                &larr; Daftar Tugas
            </a>
        </div>
    </div>

    {{-- Instruksi Tugas --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                📋 Soal &amp; Instruksi Pengerjaan
            </h2>
            <div style="font-size: 0.85rem; color: var(--medium); font-weight: 700;">
                Nilai Maksimal: {{ $tugas->poin_maksimal }} Poin
            </div>
        </div>

        <div style="font-size: 0.95rem; line-height: 1.85; color: var(--dark); margin-bottom: 1.25rem;">
            {!! nl2br(e($tugas->deskripsi)) !!}
        </div>

        @if($tugas->petunjuk)
            <div style="background: var(--bg-body); border-left: 4px solid var(--primary); padding: 1rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.25rem;">
                <div style="font-size: 0.775rem; font-weight: 700; color: var(--primary-dark); text-transform: uppercase; margin-bottom: 0.25rem;">Petunjuk Khusus dari Guru</div>
                <div style="font-size: 0.875rem; color: var(--dark-medium); line-height: 1.6;">
                    {!! nl2br(e($tugas->petunjuk)) !!}
                </div>
            </div>
        @endif

        @if($tugas->file_lampiran)
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: var(--radius-md); padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
                <div>
                    <span style="font-size: 0.75rem; font-weight: 700; color: var(--medium); text-transform: uppercase;">Lampiran Soal Guru:</span>
                    <strong style="margin-left: 0.35rem; color: var(--dark);">{{ $tugas->nama_file_lampiran }}</strong>
                </div>
                <div>
                    <a href="{{ route('siswa.ecourse.tugas.download', $tugas) }}" class="btn-view-site" style="font-size: 0.8rem; padding: 0.45rem 0.85rem;">
                        Unduh Lampiran Soal
                    </a>
                </div>
            </div>
        @endif
    </div>

    {{-- Hasil Penilaian (Jika Sudah Dinilai Guru) --}}
    @if($pengumpulan && $pengumpulan->status === 'dinilai')
        <div class="dash-card" style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border: 1px solid #bbf7d0;">
            <div class="card-header-dash" style="border-bottom-color: #dcfce7;">
                <h2 class="card-title-dash" style="color: #166534;">
                    🎉 Hasil Penilaian Guru
                </h2>
                <span class="role-pill siswa" style="font-size: 0.8rem;">Sudah Dinilai</span>
            </div>

            <div style="display: flex; align-items: center; gap: 2rem; flex-wrap: wrap;">
                <div>
                    <div style="font-size: 0.8rem; color: #166534; font-weight: 700; text-transform: uppercase;">Nilai Perolehan Anda:</div>
                    <div style="font-family: var(--font-heading); font-size: 2.75rem; font-weight: 800; color: #15803d; line-height: 1.1;">
                        {{ $pengumpulan->nilai }} <span style="font-size: 1.25rem; font-weight: 600; color: #166534;">/ {{ $tugas->poin_maksimal }}</span>
                    </div>
                </div>

                <div style="flex: 1; min-width: 260px; background: #ffffff; padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid #bbf7d0;">
                    <div style="font-size: 0.75rem; color: var(--medium); font-weight: 700; text-transform: uppercase; margin-bottom: 0.35rem;">
                        Catatan &amp; Umpan Balik Guru ({{ $tugas->guru->nama_guru ?? 'Guru' }}):
                    </div>
                    <div style="font-size: 0.95rem; color: var(--dark); line-height: 1.6; font-style: italic;">
                        "{{ $pengumpulan->catatan_guru ?? 'Bagus! Tugas telah diperiksa dan dinilai dengan baik.' }}"
                    </div>
                    @if($pengumpulan->dinilai_pada)
                        <div style="font-size: 0.75rem; color: var(--light); margin-top: 0.5rem;">
                            Dinilai pada: {{ $pengumpulan->dinilai_pada->format('d F Y, H:i') }} WIB
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Form Pengumpulan Tugas --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                📤 Pengumpulan Tugas Anda
            </h2>
            <div>
                @if(!$pengumpulan)
                    <span class="role-pill" style="background:#fef3c7; color:#b45309;">Belum Mengumpulkan</span>
                @elseif($pengumpulan->status === 'dinilai')
                    <span class="role-pill siswa">Tugas Selesai</span>
                @elseif($pengumpulan->status === 'terlambat')
                    <span class="role-pill admin">Terkirim Terlambat</span>
                @else
                    <span class="role-pill purple" style="background:#e0e7ff; color:#4338ca;">Menunggu Penilaian</span>
                @endif
            </div>
        </div>

        @if($pengumpulan)
            <div style="background: var(--bg-body); border-radius: var(--radius-md); padding: 1.25rem; margin-bottom: 1.5rem; border: 1px solid #e2edf7;">
                <div style="font-size: 0.8rem; font-weight: 700; color: var(--dark); margin-bottom: 0.5rem;">
                    Status Pengiriman:
                </div>
                <div style="font-size: 0.85rem; color: var(--medium); margin-bottom: 0.75rem;">
                    Terkirim pada: <strong>{{ $pengumpulan->updated_at->format('d F Y, H:i') }} WIB</strong>
                </div>

                @if($pengumpulan->catatan_siswa)
                    <div style="font-size: 0.85rem; color: var(--dark-medium); margin-bottom: 0.75rem; background: #ffffff; padding: 0.75rem; border-radius: 0.4rem; border: 1px solid #edf2f7;">
                        <strong>Catatan Jawaban Anda:</strong><br>
                        {!! nl2br(e($pengumpulan->catatan_siswa)) !!}
                    </div>
                @endif

                @if($pengumpulan->file_path)
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; background: #ffffff; padding: 0.75rem 1rem; border-radius: 0.4rem; border: 1px solid #edf2f7;">
                        <span style="font-size: 0.85rem; color: var(--dark);">
                            📎 Berkas yang Anda kirim: <strong>{{ $pengumpulan->nama_file_asli }}</strong>
                        </span>
                        <a href="{{ route('siswa.ecourse.pengumpulan.download', $pengumpulan) }}" class="btn-view-site" style="font-size: 0.75rem; padding: 0.35rem 0.75rem;">
                            Unduh Berkas Saya
                        </a>
                    </div>
                @endif
            </div>
        @endif

        @if($tugas->status !== 'aktif')
            <div class="alert alert-error" style="margin-bottom:0;">
                Tugas ini telah ditutup oleh guru pengampu dan tidak menerima pengumpulan baru.
            </div>
        @else
            <form method="POST" action="{{ route('siswa.ecourse.tugas.submit', $tugas) }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="catatan_siswa">
                        Tuliskan Catatan / Jawaban Anda:
                    </label>
                    <textarea id="catatan_siswa" name="catatan_siswa" rows="5" class="form-control @error('catatan_siswa') is-invalid @enderror" placeholder="Tuliskan jawaban Anda secara langsung di sini...">{{ old('catatan_siswa', $pengumpulan->catatan_siswa ?? '') }}</textarea>
                    @error('catatan_siswa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="berkas">
                        Unggah Berkas Tugas (PDF, Word, Excel, PPT, Gambar, ZIP)
                    </label>
                    <input type="file" id="berkas" name="berkas" class="form-control @error('berkas') is-invalid @enderror">
                    <small style="color:var(--medium); font-size:0.775rem;">Maksimal ukuran file 20 MB. @if($pengumpulan && $pengumpulan->file_path) Unggah file baru hanya jika ingin mengganti berkas yang lama. @endif</small>
                    @error('berkas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex; gap:0.75rem; justify-content:flex-end; margin-top:1.5rem; padding-top:1rem; border-top:1px solid #edf2f7;">
                    <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
                        {{ $pengumpulan ? 'Perbarui Pengumpulan Tugas' : 'Kirim & Kumpulkan Tugas' }}
                    </button>
                </div>
            </form>
        @endif
    </div>
@endsection
