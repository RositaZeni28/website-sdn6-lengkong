@extends('layouts.dashboard')

@section('title', 'Unggah Dokumen Baru')

@section('content')
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('arsip.index') }}" class="btn-view-site" style="display:inline-flex;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Arsip
        </a>
    </div>

    <div class="dash-card" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--primary);">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Unggah Dokumen Baru ke Arsip Sekolah
            </h2>
        </div>

        <form method="POST" action="{{ route('arsip.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="judul" class="form-label">Judul Dokumen <span style="color:var(--danger)">*</span></label>
                <input 
                    type="text" 
                    id="judul" 
                    name="judul" 
                    class="form-control @error('judul') is-invalid @enderror" 
                    style="padding-left: 1rem;" 
                    value="{{ old('judul') }}" 
                    placeholder="Contoh: Rencana Kegiatan dan Anggaran Sekolah (RKAS) 2026"
                    required
                >
                @error('judul')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem;">
                <div class="form-group">
                    <label for="id_kategori" class="form-label">Kategori Dokumen <span style="color:var(--danger)">*</span></label>
                    <select id="id_kategori" name="id_kategori" class="form-control @error('id_kategori') is-invalid @enderror" style="padding-left: 1rem;" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nomor_dokumen" class="form-label">Nomor Surat / Dokumen</label>
                    <input 
                        type="text" 
                        id="nomor_dokumen" 
                        name="nomor_dokumen" 
                        class="form-control @error('nomor_dokumen') is-invalid @enderror" 
                        style="padding-left: 1rem;" 
                        value="{{ old('nomor_dokumen') }}" 
                        placeholder="Contoh: 421.2/020/SDN6/2026"
                    >
                    @error('nomor_dokumen')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tahun_dokumen" class="form-label">Tahun Dokumen</label>
                    <input 
                        type="text" 
                        id="tahun_dokumen" 
                        name="tahun_dokumen" 
                        class="form-control @error('tahun_dokumen') is-invalid @enderror" 
                        style="padding-left: 1rem;" 
                        value="{{ old('tahun_dokumen', date('Y')) }}" 
                        placeholder="Contoh: {{ date('Y') }}"
                        maxlength="4"
                    >
                    @error('tahun_dokumen')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi / Ringkasan Isi</label>
                <textarea 
                    id="deskripsi" 
                    name="deskripsi" 
                    rows="3" 
                    class="form-control @error('deskripsi') is-invalid @enderror" 
                    style="padding-left: 1rem;" 
                    placeholder="Tuliskan keterangan singkat mengenai dokumen ini..."
                >{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem; border: 1.5px dashed #cbd5e1;">
                <label for="berkas" class="form-label" style="font-size: 0.95rem;">
                    Pilih Berkas Dokumen <span style="color:var(--danger)">*</span>
                </label>
                <input 
                    type="file" 
                    id="berkas" 
                    name="berkas" 
                    class="form-control @error('berkas') is-invalid @enderror" 
                    style="padding-left: 1rem; background: #fff;" 
                    required
                >
                <span style="display:block; font-size:0.75rem; color:var(--medium); margin-top:0.4rem;">
                    Format yang didukung: PDF, DOCX, DOC, XLSX, XLS, PPTX, ZIP, RAR, JPG, PNG (Maksimal 25 MB). Berkas akan disimpan secara aman di folder terisolasi privat server.
                </span>
                @error('berkas')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem;">
                <a href="{{ route('arsip.index') }}" class="btn-view-site">Batal</a>
                <button type="submit" class="btn-submit" style="width: auto; padding: 0.75rem 1.75rem;">
                    Simpan &amp; Arsipkan Dokumen
                </button>
            </div>
        </form>
    </div>
@endsection
