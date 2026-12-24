@extends('layouts.dashboard')

@section('title', 'Edit Materi: ' . $materi->judul . ' — E-Course Guru')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                Perbarui Materi Ajar
            </span>
            <h1 class="banner-title">Edit Materi Pembelajaran</h1>
            <p class="banner-sub">
                Sesuaikan informasi, berkas, atau tautan video materi pembelajaran untuk peserta didik.
            </p>
        </div>
        <div>
            <a href="{{ route('guru.ecourse.materi.show', $materi) }}" class="btn-submit" style="background:#ffffff; color:#0369a1; text-decoration:none; font-weight:700;">
                &larr; Batal &amp; Kembali
            </a>
        </div>
    </div>

    <div class="dash-card">
        <form method="POST" action="{{ route('guru.ecourse.materi.update', $materi) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="id_penugasan">Target Kelas &amp; Mata Pelajaran <span style="color:var(--danger)">*</span></label>
                <select id="id_penugasan" name="id_penugasan" class="form-control @error('id_penugasan') is-invalid @enderror" required>
                    @foreach ($penugasanList as $p)
                        <option value="{{ $p->id_penugasan }}" {{ old('id_penugasan', $materi->id_penugasan) == $p->id_penugasan ? 'selected' : '' }}>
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
                <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $materi->judul) }}" required>
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="deskripsi">Uraian / Ringkasan Materi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem;">
                <div class="form-group">
                    <label class="form-label" for="tipe">Format Konten <span style="color:var(--danger)">*</span></label>
                    <select id="tipe" name="tipe" class="form-control @error('tipe') is-invalid @enderror" required>
                        <option value="dokumen" {{ old('tipe', $materi->tipe) === 'dokumen' ? 'selected' : '' }}>Dokumen / Berkas Lampiran</option>
                        <option value="video" {{ old('tipe', $materi->tipe) === 'video' ? 'selected' : '' }}>Video Pembelajaran (YouTube/Tautan)</option>
                        <option value="tautan" {{ old('tipe', $materi->tipe) === 'tautan' ? 'selected' : '' }}>Tautan Eksternal / Web Belajar</option>
                    </select>
                    @error('tipe')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Status Publikasi <span style="color:var(--danger)">*</span></label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="publikasi" {{ old('status', $materi->status) === 'publikasi' ? 'selected' : '' }}>Publikasi (Dapat Dilihat Siswa)</option>
                        <option value="draft" {{ old('status', $materi->status) === 'draft' ? 'selected' : '' }}>Draft (Hanya Guru)</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="berkas">Ganti Berkas Materi (Opsional)</label>
                @if($materi->file_path)
                    <div style="font-size:0.85rem; color:var(--medium); margin-bottom:0.5rem;">
                        Berkas saat ini: <strong>{{ $materi->nama_file_asli }}</strong>
                    </div>
                @endif
                <input type="file" id="berkas" name="berkas" class="form-control @error('berkas') is-invalid @enderror">
                <small style="color:var(--medium); font-size:0.775rem;">Biarkan kosong jika tidak ingin mengubah berkas yang sudah ada (maksimal 25 MB).</small>
                @error('berkas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="tautan_eksternal">Tautan Eksternal / Video YouTube (Opsional)</label>
                <input type="url" id="tautan_eksternal" name="tautan_eksternal" class="form-control @error('tautan_eksternal') is-invalid @enderror" value="{{ old('tautan_eksternal', $materi->tautan_eksternal) }}">
                @error('tautan_eksternal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex; gap:0.75rem; justify-content:flex-end; margin-top:1.5rem; padding-top:1rem; border-top:1px solid #edf2f7;">
                <a href="{{ route('guru.ecourse.materi.show', $materi) }}" class="btn-view-site" style="padding:0.65rem 1.25rem;">
                    Batal
                </a>
                <button type="submit" class="btn-submit">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
