@extends('layouts.dashboard')

@section('title', 'Edit Tugas: ' . $tugas->judul . ' — E-Course Guru')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                Perbarui Tugas Siswa
            </span>
            <h1 class="banner-title">Edit Penugasan Pembelajaran</h1>
            <p class="banner-sub">
                Sesuaikan instruksi penugasan, tenggat waktu, atau berkas lampiran soal.
            </p>
        </div>
        <div>
            <a href="{{ route('guru.ecourse.tugas.show', $tugas) }}" class="btn-submit" style="background:#ffffff; color:#6d28d9; text-decoration:none; font-weight:700;">
                &larr; Batal &amp; Kembali
            </a>
        </div>
    </div>

    <div class="dash-card">
        <form method="POST" action="{{ route('guru.ecourse.tugas.update', $tugas) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="id_penugasan">Target Kelas &amp; Mata Pelajaran <span style="color:var(--danger)">*</span></label>
                <select id="id_penugasan" name="id_penugasan" class="form-control @error('id_penugasan') is-invalid @enderror" required>
                    @foreach ($penugasanList as $p)
                        <option value="{{ $p->id_penugasan }}" {{ old('id_penugasan', $tugas->id_penugasan) == $p->id_penugasan ? 'selected' : '' }}>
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
                <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $tugas->judul) }}" required>
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi / Soal Penugasan <span style="color:var(--danger)">*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="petunjuk">Petunjuk Teknis Pengerjaan &amp; Pengumpulan</label>
                <textarea id="petunjuk" name="petunjuk" rows="3" class="form-control @error('petunjuk') is-invalid @enderror">{{ old('petunjuk', $tugas->petunjuk) }}</textarea>
                @error('petunjuk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem;">
                <div class="form-group">
                    <label class="form-label" for="tenggat_waktu">Tenggat Waktu</label>
                    <input type="datetime-local" id="tenggat_waktu" name="tenggat_waktu" class="form-control @error('tenggat_waktu') is-invalid @enderror" value="{{ old('tenggat_waktu', $tugas->tenggat_waktu ? $tugas->tenggat_waktu->format('Y-m-d\TH:i') : '') }}">
                    @error('tenggat_waktu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="poin_maksimal">Nilai Maksimal <span style="color:var(--danger)">*</span></label>
                    <input type="number" id="poin_maksimal" name="poin_maksimal" class="form-control @error('poin_maksimal') is-invalid @enderror" min="10" max="100" value="{{ old('poin_maksimal', $tugas->poin_maksimal) }}" required>
                    @error('poin_maksimal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Status Tugas <span style="color:var(--danger)">*</span></label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="aktif" {{ old('status', $tugas->status) === 'aktif' ? 'selected' : '' }}>Aktif (Menerima Pengumpulan)</option>
                        <option value="ditutup" {{ old('status', $tugas->status) === 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="berkas">Ganti Berkas Lampiran Soal (Opsional)</label>
                @if($tugas->file_lampiran)
                    <div style="font-size:0.85rem; color:var(--medium); margin-bottom:0.5rem;">
                        Lampiran saat ini: <strong>{{ $tugas->nama_file_lampiran }}</strong>
                    </div>
                @endif
                <input type="file" id="berkas" name="berkas" class="form-control @error('berkas') is-invalid @enderror">
                <small style="color:var(--medium); font-size:0.775rem;">Biarkan kosong jika tidak ingin mengubah berkas lampiran yang ada.</small>
                @error('berkas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex; gap:0.75rem; justify-content:flex-end; margin-top:1.5rem; padding-top:1rem; border-top:1px solid #edf2f7;">
                <a href="{{ route('guru.ecourse.tugas.show', $tugas) }}" class="btn-view-site" style="padding:0.65rem 1.25rem;">
                    Batal
                </a>
                <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
