@extends('layouts.dashboard')

@section('title', 'Edit Dokumen — ' . $dokumen->judul)

@section('content')
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('arsip.show', $dokumen) }}" class="btn-view-site" style="display:inline-flex;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
            </svg>
            Kembali ke Detail Dokumen
        </a>
    </div>

    <div class="dash-card" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--secondary);">
                    <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                    <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                </svg>
                Perbarui Informasi Dokumen
            </h2>
        </div>

        <form method="POST" action="{{ route('arsip.update', $dokumen) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="judul" class="form-label">Judul Dokumen <span style="color:var(--danger)">*</span></label>
                <input 
                    type="text" 
                    id="judul" 
                    name="judul" 
                    class="form-control @error('judul') is-invalid @enderror" 
                    style="padding-left: 1rem;" 
                    value="{{ old('judul', $dokumen->judul) }}" 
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
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ old('id_kategori', $dokumen->id_kategori) == $kat->id_kategori ? 'selected' : '' }}>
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
                        value="{{ old('nomor_dokumen', $dokumen->nomor_dokumen) }}" 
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
                        value="{{ old('tahun_dokumen', $dokumen->tahun_dokumen) }}" 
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
                >{{ old('deskripsi', $dokumen->deskripsi) }}</textarea>
                @error('deskripsi')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem; border: 1.5px dashed #cbd5e1;">
                <label for="berkas" class="form-label" style="font-size: 0.95rem;">
                    Ganti Berkas Dokumen (Opsional)
                </label>
                <div style="font-size: 0.8rem; color: var(--dark-medium); margin-bottom: 0.5rem;">
                    Berkas saat ini: <strong>{{ $dokumen->nama_file_asli }}</strong> ({{ $dokumen->formatted_size }})
                </div>
                <input 
                    type="file" 
                    id="berkas" 
                    name="berkas" 
                    class="form-control @error('berkas') is-invalid @enderror" 
                    style="padding-left: 1rem; background: #fff;" 
                >
                <span style="display:block; font-size:0.75rem; color:var(--medium); margin-top:0.4rem;">
                    Biarkan kosong jika tidak ingin mengubah berkas yang sudah ada. Format: PDF, DOCX, XLSX, PPTX, ZIP, JPG, PNG (Maks 25 MB).
                </span>
                @error('berkas')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem;">
                <a href="{{ route('arsip.show', $dokumen) }}" class="btn-view-site">Batal</a>
                <button type="submit" class="btn-submit" style="width: auto; padding: 0.75rem 1.75rem;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
