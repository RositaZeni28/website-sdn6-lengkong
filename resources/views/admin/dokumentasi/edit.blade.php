@extends('layouts.dashboard')

@section('title', 'Edit Dokumentasi — ' . $dokumentasi->judul)

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <a href="{{ route('admin.dokumentasi.show', $dokumentasi->id_dokumentasi) }}" style="display: inline-flex; align-items: center; gap: 0.4rem; color: var(--primary); text-decoration: none; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">
                &larr; Kembali ke Detail Dokumentasi
            </a>
            <h1 style="font-family: var(--font-heading); font-size: 1.75rem; font-weight: 800; color: var(--dark); margin: 0;">
                Edit Dokumentasi Sekolah
            </h1>
            <p style="font-size: 0.9rem; color: var(--medium); margin-top: 0.25rem;">
                Perbarui narasi, foto, tanggal kegiatan, atau status publikasi dokumentasi.
            </p>
        </div>
    </div>

    <div class="dash-card">
        <form method="POST" action="{{ route('admin.dokumentasi.update', $dokumentasi->id_dokumentasi) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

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
                            value="{{ old('judul', $dokumentasi->judul) }}"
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
                                @foreach ($kategoriList as $kat)
                                    <option value="{{ $kat }}" {{ old('kategori', $dokumentasi->kategori) === $kat ? 'selected' : '' }}>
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
                                value="{{ old('tanggal_kegiatan', $dokumentasi->tanggal_kegiatan?->format('Y-m-d')) }}"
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
                        >{{ old('ringkasan', $dokumentasi->ringkasan) }}</textarea>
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
                            required
                        >{{ old('deskripsi', $dokumentasi->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <span style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Kolom Kanan: Foto & Status --}}
                <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                    <div>
                        <label class="form-label" style="font-weight: 700;">
                            Foto Saat Ini
                        </label>
                        <div style="border-radius: var(--radius-md); overflow: hidden; border: 1px solid #e2e8f0; background: #f8fafc; max-height: 220px; box-shadow: 0 4px 10px rgba(0,0,0,0.06);">
                            <img src="{{ $dokumentasi->gambar_url }}" alt="{{ $dokumentasi->judul }}" style="width: 100%; height: 200px; object-fit: cover;">
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="gambar" style="font-weight: 700;">
                            Ganti Foto (Kosongkan jika tidak ingin mengubah)
                        </label>
                        <div style="border: 2px dashed #cbd5e1; border-radius: var(--radius-md); padding: 1.25rem; text-align: center; background: #f8fafc;">
                            <div id="newImagePreviewContainer" style="display: none; margin-bottom: 0.75rem;">
                                <span style="display: block; font-size: 0.75rem; color: var(--primary); font-weight: 700; margin-bottom: 0.25rem;">Pratinjau Foto Pengganti:</span>
                                <img id="newImagePreview" src="" alt="Pratinjau Foto Pengganti" style="max-height: 180px; width: 100%; object-fit: cover; border-radius: 6px; border: 1px solid #38bdf8;">
                            </div>

                            <input 
                                type="file" 
                                id="gambar" 
                                name="gambar" 
                                class="form-control @error('gambar') is-invalid @enderror" 
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                style="padding: 0.5rem;"
                                onchange="previewEditImage(this)"
                            >
                            <span style="font-size: 0.72rem; color: var(--medium); display: block; margin-top: 0.4rem;">
                                Format: JPG, JPEG, PNG, WEBP (Maksimal 5 MB)
                            </span>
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
                            value="{{ old('caption_gambar', $dokumentasi->caption_gambar) }}"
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
                            <option value="published" {{ old('status', $dokumentasi->status) === 'published' ? 'selected' : '' }}>
                                🌐 Dipublikasikan (Tampil di Website Publik)
                            </option>
                            <option value="draft" {{ old('status', $dokumentasi->status) === 'draft' ? 'selected' : '' }}>
                                📝 Draft (Disimpan sebagai draf, tidak tampil untuk publik)
                            </option>
                        </select>
                        <p style="font-size: 0.78rem; color: var(--medium); margin-top: 0.5rem; line-height: 1.4;">
                            * Mengubah status menjadi <strong>Draft</strong> akan langsung menyembunyikan dokumentasi ini dari Company Profile publik.
                        </p>
                        @error('status')
                            <span style="color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-top: auto; padding-top: 1rem; display: flex; gap: 0.75rem; justify-content: flex-end;">
                        <a href="{{ route('admin.dokumentasi.show', $dokumentasi->id_dokumentasi) }}" class="btn-dash btn-dash-outline" style="padding: 0.75rem 1.25rem;">
                            Batal
                        </a>
                        <button type="submit" class="btn-submit" style="width: auto; padding: 0.75rem 1.75rem;">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function previewEditImage(input) {
            const previewContainer = document.getElementById('newImagePreviewContainer');
            const previewImage = document.getElementById('newImagePreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                previewContainer.style.display = 'none';
            }
        }
    </script>
    @endpush
@endsection
