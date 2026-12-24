@extends('layouts.dashboard')

@section('title', 'Manajemen Akun Pengguna')

@section('content')
    {{-- Banner Manajemen Akun --}}
    <div class="dash-banner">
        <div class="banner-content">
            <span class="banner-tag">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                    <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd" />
                </svg>
                Otoritas Administrator
            </span>
            <h1 class="banner-title">Manajemen Akun Pengguna</h1>
            <p class="banner-sub">
                Kelola kredensial akun, peranan (role), penugasan kelas guru, dan profil siswa di SD Negeri 6 Lengkong.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.users.create') }}" class="btn-submit" style="white-space:nowrap; text-decoration:none; padding:0.75rem 1.25rem;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Tambah Akun Baru
            </a>
        </div>
    </div>

    {{-- Stats Grid Akun --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM14.25 8.625a3.375 3.375 0 116.75 0 3.375 3.375 0 01-6.75 0zM1.5 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM17.25 19.128l-.001.144a2.25 2.25 0 01-.233.96 10.088 10.088 0 005.06-1.66.75.75 0 00.424-.658 5.625 5.625 0 00-5.25-5.253.75.75 0 00-.75.75c0 .614-.14 1.204-.39 1.74a7.14 7.14 0 011.14 4.317z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value">{{ $stats['total'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon amber">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 00-1.032 0 11.209 11.209 0 01-7.877 3.08.75.75 0 00-.722.515A12.74 12.74 0 002.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 00.374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 00-.722-.516l-.143.001c-2.996 0-5.717-1.17-7.734-3.08zM12 4.223a12.71 12.71 0 004.819 1.956A11.245 11.245 0 0112 19.92a11.245 11.245 0 01-4.819-13.74A12.71 12.71 0 0012 4.223z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Administrator</div>
                <div class="stat-value">{{ $stats['admin'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M11.7 2.805a.75.75 0 01.6 0A60.65 60.65 0 0122.83 8.72a.75.75 0 01-.231 1.337 49.948 49.948 0 00-9.902 3.912l-.003.002c-.114.06-.24.09-.367.09a.75.75 0 01-.367-.09 50.001 50.001 0 00-9.904-3.912.75.75 0 01-.232-1.337A60.653 60.653 0 0111.7 2.805z" />
                    <path d="M13.06 15.473a48.45 48.45 0 017.666-3.282c.134 1.414.22 2.843.255 4.284a.75.75 0 01-.46.711 47.87 47.87 0 00-8.105 4.342.75.75 0 01-.832 0 47.87 47.87 0 00-8.104-4.342.75.75 0 01-.461-.71c.035-1.442.121-2.87.255-4.286A48.4 48.4 0 0110.94 15.473a.75.75 0 00.62 0l.75-.375.75.375z" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Guru &amp; PTK</div>
                <div class="stat-value">{{ $stats['guru'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path fill-rule="evenodd" d="M7.5 5.25a3 3 0 013-3h3a3 3 0 013 3v.205c.933.085 1.857.197 2.774.334 1.454.218 2.476 1.483 2.476 2.917v3.033c0 1.211-.734 2.322-1.863 2.793-1.08.45-2.185.834-3.313 1.152.02.164.03.33.03.496v.928c0 1.205-.724 2.311-1.838 2.788-1.558.667-3.208 1.157-4.916 1.454a.75.75 0 01-.26 0 42.66 42.66 0 01-4.916-1.454C3.474 18.2 2.75 17.094 2.75 15.89v-.928c0-.166.01-.332.03-.496-1.128-.318-2.233-.702-3.313-1.152C-1.663 12.843-2.397 11.732-2.397 10.521V7.489c0-1.434 1.022-2.7 2.476-2.917.917-.137 1.841-.249 2.774-.334V5.25z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Kepala Sekolah</div>
                <div class="stat-value">{{ $stats['kepala_sekolah'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="28" height="28">
                    <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                    <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <div class="stat-label">Peserta Didik</div>
                <div class="stat-value">{{ $stats['siswa'] }}</div>
            </div>
        </div>
    </div>

    {{-- Filter & Search Card --}}
    <div class="dash-card">
        <form method="GET" action="{{ route('admin.users.index') }}">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 120px; gap: 1rem; align-items: end;">
                <div>
                    <label class="form-label" for="q">Pencarian Nama / Username</label>
                    <input 
                        type="text" 
                        id="q" 
                        name="q" 
                        class="form-control" 
                        style="padding-left: 1rem;" 
                        placeholder="Ketik nama atau username..."
                        value="{{ request('q') }}"
                    >
                </div>

                <div>
                    <label class="form-label" for="role">Peran (Role)</label>
                    <select id="role" name="role" class="form-control" style="padding-left: 1rem;">
                        <option value="">Semua Peran</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                        <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="kepala_sekolah" {{ request('role') == 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                        <option value="siswa" {{ request('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                    </select>
                </div>

                <div>
                    <label class="form-label" for="kelas">Kelas Siswa / Penugasan</label>
                    <select id="kelas" name="kelas" class="form-control" style="padding-left: 1rem;">
                        <option value="">Semua Kelas</option>
                        @foreach ($kelasList as $kls)
                            <option value="{{ $kls->id_kelas }}" {{ request('kelas') == $kls->id_kelas ? 'selected' : '' }}>
                                {{ $kls->nama_kelas }} (Tingkat {{ $kls->tingkat }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-submit" style="width: 100%; padding: 0.75rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                        </svg>
                        Filter
                    </button>
                </div>
            </div>

            @if(request()->anyFilled(['q', 'role', 'kelas']))
                <div style="margin-top: 0.85rem;">
                    <a href="{{ route('admin.users.index') }}" style="font-size: 0.825rem; color: var(--danger); text-decoration: none; font-weight: 600;">
                        ✕ Reset Filter Pencarian
                    </a>
                </div>
            @endif
        </form>
    </div>

    {{-- Tabel Akun Pengguna --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="color: var(--primary);">
                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                </svg>
                Daftar Pengguna Sistem
            </h2>
            <div style="font-size: 0.825rem; color: var(--medium); font-weight: 600;">
                Halaman {{ $users->currentPage() }} dari {{ $users->lastPage() }} (Total {{ $users->total() }} Akun)
            </div>
        </div>

        @if($users->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">👥</div>
                <h3 style="font-family: var(--font-heading); color: var(--dark); font-size: 1.15rem;">Tidak ada pengguna yang cocok</h3>
                <p style="color: var(--medium); font-size: 0.875rem; margin-bottom: 1.5rem;">
                    Coba sesuaikan kata kunci pencarian atau filter peran yang dipilih.
                </p>
                <a href="{{ route('admin.users.create') }}" class="btn-submit" style="display:inline-flex; width:auto; text-decoration:none;">
                    + Tambah Pengguna Baru
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="dash-table" style="min-width: 860px;">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Username</th>
                            <th>Peran (Role)</th>
                            <th>Profil / Penugasan</th>
                            <th>Terdaftar</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div class="user-avatar" style="width: 36px; height: 36px; font-size: 0.9rem; flex-shrink: 0;">
                                            {{ strtoupper(substr($u->nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 700; color: var(--dark);">
                                                {{ $u->nama }}
                                                @if($u->id_user === Auth::id())
                                                    <span style="font-size: 0.7rem; color: var(--accent); background: #dcfce7; padding: 0.1rem 0.4rem; border-radius: 0.3rem; margin-left: 0.3rem;">
                                                        Anda
                                                    </span>
                                                @endif
                                            </div>
                                            <div style="font-size: 0.75rem; color: var(--medium);">
                                                ID: #{{ $u->id_user }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <code>{{ $u->username }}</code>
                                </td>
                                <td>
                                    <span class="role-pill {{ $u->role }}">
                                        {{ str_replace('_', ' ', $u->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if($u->role === 'guru')
                                        <div style="font-size: 0.825rem; font-weight: 600; color: var(--dark-medium);">
                                            {{ $u->guru->jabatan ?? 'Guru' }}
                                        </div>
                                        @if($u->guru && $u->guru->penugasan->isNotEmpty())
                                            <div style="font-size: 0.75rem; color: var(--primary);">
                                                Mengajar: {{ $u->guru->penugasan->map(fn($p) => $p->kelas->nama_kelas ?? '')->filter()->implode(', ') }}
                                            </div>
                                        @endif
                                        @if($u->guru?->nip)
                                            <div style="font-size: 0.75rem; color: var(--medium);">NIP: {{ $u->guru->nip }}</div>
                                        @endif
                                    @elseif($u->role === 'siswa')
                                        <div style="font-size: 0.825rem; font-weight: 700; color: var(--accent);">
                                            {{ $u->siswa?->kelas?->nama_kelas ?? 'Belum ada kelas' }}
                                        </div>
                                        @if($u->siswa?->nisn)
                                            <div style="font-size: 0.75rem; color: var(--medium);">NISN: {{ $u->siswa->nisn }}</div>
                                        @endif
                                    @elseif($u->role === 'kepala_sekolah')
                                        <div style="font-size: 0.825rem; color: var(--dark-medium);">Pimpinan Lembaga</div>
                                    @else
                                        <div style="font-size: 0.825rem; color: var(--dark-medium);">Pengelola Sistem</div>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size: 0.8rem; color: var(--medium);">
                                        {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; align-items: center; gap: 0.4rem;">
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.users.edit', $u) }}" class="btn-view-site" style="padding: 0.35rem 0.65rem; font-size: 0.75rem; color: #d97706; border-color: #fde68a;" title="Edit data akun">
                                            Edit
                                        </a>

                                        {{-- Tombol Hapus (Dilindungi dari hapus akun sendiri atau admin terakhir) --}}
                                        @if($u->id_user !== Auth::id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pengguna {{ $u->nama }} ({{ $u->username }})? Data arsip akan diamankan ke akun Anda.');" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-logout" style="padding: 0.35rem 0.65rem; font-size: 0.75rem;" title="Hapus akun pengguna">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn-logout" style="padding: 0.35rem 0.65rem; font-size: 0.75rem; opacity: 0.5; cursor: not-allowed;" title="Anda tidak dapat menghapus akun Anda sendiri" disabled>
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination Links --}}
            <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid #edf2f7;">
                {{ $users->links('partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
