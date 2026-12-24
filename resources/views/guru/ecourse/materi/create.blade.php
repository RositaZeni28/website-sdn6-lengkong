@extends('layouts.dashboard')

@section('title', 'Tambah Materi Pembelajaran — E-Course Guru')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                Formulir Materi Ajar
            </span>
            <h1 class="banner-title">Tambah Materi Pembelajaran Baru</h1>
            <p class="banner-sub">
                Isi rincian materi di bawah ini untuk dibagikan kepada peserta didik pada kelas binaan Anda.
            </p>
        </div>
        <div>
            <a href="{{ route('guru.ecourse.materi.index') }}" class="btn-submit" style="background:#ffffff; color:#0369a1; text-decoration:none; font-weight:700;">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </div>

    <div class="dash-card">
        <form method="POST" action="{{ route('guru.ecourse.materi.store') }}" enctype="multipart/form-data">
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
                <label class="form-label" for="judul">Judul Materi Pembelajaran <span style="color:var(--danger)">*</span></label>
                <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" placeholder="Contoh: Bab 2 - Perkembangbiakan Hewan dan Tumbuhan" value="{{ old('judul') }}" required>
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="deskripsi">Uraian / Ringkasan Materi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Tuliskan petunjuk pembelajaran, poin-poin utama materi, atau ringkasan pengantar...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem;">
                <div class="form-group">
                    <label class="form-label" for="tipe">Format Konten <span style="color:var(--danger)">*</span></label>
                    <select id="tipe" name="tipe" class="form-control @error('tipe') is-invalid @enderror" required>
                        <option value="dokumen" {{ old('tipe', 'dokumen') === 'dokumen' ? 'selected' : '' }}>Dokumen / Berkas Lampiran</option>
                        <option value="video" {{ old('tipe') === 'video' ? 'selected' : '' }}>Video Pembelajaran (YouTube/Tautan)</option>
                        <option value="tautan" {{ old('tipe') === 'tautan' ? 'selected' : '' }}>Tautan Eksternal / Web Belajar</option>
                    </select>
                    @error('tipe')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Status Publikasi <span style="color:var(--danger)">*</span></label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="publikasi" {{ old('status', 'publikasi') === 'publikasi' ? 'selected' : '' }}>Publikasi (Dapat Dilihat Siswa)</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Hanya Guru)</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="berkas">Unggah Berkas Materi (PDF, DOC, PPT, Excel, Gambar, ZIP)</label>
                <input type="file" id="berkas" name="berkas" class="form-control @error('berkas') is-invalid @enderror">
                <small style="color:var(--medium); font-size:0.775rem;">Maksimal ukuran berkas 25 MB. Kosongkan jika materi hanya berupa tautan video/ringkasan teks.</small>
                @error('berkas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="tautan_eksternal">Tautan Eksternal / Video YouTube (Opsional)</label>
                <input type="url" id="tautan_eksternal" name="tautan_eksternal" class="form-control @error('tautan_eksternal') is-invalid @enderror" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('tautan_eksternal') }}">
                <small style="color:var(--medium); font-size:0.775rem;">Contoh: https://www.youtube.com/watch?v=xxx atau link Google Drive materi</small>
                @error('tautan_eksternal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex; gap:0.75rem; justify-content:flex-end; margin-top:1.5rem; padding-top:1rem; border-top:1px solid #edf2f7;">
                <a href="{{ route('guru.ecourse.materi.index') }}" class="btn-view-site" style="padding:0.65rem 1.25rem;">
                    Batal
                </a>
                <button type="submit" class="btn-submit">
                    Simpan &amp; Terbitkan Materi
                </button>
            </div>
        </form>
    </div>
@endsection
