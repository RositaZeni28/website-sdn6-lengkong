@extends('layouts.dashboard')

@section('title', 'Buat Tugas Baru — E-Course Guru')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                Formulir Tugas Siswa
            </span>
            <h1 class="banner-title">Buat Tugas &amp; Evaluasi Baru</h1>
            <p class="banner-sub">
                Tentukan instruksi tugas, panduan pengerjaan, batas waktu pengumpulan, dan bobot nilai maksimal untuk siswa.
            </p>
        </div>
        <div>
            <a href="{{ route('guru.ecourse.tugas.index') }}" class="btn-submit" style="background:#ffffff; color:#6d28d9; text-decoration:none; font-weight:700;">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </div>

    <div class="dash-card">
        <form method="POST" action="{{ route('guru.ecourse.tugas.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label" for="id_penugasan">Target Kelas &amp; Mata Pelajaran <span style="color:var(--danger)">*</span></label>
                <select id="id_penugasan" name="id_penugasan" class="form-control @error('id_penugasan') is-invalid @enderror" required>
                    <option value="">-- Pilih Kelas &amp; Mata Pelajaran --</option>
                    @foreach ($penugasanList as $p)
                        <option value="{{ $p->id_penugasan }}" {{ (old('id_penugasan') == $p->id_penugasan || ($selectedPenugasan && $selectedPenugasan->id_penugasan == $p->id_penugasan)) ? 'selected' : '' }}>
                            {{ $p->kelas->nama_kelas }} — {{ $p->mata_pelajaran }} ({{ $p->peran }})
                        </option>
                    @endforeach
                </select>
                @error('id_penugasan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="judul">Judul Tugas / Evaluasi <span style="color:var(--danger)">*</span></label>
                <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" placeholder="Contoh: Latihan Soal Bab 3: Gaya dan Gerak" value="{{ old('judul') }}" required>
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi / Soal Penugasan <span style="color:var(--danger)">*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Tuliskan soal, instruksi pekerjaan, atau poin-poin yang harus dijawab oleh siswa..." required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="petunjuk">Petunjuk Teknis Pengerjaan &amp; Pengumpulan</label>
                <textarea id="petunjuk" name="petunjuk" rows="3" class="form-control @error('petunjuk') is-invalid @enderror" placeholder="Contoh: 1. Kerjakan di buku tulis lalu foto dengan jelas. 2. Unggah file dalam format JPG/PDF.">{{ old('petunjuk') }}</textarea>
                @error('petunjuk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem;">
                <div class="form-group">
                    <label class="form-label" for="tenggat_waktu">Tenggat Waktu (Batas Akhir)</label>
                    <input type="datetime-local" id="tenggat_waktu" name="tenggat_waktu" class="form-control @error('tenggat_waktu') is-invalid @enderror" value="{{ old('tenggat_waktu') }}">
                    <small style="color:var(--medium); font-size:0.775rem;">Kosongkan jika tidak ada batas waktu khusus.</small>
                    @error('tenggat_waktu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="poin_maksimal">Nilai Maksimal <span style="color:var(--danger)">*</span></label>
                    <input type="number" id="poin_maksimal" name="poin_maksimal" class="form-control @error('poin_maksimal') is-invalid @enderror" min="10" max="100" value="{{ old('poin_maksimal', 100) }}" required>
                    @error('poin_maksimal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Status Tugas <span style="color:var(--danger)">*</span></label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif (Menerima Pengumpulan)</option>
                        <option value="ditutup" {{ old('status') === 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="berkas">Lampiran Soal / Lembar Kerja (Opsional)</label>
                <input type="file" id="berkas" name="berkas" class="form-control @error('berkas') is-invalid @enderror">
                <small style="color:var(--medium); font-size:0.775rem;">Unggah file lembar soal jika ada (PDF, Word, Excel, Gambar, ZIP, maksimal 25 MB).</small>
                @error('berkas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex; gap:0.75rem; justify-content:flex-end; margin-top:1.5rem; padding-top:1rem; border-top:1px solid #edf2f7;">
                <a href="{{ route('guru.ecourse.tugas.index') }}" class="btn-view-site" style="padding:0.65rem 1.25rem;">
                    Batal
                </a>
                <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
                    Terbitkan Tugas
                </button>
            </div>
        </form>
    </div>
@endsection
