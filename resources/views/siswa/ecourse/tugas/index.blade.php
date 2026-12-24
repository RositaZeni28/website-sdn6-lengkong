@extends('layouts.dashboard')

@section('title', 'Tugas Kelas ' . $kelas->nama_kelas . ' — E-Course Siswa')

@section('content')
    <div class="dash-banner" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
        <div class="banner-content">
            <span class="banner-tag" style="background: rgba(255, 255, 255, 0.2);">
                Tugas &amp; Evaluasi • {{ $kelas->nama_kelas }}
            </span>
            <h1 class="banner-title">Daftar Tugas Kelas {{ $kelas->nama_kelas }}</h1>
            <p class="banner-sub">
                Periksa daftar pekerjaan rumah dan latihan mandiri. Pastikan mengumpulkan jawaban Anda sebelum batas waktu berakhir.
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
        <form method="GET" action="{{ route('siswa.ecourse.tugas.index') }}">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 110px; gap: 1rem; align-items: end;">
                <div>
                    <label class="form-label" for="q">Pencarian Tugas</label>
                    <input type="text" id="q" name="q" class="form-control" placeholder="Cari judul tugas..." value="{{ request('q') }}">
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

    {{-- Table Tugas Siswa --}}
    <div class="dash-card">
        <div class="card-header-dash">
            <h2 class="card-title-dash">
                Daftar Tugas Kelas ({{ $tugasList->total() }})
            </h2>
        </div>

        @if($tugasList->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem; color: var(--medium);">
                <p style="font-size: 1.05rem; font-weight: 700; margin-bottom: 0.35rem;">Tidak ada tugas aktif saat ini.</p>
                <p style="font-size: 0.875rem;">Tetap semangat belajar dan pantau berkala pengumuman dari bapak/ibu guru.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Judul Tugas</th>
                            <th>Tenggat Waktu</th>
                            <th>Status Saya</th>
                            <th>Nilai Anda</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tugasList as $t)
                            @php
                                $pengumpulan = $pengumpulanMap->get($t->id_tugas);
                            @endphp
                            <tr>
                                <td>
                                    <span class="role-pill guru" style="font-size:0.7rem;">{{ $t->mata_pelajaran }}</span>
                                    <div style="font-size:0.75rem; color:var(--medium); margin-top:2px;">
                                        {{ $t->guru->nama_guru ?? 'Guru' }}
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('siswa.ecourse.tugas.show', $t) }}" style="font-weight: 700; color: var(--dark); text-decoration: none;">
                                        {{ $t->judul }}
                                    </a>
                                    @if($t->file_lampiran)
                                        <div style="font-size: 0.75rem; color: var(--primary); font-weight: 600;">
                                            📎 Ada lampiran soal
                                        </div>
                                    @endif
                                </td>
                                <td style="font-size: 0.825rem;">
                                    @if($t->tenggat_waktu)
                                        <div style="font-weight: 700; color: {{ $t->tenggat_waktu->isPast() ? 'var(--danger)' : 'var(--dark)' }};">
                                            {{ $t->tenggat_waktu->format('d/m/Y, H:i') }} WIB
                                        </div>
                                        <div style="font-size: 0.725rem; color: var(--medium);">
                                            {{ $t->tenggat_waktu->diffForHumans() }}
                                        </div>
                                    @else
                                        <span style="color: var(--medium);">Tanpa batas waktu</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$pengumpulan)
                                        <span class="role-pill" style="background:#fef3c7; color:#b45309; font-size:0.7rem;">
                                            Belum Dikumpulkan
                                        </span>
                                    @elseif($pengumpulan->status === 'dinilai')
                                        <span class="role-pill siswa" style="font-size:0.7rem;">
                                            Sudah Dinilai
                                        </span>
                                    @elseif($pengumpulan->status === 'terlambat')
                                        <span class="role-pill admin" style="font-size:0.7rem;">
                                            Terkirim Terlambat
                                        </span>
                                    @else
                                        <span class="role-pill" style="background:#dcfce7; color:#15803d; font-size:0.7rem;">
                                            Menunggu Penilaian
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($pengumpulan && $pengumpulan->nilai !== null)
                                        <div style="font-family: var(--font-heading); font-size: 1.15rem; font-weight: 800; color: #16a34a;">
                                            {{ $pengumpulan->nilai }} <span style="font-size: 0.75rem; color: var(--medium); font-weight: normal;">/ {{ $t->poin_maksimal }}</span>
                                        </div>
                                    @else
                                        <span style="color: var(--light); font-weight: 700;">-</span>
                                    @endif
                                </td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <a href="{{ route('siswa.ecourse.tugas.show', $t) }}" class="btn-submit" style="padding: 0.4rem 0.85rem; font-size: 0.75rem; text-decoration: none; background: {{ $pengumpulan ? 'linear-gradient(135deg, #0284c7 0%, #0369a1 100%)' : 'linear-gradient(135deg, #16a34a 0%, #15803d 100%)' }};">
                                        {{ $pengumpulan ? 'Lihat Jawaban & Nilai' : 'Kumpulkan Tugas' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1.25rem;">
                {{ $tugasList->links('partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
