@extends('layouts.dashboard')

@section('title', 'Tambah Dokumentasi Sekolah')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <a href="{{ route('admin.dokumentasi.index') }}" style="display: inline-flex; align-items: center; gap: 0.4rem; color: var(--primary); text-decoration: none; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">
                &larr; Kembali ke Daftar Dokumentasi
            </a>
            <h1 style="font-family: var(--font-heading); font-size: 1.75rem; font-weight: 800; color: var(--dark); margin: 0;">
                Tambah Dokumentasi Baru
            </h1>
            <p style="font-size: 0.9rem; color: var(--medium); margin-top: 0.25rem;">
                Unggah foto dokumentasi kegiatan sekolah, prestasi, dan pembiasaan siswa untuk dipublikasikan.
            </p>
        </div>
    </div>

    <div class="dash-card">
        <form method="POST" action="{{ route('admin.dokumentasi.store') }}" enctype="multipart/form-data">
            @csrf

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.75rem;">
                {{-- Kolom Kiri: Metadata & Teks --}}
                <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                    <div>
                        <label class="form-label" for="judul" style="font-weight: 700;">
                            Judul Dokumentasi <span style="color: var(--danger);">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="judul" 
                            name="judul" 
                            class="form-control @error('judul') is-invalid @enderror" 
                            style="padding-left: 1rem;" 
                            placeholder="Contoh: Upacara Peringatan Hari Pendidikan Nasional"
                            value="{{ old('judul') }}"
                            required
                        >
                        @error('judul')
                            <span style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label class="form-label" for="kategori" style="font-weight: 700;">
                                Kategori <span style="color: var(--danger);">*</span>
                            </label>
                            <select id="kategori" name="kategori" class="form-control @error('kategori') is-invalid @enderror" style="padding-left: 1rem;" required>
                                <option value="" disabled selected>Pilih Kategori</option>
                                @foreach ($kategoriList as $kat)
                                    <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>
                                        {{ $kat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <span style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label" for="tanggal_kegiatan" style="font-weight: 700;">
                                Tanggal Pelaksanaan <span style="color: var(--danger);">*</span>
                            </label>
                            <input 
                                type="date" 
                                id="tanggal_kegiatan" 
                                name="tanggal_kegiatan" 
                                class="form-control @error('tanggal_kegiatan') is-invalid @enderror" 
                                style="padding-left: 1rem;" 
                                value="{{ old('tanggal_kegiatan', date('Y-m-d')) }}"
                                required
                            >
                            @error('tanggal_kegiatan')
                                <span style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="ringkasan" style="font-weight: 700;">
                            Ringkasan Singkat (Opsional)
                        </label>
                        <textarea 
                            id="ringkasan" 
                            name="ringkasan" 
                            rows="2" 
                            class="form-control @error('ringkasan') is-invalid @enderror" 
                            style="padding: 0.75rem 1rem; resize: vertical;" 
                            placeholder="Cuplikan pendek yang tampil di kartu galeri beranda (jika dikosongkan, otomatis diambil dari paragraf pertama deskripsi)..."
                        >{{ old('ringkasan') }}</textarea>
                        @error('ringkasan')
                            <span style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="deskripsi" style="font-weight: 700;">
                            Deskripsi Lengkap Kegiatan <span style="color: var(--danger);">*</span>
                        </label>
                        <textarea 
                            id="deskripsi" 
                            name="deskripsi" 
                            rows="7" 
                            class="form-control @error('deskripsi') is-invalid @enderror" 
                            style="padding: 0.75rem 1rem; resize: vertical;" 
                            placeholder="Tuliskan cerita detail jalannya kegiatan, peserta yang terlibat, tujuan, atau prestasi yang diraih..."
                            required
                        >{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <span style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Kolom Kanan: Upload Foto & Status Publikasi --}}
                <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                    <div>
                        <label class="form-label" for="gambar" style="font-weight: 700;">
                            Foto / Gambar Dokumentasi <span style="color: var(--danger);">*</span>
                        </label>
                        <div style="border: 2px dashed #cbd5e1; border-radius: var(--radius-md); padding: 1.5rem; text-align: center; background: #f8fafc; position: relative;">
                            {{-- Area Pratinjau Foto --}}
                            <div id="imagePreviewContainer" style="display: none; margin-bottom: 1rem;">
                                <img id="imagePreview" src="" alt="Pratinjau Foto" style="max-height: 220px; width: 100%; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
                            </div>

                            <div id="uploadPlaceholder">
                                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🖼️</div>
                                <p style="font-size: 0.875rem; color: var(--dark); font-weight: 600; margin-bottom: 0.25rem;">
                                    Pilih foto dokumentasi yang jernih &amp; beresolusi baik
                                </p>
                                <span style="font-size: 0.75rem; color: var(--medium); display: block; margin-bottom: 0.75rem;">
                                    Format: JPG, JPEG, PNG, WEBP (Maksimal 5 MB)
                                </span>
                            </div>

                            <input 
                                type="file" 
                                id="gambar" 
                                name="gambar" 
                                class="form-control @error('gambar') is-invalid @enderror" 
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                style="padding: 0.5rem;"
                                onchange="previewSelectedImage(this)"
                                required
                            >
                        </div>
                        @error('gambar')
                            <span style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="caption_gambar" style="font-weight: 700;">
                            Keterangan Foto / Caption (Opsional)
                        </label>
                        <input 
                            type="text" 
                            id="caption_gambar" 
                            name="caption_gambar" 
                            class="form-control @error('caption_gambar') is-invalid @enderror" 
                            style="padding-left: 1rem;" 
                            placeholder="Contoh: Siswa kelas IV memperagakan busana adat Nusantara"
                            value="{{ old('caption_gambar') }}"
                        >
                        @error('caption_gambar')
                            <span style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="background: #f1f5f9; padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid #e2e8f0;">
                        <label class="form-label" for="status" style="font-weight: 700; color: var(--dark);">
                            Status Publikasi <span style="color: var(--danger);">*</span>
                        </label>
                        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" style="padding-left: 1rem;" required>
                            <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>
                                🌐 Dipublikasikan (Tampil di Website Publik)
                            </option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>
                                📝 Draft (Disimpan sebagai draf, tidak tampil untuk publik)
                            </option>
                        </select>
                        <p style="font-size: 0.78rem; color: var(--medium); margin-top: 0.5rem; line-height: 1.4;">
                            * Dokumentasi berstatus <strong>Dipublikasikan</strong> akan langsung muncul pada Company Profile publik. Status <strong>Draft</strong> disembunyikan total dari pengunjung umum.
                        </p>
                        @error('status')
                            <span style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-top: auto; padding-top: 1rem; display: flex; gap: 0.75rem; justify-content: flex-end;">
                        <a href="{{ route('admin.dokumentasi.index') }}" class="btn-dash btn-dash-outline" style="padding: 0.75rem 1.25rem;">
                            Batal
                        </a>
                        <button type="submit" class="btn-submit" style="width: auto; padding: 0.75rem 1.75rem;">
                            Simpan Dokumentasi
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function previewSelectedImage(input) {
            const previewContainer = document.getElementById('imagePreviewContainer');
            const previewImage = document.getElementById('imagePreview');
            const placeholder = document.getElementById('uploadPlaceholder');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.style.display = 'block';
                    placeholder.style.display = 'none';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                previewContainer.style.display = 'none';
                placeholder.style.display = 'block';
            }
        }
    </script>
    @endpush
@endsection
