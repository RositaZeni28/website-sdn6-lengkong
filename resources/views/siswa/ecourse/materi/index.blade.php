@extends('layouts.dashboard')

@section('title', 'Materi Pembelajaran Kelas ' . $kelas->nama_kelas . ' — E-Course Siswa')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                Perpustakaan Modul • {{ $kelas->nama_kelas }}
            </span>
            <h1 class="banner-title">Materi Pelajaran {{ $kelas->nama_kelas }}</h1>
            <p class="banner-sub">
                Akses kumpulan modul bahan ajar, presentasi, lembar kerja siswa, dan video pembelajaran resmi dari bapak/ibu guru.
            </p>
        </div>
        <div>
            <a href="{{ route('siswa.ecourse.index') }}" class="btn-submit" style="background:#ffffff; color:#15803d; text-decoration:none; font-weight:700;">
                &larr; Beranda E-Course
            </a>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="dash-card">
        <form method="GET" action="{{ route('siswa.ecourse.materi.index') }}">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 110px; gap: 1rem; align-items: end;">
                <div>
                    <label class="form-label" for="q">Pencarian Materi</label>
                    <input type="text" id="q" name="q" class="form-control" placeholder="Cari judul materi..." value="{{ request('q') }}">
                </div>

                <div>
                    <label class="form-label" for="mapel">Mata Pelajaran</label>
                    <select id="mapel" name="mapel" class="form-control">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach ($mapelList as $mp)
                            <option value="{{ $mp }}" {{ request('mapel') == $mp ? 'selected' : '' }}>
                                {{ $mp }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-submit" style="width: 100%; padding: 0.65rem 1rem; background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Grid Materi --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                Daftar Bahan Ajar ({{ $materiList->total() }})
            </h2>
        </div>

        @if($materiList->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem; color: var(--medium);">
                <p style="font-size: 1.05rem; font-weight: 700; margin-bottom: 0.35rem;">Belum ada materi pelajaran yang tersedia.</p>
                <p style="font-size: 0.875rem;">Materi yang dipublikasikan oleh bapak/ibu guru akan tampil secara otomatis di halaman ini.</p>
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem;">
                @foreach ($materiList as $m)
                    <div style="background: var(--white); border: 1px solid #dce8f4; border-radius: var(--radius-md); padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between; box-shadow: var(--shadow-sm); transition: transform 0.2s, box-shadow 0.2s;">
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span class="role-pill guru" style="font-size:0.7rem;">{{ $m->mata_pelajaran }}</span>
                                <span style="font-size:0.7rem; color:var(--medium);">{{ $m->created_at->format('d/m/Y') }}</span>
                            </div>
                            <h3 style="font-family: var(--font-heading); font-size: 1.05rem; font-weight: 800; color: var(--dark); margin-bottom: 0.35rem; line-height: 1.35;">
                                <a href="{{ route('siswa.ecourse.materi.show', $m) }}" style="color:var(--dark); text-decoration:none;">
                                    {{ $m->judul }}
                                </a>
                            </h3>
                            <div style="font-size: 0.775rem; color: var(--medium); margin-bottom: 0.75rem;">
                                Oleh: <strong>{{ $m->guru->nama_guru ?? 'Guru Kelas' }}</strong>
                            </div>
                            @if($m->deskripsi)
                                <p style="font-size: 0.85rem; color: var(--dark-medium); line-height: 1.5; margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ $m->deskripsi }}
                                </p>
                            @endif
                        </div>

                        <div style="border-top: 1px solid #edf2f7; padding-top: 0.85rem; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                            <a href="{{ route('siswa.ecourse.materi.show', $m) }}" class="btn-view-site" style="font-size: 0.8rem; padding: 0.45rem 0.85rem;">
                                Buka Materi
                            </a>
                            @if($m->file_path)
                                <a href="{{ route('siswa.ecourse.materi.download', $m) }}" class="btn-submit" style="font-size: 0.8rem; padding: 0.45rem 0.85rem; text-decoration: none; background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
                                    Unduh Berkas
                                </a>
                            @elseif($m->tautan_eksternal)
                                <a href="{{ $m->tautan_eksternal }}" target="_blank" rel="noopener noreferrer" class="btn-submit" style="font-size: 0.8rem; padding: 0.45rem 0.85rem; text-decoration: none; background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);">
                                    Tonton Video &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 1.5rem;">
                {{ $materiList->links('partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
