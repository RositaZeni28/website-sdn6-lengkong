@extends('layouts.dashboard')

@section('title', 'Edit Akun Pengguna — ' . $user->nama)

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
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--secondary);">
                    <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                    <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                </svg>
                Perbarui Akun Pengguna — {{ $user->nama }}
            </h2>
            <span class="role-pill {{ $user->role }}">
                {{ str_replace('_', ' ', $user->role) }}
            </span>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" id="editUserForm">
            @csrf
            @method('PUT')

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
                            style="padding-left: 1rem;" 
                            value="{{ old('nama', $user->nama) }}" 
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
                            style="padding-left: 1rem;" 
                            value="{{ old('username', $user->username) }}" 
                            required
                            autocomplete="off"
                        >
                        @error('username')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password Baru (Opsional)</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            placeholder="Biarkan kosong jika tidak diubah"
                            autocomplete="new-password"
                        >
                        <span style="font-size:0.75rem; color:var(--medium); display:block; margin-top:0.25rem;">
                            Biarkan kosong jika tidak ingin mengubah password lama.
                        </span>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="form-control @error('password_confirmation') is-invalid @enderror" 
                            placeholder="Ulangi password baru jika diubah"
                            autocomplete="new-password"
                        >
                        <span style="font-size:0.75rem; color:var(--medium); display:block; margin-top:0.25rem;">
                            Wajib diisi jika Anda memasukkan password baru di samping.
                        </span>
                        @error('password_confirmation')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="role" class="form-label">Peran (Role) Sistem <span style="color:var(--danger)">*</span></label>
                        <select id="role" name="role" class="form-control @error('role') is-invalid @enderror" style="padding-left: 1rem;" required onchange="toggleRoleSections(this.value)">
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                            <option value="guru" {{ old('role', $user->role) == 'guru' ? 'selected' : '' }}>Guru / Tenaga Pendidik</option>
                            <option value="kepala_sekolah" {{ old('role', $user->role) == 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                            <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>Peserta Didik (Siswa)</option>
                        </select>
                        @error('role')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- 2. Data Khusus Guru (Muncul jika Role == guru) --}}
            <div id="sectionGuru" style="background: #eef8ff; border: 1px solid #bae6fd; padding: 1.25rem; border-radius: 0.75rem; margin-bottom: 1.5rem; display: {{ old('role', $user->role) === 'guru' ? 'block' : 'none' }};">
                <h3 style="font-family: var(--font-heading); font-size: 0.95rem; font-weight: 700; color: #0369a1; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.04em;">
                    2. Profil Pendidik &amp; Penugasan Kelas Guru
                </h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label for="nip" class="form-label">NIP</label>
                        <input type="text" id="nip" name="nip" class="form-control" style="padding-left: 1rem;" value="{{ old('nip', $user->guru?->nip) }}" placeholder="19850101XXXXXXXXXX">
                    </div>

                    <div class="form-group">
                        <label for="jabatan" class="form-label">Jabatan / Tugas</label>
                        <input type="text" id="jabatan" name="jabatan" class="form-control" style="padding-left: 1rem;" value="{{ old('jabatan', $user->guru?->jabatan ?? 'Guru Kelas') }}">
                    </div>

                    <div class="form-group">
                        <label for="id_kelas_guru" class="form-label">Penugasan Kelas (E-Course)</label>
                        <select id="id_kelas_guru" name="id_kelas_guru" class="form-control" style="padding-left: 1rem;">
                            <option value="">-- Tanpa Penugasan Kelas --</option>
                            @php
                                $currentKelasId = $user->guru?->penugasan?->first()?->id_kelas;
                            @endphp
                            @foreach ($kelasList as $kls)
                                <option value="{{ $kls->id_kelas }}" {{ old('id_kelas_guru', $currentKelasId) == $kls->id_kelas ? 'selected' : '' }}>
                                    {{ $kls->nama_kelas }} (Tingkat {{ $kls->tingkat }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="mata_pelajaran" class="form-label">Mata Pelajaran</label>
                        @php
                            $currentMapel = $user->guru?->penugasan?->first()?->mata_pelajaran;
                        @endphp
                        <input type="text" id="mata_pelajaran" name="mata_pelajaran" class="form-control" style="padding-left: 1rem;" value="{{ old('mata_pelajaran', $currentMapel) }}" placeholder="Contoh: Tematik, Matematika, IPAS">
                    </div>
                </div>
            </div>

            {{-- 3. Data Khusus Siswa (Muncul jika Role == siswa) --}}
            <div id="sectionSiswa" style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 1.25rem; border-radius: 0.75rem; margin-bottom: 1.5rem; display: {{ old('role', $user->role) === 'siswa' ? 'block' : 'none' }};">
                <h3 style="font-family: var(--font-heading); font-size: 0.95rem; font-weight: 700; color: #15803d; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.04em;">
                    2. Profil Akademik &amp; Kelas Siswa
                </h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label for="id_kelas_siswa" class="form-label">Penempatan Kelas</label>
                        <select id="id_kelas_siswa" name="id_kelas_siswa" class="form-control" style="padding-left: 1rem;">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($kelasList as $kls)
                                <option value="{{ $kls->id_kelas }}" {{ old('id_kelas_siswa', $user->siswa?->id_kelas) == $kls->id_kelas ? 'selected' : '' }}>
                                    {{ $kls->nama_kelas }} (Tingkat {{ $kls->tingkat }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nisn" class="form-label">NISN (10 Digit)</label>
                        <input type="text" id="nisn" name="nisn" class="form-control @error('nisn') is-invalid @enderror" style="padding-left: 1rem;" value="{{ old('nisn', $user->siswa?->nisn) }}" placeholder="0123456789" maxlength="20">
                        @error('nisn')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nis" class="form-label">NIS Sekolah</label>
                        <input type="text" id="nis" name="nis" class="form-control" style="padding-left: 1rem;" value="{{ old('nis', $user->siswa?->nis) }}" placeholder="Contoh: 2026001">
                    </div>

                    <div class="form-group">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir', $user->siswa?->tanggal_lahir) }}">
                        @error('tanggal_lahir')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nama_wali" class="form-label">Nama Orang Tua / Wali</label>
                        <input type="text" id="nama_wali" name="nama_wali" class="form-control" style="padding-left: 1rem;" value="{{ old('nama_wali', $user->siswa?->nama_wali) }}">
                    </div>

                    <div class="form-group">
                        <label for="no_telepon_wali" class="form-label">No. Telepon / WhatsApp Wali</label>
                        <input type="text" id="no_telepon_wali" name="no_telepon_wali" class="form-control" style="padding-left: 1rem;" value="{{ old('no_telepon_wali', $user->siswa?->no_telepon_wali) }}">
                    </div>
                </div>

                <div class="form-group" style="margin-top: 0.5rem;">
                    <label for="alamat" class="form-label">Alamat Tempat Tinggal</label>
                    <textarea id="alamat" name="alamat" rows="2" class="form-control" style="padding-left: 1rem;">{{ old('alamat', $user->siswa?->alamat) }}</textarea>
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <a href="{{ route('admin.users.index') }}" class="btn-view-site">Batal</a>
                <button type="submit" class="btn-submit" style="width: auto; padding: 0.75rem 2rem;">
                    Simpan Perubahan Akun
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
    </script>
    @endpush
@endsection
