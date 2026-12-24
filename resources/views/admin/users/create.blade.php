@extends('layouts.dashboard')

@section('title', 'Tambah Akun Pengguna Baru')

@section('content')
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('admin.users.index') }}" class="btn-view-site" style="display:inline-flex;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
            </svg>
            Kembali ke Manajemen Akun
        </a>
    </div>

    <div class="dash-card" style="max-width: 860px; margin: 0 auto;">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--primary);">
                    <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z" />
                </svg>
                Tambah Akun Pengguna Baru
            </h2>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" id="createUserForm">
            @csrf

            {{-- 1. Kredensial Akun Utama --}}
            <div style="background: var(--bg-body); padding: 1.25rem; border-radius: 0.75rem; margin-bottom: 1.5rem;">
                <h3 style="font-family: var(--font-heading); font-size: 0.95rem; font-weight: 700; color: var(--dark); margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.04em;">
                    1. Identitas Kredensial Login
                </h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem;">
                    <div class="form-group">
                        <label for="nama" class="form-label">Nama Lengkap <span style="color:var(--danger)">*</span></label>
                        <input 
                            type="text" 
                            id="nama" 
                            name="nama" 
                            class="form-control @error('nama') is-invalid @enderror" 
                            value="{{ old('nama') }}" 
                            placeholder="Contoh: Budi Santoso, S.Pd."
                            required
                        >
                        @error('nama')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="username" class="form-label">Username Login <span style="color:var(--danger)">*</span></label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            class="form-control @error('username') is-invalid @enderror" 
                            value="{{ old('username') }}" 
                            placeholder="Contoh: budi_santoso"
                            required
                            autocomplete="off"
                        >
                        <span style="font-size:0.75rem; color:var(--medium); display:block; margin-top:0.25rem;">
                            Unik, minimal 3 karakter (hanya huruf, angka, _, atau -).
                        </span>
                        @error('username')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password <span style="color:var(--danger)">*</span></label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            placeholder="Minimal 6 karakter"
                            required
                            autocomplete="new-password"
                        >
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password <span style="color:var(--danger)">*</span></label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="form-control @error('password_confirmation') is-invalid @enderror" 
                            placeholder="Ulangi password di samping"
                            required
                            autocomplete="new-password"
                        >
                        <span style="font-size:0.75rem; color:var(--medium); display:block; margin-top:0.25rem;">
                            Pastikan sama persis dengan password di samping.
                        </span>
                        @error('password_confirmation')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label for="role" class="form-label">Peran (Role) Sistem <span style="color:var(--danger)">*</span></label>
                        <select id="role" name="role" class="form-control @error('role') is-invalid @enderror" required onchange="toggleRoleSections(this.value)">
                            <option value="">-- Pilih Peran Akun --</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                            <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru / Tenaga Pendidik</option>
                            <option value="kepala_sekolah" {{ old('role') == 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                            <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Peserta Didik (Siswa)</option>
                        </select>
                        @error('role')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- 2. Data Khusus Guru (Muncul jika Role == guru) --}}
            <div id="sectionGuru" style="background: #eef8ff; border: 1px solid #bae6fd; padding: 1.25rem; border-radius: 0.75rem; margin-bottom: 1.5rem; display: none;">
                <h3 style="font-family: var(--font-heading); font-size: 0.95rem; font-weight: 700; color: #0369a1; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.04em;">
                    2. Profil Pendidik &amp; Penugasan Kelas Guru
                </h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label for="nip" class="form-label">NIP (Opsional)</label>
                        <input type="text" id="nip" name="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip') }}" placeholder="19850101XXXXXXXXXX">
                        @error('nip')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="jabatan" class="form-label">Jabatan / Tugas</label>
                        <input type="text" id="jabatan" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan', 'Guru Kelas') }}" placeholder="Contoh: Guru Kelas, Guru PJOK">
                        @error('jabatan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="id_kelas_guru" class="form-label">Penugasan Kelas (E-Course)</label>
                        <select id="id_kelas_guru" name="id_kelas_guru" class="form-control @error('id_kelas_guru') is-invalid @enderror">
                            <option value="">-- Tanpa Penugasan Kelas --</option>
                            @foreach ($kelasList as $kls)
                                <option value="{{ $kls->id_kelas }}" {{ old('id_kelas_guru') == $kls->id_kelas ? 'selected' : '' }}>
                                    {{ $kls->nama_kelas }} (Tingkat {{ $kls->tingkat }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_kelas_guru')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="mata_pelajaran" class="form-label">Mata Pelajaran</label>
                        <input type="text" id="mata_pelajaran" name="mata_pelajaran" class="form-control @error('mata_pelajaran') is-invalid @enderror" value="{{ old('mata_pelajaran') }}" placeholder="Contoh: Tematik, Matematika, IPAS">
                        @error('mata_pelajaran')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- 3. Data Khusus Siswa (Muncul jika Role == siswa) --}}
            <div id="sectionSiswa" style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 1.25rem; border-radius: 0.75rem; margin-bottom: 1.5rem; display: none;">
                <h3 style="font-family: var(--font-heading); font-size: 0.95rem; font-weight: 700; color: #15803d; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.04em;">
                    2. Profil Akademik &amp; Kelas Siswa
                </h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label for="id_kelas_siswa" class="form-label">Penempatan Kelas</label>
                        <select id="id_kelas_siswa" name="id_kelas_siswa" class="form-control @error('id_kelas_siswa') is-invalid @enderror">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($kelasList as $kls)
                                <option value="{{ $kls->id_kelas }}" {{ old('id_kelas_siswa') == $kls->id_kelas ? 'selected' : '' }}>
                                    {{ $kls->nama_kelas }} (Tingkat {{ $kls->tingkat }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_kelas_siswa')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nisn" class="form-label">NISN (10 Digit)</label>
                        <input type="text" id="nisn" name="nisn" class="form-control @error('nisn') is-invalid @enderror" value="{{ old('nisn') }}" placeholder="0123456789" maxlength="20">
                        @error('nisn')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nis" class="form-label">NIS Sekolah</label>
                        <input type="text" id="nis" name="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis') }}" placeholder="Contoh: 2026001">
                        @error('nis')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir') }}">
                        @error('tanggal_lahir')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nama_wali" class="form-label">Nama Orang Tua / Wali</label>
                        <input type="text" id="nama_wali" name="nama_wali" class="form-control @error('nama_wali') is-invalid @enderror" value="{{ old('nama_wali') }}" placeholder="Nama wali peserta didik">
                        @error('nama_wali')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="no_telepon_wali" class="form-label">No. Telepon / WhatsApp Wali</label>
                        <input type="text" id="no_telepon_wali" name="no_telepon_wali" class="form-control @error('no_telepon_wali') is-invalid @enderror" value="{{ old('no_telepon_wali') }}" placeholder="08xxxxxxxxxx">
                        @error('no_telepon_wali')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group" style="margin-top: 0.5rem;">
                    <label for="alamat" class="form-label">Alamat Tempat Tinggal</label>
                    <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat lengkap siswa...">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <a href="{{ route('admin.users.index') }}" class="btn-view-site">Batal</a>
                <button type="submit" id="btnSubmitUser" class="btn-submit" style="width: auto; padding: 0.75rem 2rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                    </svg>
                    Simpan Akun Pengguna
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function toggleRoleSections(role) {
            const sectionGuru = document.getElementById('sectionGuru');
            const sectionSiswa = document.getElementById('sectionSiswa');

            if (role === 'guru') {
                sectionGuru.style.display = 'block';
                sectionSiswa.style.display = 'none';
            } else if (role === 'siswa') {
                sectionGuru.style.display = 'none';
                sectionSiswa.style.display = 'block';
            } else {
                sectionGuru.style.display = 'none';
                sectionSiswa.style.display = 'none';
            }
        }

        // Jalankan saat halaman dibuka (misal saat validasi gagal dan form me-reload)
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            if (roleSelect && roleSelect.value) {
                toggleRoleSections(roleSelect.value);
            }

            const form = document.getElementById('createUserForm');
            const submitBtn = document.getElementById('btnSubmitUser');

            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `
                        <svg style="animation: spin 1s linear infinite; margin-right: 0.5rem;" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24">
                            <circle style="opacity: 0.25;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path style="opacity: 0.75;" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        Menyimpan Akun...
                    `;
                });
            }
        });
    </script>
    <style>
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
    @endpush
@endsection
