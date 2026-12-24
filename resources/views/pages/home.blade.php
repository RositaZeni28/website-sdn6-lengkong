@extends('layouts.app')

@section('title', 'SD Negeri 6 Lengkong – Beranda Resmi')
@section('meta_description', 'Website resmi SD Negeri 6 Lengkong, Kec. Rakit, Kab. Banjarnegara. Mewujudkan murid yang Spiritual Religius, Tegas Empati, Kritis Intelektual, Aktif, Peduli Lingkungan, Inklusif, dan Kreatif (SITEKI APIK).')

@section('content')

{{-- ======================================
     SECTION 1: HERO
====================================== --}}
<section class="hero-section" id="beranda">
    <div class="hero-bg-overlay"></div>
    <div class="hero-particles" aria-hidden="true">
        <span class="particle p1">📚</span>
        <span class="particle p2">⭐</span>
        <span class="particle p3">🎓</span>
        <span class="particle p4">✏️</span>
        <span class="particle p5">🏆</span>
        <span class="particle p6">🌟</span>
    </div>

    <div class="hero-content">
        <div class="hero-badge">
            <span>🏫</span>
            <span>NPSN: {{ $sekolah['npsn'] }} • Sekolah Dasar Negeri</span>
        </div>
        <h1 class="hero-title">
            {{ $sekolah['nama'] }}
        </h1>
        <p class="hero-subtitle">
            Mewujudkan generasi penerus yang berkarakter <strong>SITEKI APIK</strong> (Spiritual Religius, Tegas Empati, Kritis Intelektual, Aktif, Peduli Lingkungan, Inklusif, dan Kreatif) dalam lingkungan belajar yang aman, ramah, dan berkualitas.
        </p>
        <div class="hero-actions">
            <a href="#profil" class="btn-hero-primary">
                <span>Profil Sekolah</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                    <path fill-rule="evenodd" d="M5.22 14.78a.75.75 0 001.06 0l7.22-7.22v5.69a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75h-7.5a.75.75 0 000 1.5h5.69l-7.22 7.22a.75.75 0 000 1.06z" clip-rule="evenodd"/>
                </svg>
            </a>
            <a href="#kontak" class="btn-hero-secondary">
                Hubungi Kami
            </a>
        </div>

        {{-- Hero Stats: Real data from Dapodik --}}
        <div class="hero-stats">
            <div class="hero-stat-item">
                <span class="stat-number">{{ $statistik['total_siswa'] }}</span>
                <span class="stat-label">Peserta Didik</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat-item">
                <span class="stat-number">{{ $statistik['total_guru_staf'] }}</span>
                <span class="stat-label">Pendidik &amp; Tenaga Kependidikan</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat-item">
                <span class="stat-number">{{ $statistik['total_rombel'] }}</span>
                <span class="stat-label">Rombongan Belajar</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat-item">
                <span class="stat-number">1984</span>
                <span class="stat-label">Tahun Berdiri</span>
            </div>
        </div>
        <p class="hero-stats-disclaimer">✓ Data resmi terverifikasi berdasarkan Dapodik SD Negeri 6 Lengkong.</p>
    </div>

    {{-- Hero Visual Card with Official Logo --}}
    <div class="hero-image-wrapper">
        <div class="hero-image-card" style="background: linear-gradient(145deg, rgba(255,255,255,0.98), rgba(232,242,251,0.95)); border: 2px solid rgba(255,255,255,0.8); box-shadow: 0 20px 40px rgba(18,78,138,0.25); border-radius: 24px; padding: 2.5rem 2rem; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1.25rem;">
            <div style="width: 140px; height: 140px; background: white; border-radius: 50%; padding: 10px; box-shadow: 0 8px 24px rgba(26,111,196,0.18); display: flex; align-items: center; justify-content: center;">
                <img src="{{ asset('images/logo.png') }}" alt="Lambang Resmi SD Negeri 6 Lengkong" style="width: 100%; height: 100%; object-fit: contain;">
            </div>
            <div>
                <h3 style="font-family: var(--font-heading); font-size: 1.35rem; color: var(--primary-dark); font-weight: 800; margin-bottom: 0.25rem;">
                    {{ $sekolah['nama'] }}
                </h3>
                <p style="font-size: 0.85rem; color: var(--medium); font-weight: 600;">
                    Kecamatan {{ $sekolah['kecamatan'] }}, Kabupaten {{ $sekolah['kabupaten'] }}
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; justify-content: center;">
                <span style="display: inline-block; background: var(--primary-pale); color: var(--primary-dark); font-size: 0.75rem; font-weight: 700; padding: 0.35rem 0.75rem; border-radius: 20px;">
                    🏛️ Sekolah Dasar Negeri
                </span>
                <span style="display: inline-block; background: #eafaf1; color: #1e8449; font-size: 0.75rem; font-weight: 700; padding: 0.35rem 0.75rem; border-radius: 20px;">
                    ✨ Kurikulum Merdeka
                </span>
            </div>
            <p style="font-size: 0.8rem; color: var(--medium); line-height: 1.5; margin: 0; max-width: 280px;">
                Membina generasi unggul sejak 1984 di bawah naungan Dinas Pendidikan, Kepemudaan, dan Olahraga Kabupaten Banjarnegara.
            </p>
        </div>
    </div>

    <div class="hero-scroll-indicator" aria-hidden="true">
        <a href="#profil" class="scroll-down-btn">
            <span>Gulir ke bawah</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20">
                <path fill-rule="evenodd" d="M10 3a.75.75 0 01.75.75v10.638l3.96-4.158a.75.75 0 111.08 1.04l-5.25 5.5a.75.75 0 01-1.08 0l-5.25-5.5a.75.75 0 111.08-1.04l3.96 4.158V3.75A.75.75 0 0110 3z" clip-rule="evenodd"/>
            </svg>
        </a>
    </div>
</section>

{{-- ======================================
     SECTION 2: PROFIL SEKOLAH
====================================== --}}
<section class="section profil-section" id="profil">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">🏫 Profil Kami</div>
            <h2 class="section-title">Profil Sekolah</h2>
            <p class="section-subtitle">Identitas resmi dan gambaran umum SD Negeri 6 Lengkong berdasarkan data pokok pendidikan</p>
        </div>

        <div class="profil-grid">
            {{-- Kartu Identitas Sekolah --}}
            <div class="profil-image-wrapper" data-aos="fade-right">
                <div style="background: white; border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-card); border: 1px solid var(--pale); height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--pale);">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo SDN 6 Lengkong" style="width: 64px; height: 64px; object-fit: contain;">
                            <div>
                                <h4 style="font-size: 1.15rem; font-weight: 800; color: var(--dark); margin: 0;">{{ $sekolah['nama'] }}</h4>
                                <span style="font-size: 0.85rem; color: var(--primary); font-weight: 600;">NPSN: {{ $sekolah['npsn'] }}</span>
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                            <div style="display: flex; justify-content: space-between; font-size: 0.9rem; border-bottom: 1px dashed var(--pale); padding-bottom: 0.5rem;">
                                <span style="color: var(--medium);">Kepala Sekolah</span>
                                <strong style="color: var(--dark); text-align: right;">{{ $sekolah['kepala_sekolah']['nama'] }}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.9rem; border-bottom: 1px dashed var(--pale); padding-bottom: 0.5rem;">
                                <span style="color: var(--medium);">Status Kepemilikan</span>
                                <strong style="color: var(--dark);">{{ $sekolah['status_kepemilikan'] }}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.9rem; border-bottom: 1px dashed var(--pale); padding-bottom: 0.5rem;">
                                <span style="color: var(--medium);">SK Pendirian</span>
                                <strong style="color: var(--dark); text-align: right;">{{ $sekolah['sk_pendirian'] }}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.9rem; border-bottom: 1px dashed var(--pale); padding-bottom: 0.5rem;">
                                <span style="color: var(--medium);">Tanggal SK Pendirian</span>
                                <strong style="color: var(--dark);">{{ $sekolah['tanggal_sk_pendirian'] }}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.9rem; border-bottom: 1px dashed var(--pale); padding-bottom: 0.5rem;">
                                <span style="color: var(--medium);">Waktu Belajar</span>
                                <strong style="color: var(--dark);">{{ $sekolah['operasional']['waktu'] }}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.9rem; border-bottom: 1px dashed var(--pale); padding-bottom: 0.5rem;">
                                <span style="color: var(--medium);">Daya Listrik &amp; Internet</span>
                                <strong style="color: var(--dark);">{{ $sekolah['operasional']['daya_listrik'] }}</strong>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 1.5rem; padding: 1rem; background: var(--bg-light); border-radius: var(--radius-sm); border-left: 4px solid var(--primary); font-size: 0.82rem; color: var(--dark-medium);">
                        📍 <strong>Alamat:</strong> {{ $sekolah['alamat'] }}, Kelurahan {{ $sekolah['desa_kelurahan'] }}, Kecamatan {{ $sekolah['kecamatan'] }}, Kabupaten {{ $sekolah['kabupaten'] }}, Jawa Tengah {{ $sekolah['kode_pos'] }}.
                    </div>
                </div>
            </div>

            {{-- Info Profil & Statistik Rinci --}}
            <div class="profil-info" data-aos="fade-left">
                <div class="info-card">
                    <h3 class="info-card-title">Tentang SD Negeri 6 Lengkong</h3>
                    <p class="info-card-text">
                        SD Negeri 6 Lengkong adalah sekolah dasar negeri yang berlokasi di Desa Lengkong, Kecamatan Rakit, Kabupaten Banjarnegara. Berdiri sejak tahun 1984 berdasarkan Surat Keputusan Nomor 421.2/029/XI/39/84, sekolah ini terus mengabdi menyelenggarakan pendidikan dasar yang inklusif, berdaya saing, dan berakhlak mulia.
                    </p>
                    <p class="info-card-text" style="margin-top: 0.75rem;">
                        Didukung oleh 11 tenaga pendidik dan kependidikan berdedikasi serta 6 rombongan belajar dari Kelas I hingga Kelas VI yang menerapkan Kurikulum Merdeka, sekolah aktif membina potensi setiap murid secara optimal.
                    </p>
                </div>

                <div class="profil-detail-grid">
                    <div class="detail-item">
                        <span class="detail-icon">🆔</span>
                        <div>
                            <span class="detail-label">NPSN</span>
                            <span class="detail-value">{{ $sekolah['npsn'] }}</span>
                        </div>
                    </div>
                    <div class="detail-item">
                        <span class="detail-icon">🏛️</span>
                        <div>
                            <span class="detail-label">Status Sekolah</span>
                            <span class="detail-value">{{ $sekolah['status'] }}</span>
                        </div>
                    </div>
                    <div class="detail-item">
                        <span class="detail-icon">📅</span>
                        <div>
                            <span class="detail-label">Tahun Berdiri</span>
                            <span class="detail-value">1984 (SK 15 Okt 1984)</span>
                        </div>
                    </div>
                    <div class="detail-item">
                        <span class="detail-icon">🌐</span>
                        <div>
                            <span class="detail-label">Jenjang Pendidikan</span>
                            <span class="detail-value">{{ $sekolah['bentuk_pendidikan'] }}</span>
                        </div>
                    </div>
                    <div class="detail-item">
                        <span class="detail-icon">📍</span>
                        <div>
                            <span class="detail-label">Kecamatan</span>
                            <span class="detail-value">{{ $sekolah['kecamatan'] }}</span>
                        </div>
                    </div>
                    <div class="detail-item">
                        <span class="detail-icon">👥</span>
                        <div>
                            <span class="detail-label">Peserta Didik</span>
                            <span class="detail-value">{{ $statistik['total_siswa'] }} Siswa ({{ $statistik['siswa_laki'] }} L / {{ $statistik['siswa_perempuan'] }} P)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ======================================
     SECTION 3: VISI & MISI
====================================== --}}
<section class="section visi-misi-section" id="visi-misi">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">🎯 Landasan Filosofis</div>
            <h2 class="section-title">Visi &amp; Misi Sekolah</h2>
            <p class="section-subtitle">Diturunkan dari tujuan nasional pendidikan Indonesia (Undang-Undang Nomor 20 Tahun 2003)</p>
        </div>

        <div class="visi-misi-grid">
            {{-- Visi --}}
            <div class="visi-card" data-aos="fade-right">
                <div class="vm-card-icon">🔭</div>
                <h3 class="vm-card-title">Visi</h3>
                <div class="vm-card-content">
                    <p class="vm-statement">
                        “{{ $visiMisi['visi'] }}”
                    </p>
                    <div style="margin-top: 1rem; display: inline-block; background: rgba(26,111,196,0.1); color: var(--primary-dark); font-weight: 800; padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.9rem;">
                        ✨ {{ $visiMisi['singkatan_visi'] }}
                    </div>
                    <p style="margin-top: 1rem; font-size: 0.88rem; color: var(--medium); line-height: 1.6;">
                        Visi SD Negeri 6 Lengkong dirumuskan untuk menghasilkan lulusan yang unggul, berintegritas, mandiri, peduli lingkungan, dan adaptif menghadapi masa depan.
                    </p>
                </div>
            </div>

            {{-- Misi --}}
            <div class="misi-card" data-aos="fade-left">
                <div class="vm-card-icon">🚀</div>
                <h3 class="vm-card-title">Misi</h3>
                <p style="font-size: 0.86rem; color: var(--medium); margin-bottom: 1.25rem;">
                    Representasi dari elemen visi sekolah dan Dimensi Profil Lulusan:
                </p>
                <ul class="misi-list">
                    @foreach($visiMisi['misi'] as $index => $poinMisi)
                        <li>
                            <span class="misi-num">{{ sprintf('%02d', $index + 1) }}</span>
                            <span>{{ $poinMisi }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Indikator Ketercapaian Visi (SITEKI APIK) --}}
        <div style="margin-top: 4rem;" data-aos="fade-up">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h3 style="font-family: var(--font-heading); font-size: 1.4rem; color: var(--dark); font-weight: 700;">
                    Indikator Ketercapaian Visi ({{ $visiMisi['singkatan_visi'] }})
                </h3>
                <p style="color: var(--medium); font-size: 0.92rem;">
                    7 variabel utama indikator kelulusan murid SD Negeri 6 Lengkong sesuai dokumen kurikulum:
                </p>
            </div>

            <div class="nilai-grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
                @foreach($visiMisi['indikator_visi'] as $indikator)
                    <div class="nilai-item" style="text-align: left; padding: 1.5rem;">
                        <div class="nilai-icon" style="margin-bottom: 0.75rem;">{{ $indikator['icon'] }}</div>
                        <h4 style="font-size: 1.1rem; color: var(--dark); margin-bottom: 0.5rem;">{{ $indikator['judul'] }}</h4>
                        <p style="font-size: 0.85rem; color: var(--medium); line-height: 1.6;">{{ $indikator['deskripsi'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ======================================
     SECTION 4: GURU & TENAGA KEPENDIDIKAN
====================================== --}}
<section class="section guru-section" id="guru">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">👩‍🏫 Pendidik &amp; Tenaga Kependidikan</div>
            <h2 class="section-title">Guru &amp; Tenaga Kependidikan</h2>
            <p class="section-subtitle">Daftar resmi pendidik dan tenaga kependidikan SD Negeri 6 Lengkong Tahun Ajaran 2026/2027</p>
        </div>

        <div class="guru-grid">
            @foreach($daftarGuru as $index => $guru)
                <div class="guru-card" data-aos="zoom-in" data-aos-delay="{{ ($index % 4) * 80 }}">
                    <div class="guru-img-wrapper" style="background: linear-gradient(135deg, #e8f2fb, #d8e7f2); display: flex; align-items: center; justify-content: center; height: 180px;">
                        {{-- Neutral professional avatar placeholder --}}
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: white; box-shadow: 0 4px 12px rgba(26,111,196,0.15); display: flex; align-items: center; justify-content: center; font-size: 2.2rem;">
                            @if($guru['jabatan'] === 'Kepala Sekolah')
                                👨‍💼
                            @elseif($guru['jabatan'] === 'Tenaga Kependidikan')
                                🛠️
                            @elseif($guru['gender'] === 'P')
                                👩‍🏫
                            @else
                                👨‍🏫
                            @endif
                        </div>
                        <div class="guru-subject-badge">{{ $guru['tugas'] }}</div>
                    </div>
                    <div class="guru-info">
                        <h4 class="guru-name">{{ $guru['nama'] }}</h4>
                        <p class="guru-subject">{{ $guru['jabatan'] }} • {{ $guru['tugas'] }}</p>
                        <p class="guru-edu">Status: {{ $guru['status_kepegawaian'] }}</p>
                        @if(!empty($guru['nip']))
                            <p style="font-size: 0.72rem; color: var(--light); margin-top: 0.25rem;">NIP: {{ $guru['nip'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="section-cta" data-aos="fade-up" style="margin-top: 3rem;">
            <p>Data pendidik dan tenaga kependidikan disinkronkan dengan SK Pembagian Tugas Mengajar Semester I Tahun Ajaran 2026/2027.</p>
        </div>
    </div>
</section>

{{-- ======================================
     SECTION 5: KEGIATAN & DOKUMENTASI SEKOLAH
====================================== --}}
<section class="section kegiatan-section" id="kegiatan">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">📅 Dokumentasi &amp; Kegiatan</div>
            <h2 class="section-title">Kegiatan &amp; Dokumentasi Sekolah</h2>
            <p class="section-subtitle">Dokumentasi foto kegiatan akademik, ekstrakurikuler, upacara, dan pembiasaan positif siswa SD Negeri 6 Lengkong</p>
        </div>

        @if(count($kegiatan) > 0)
            <div class="dokumentasi-grid" data-aos="fade-up">
                @foreach($kegiatan as $item)
                    <article class="dokumentasi-card">
                        <div class="dokumentasi-img-wrap">
                            <span class="dokumentasi-badge-cat {{ $item->badge_class }}">
                                {{ $item->kategori }}
                            </span>
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy">
                        </div>

                        <div class="dokumentasi-body">
                            <div class="dokumentasi-meta">
                                <span class="dokumentasi-date">
                                    📅 {{ $item->formatted_tanggal }}
                                </span>
                                <span>
                                    👁️ {{ $item->views_count }} tayangan
                                </span>
                            </div>

                            <h3 class="dokumentasi-title">
                                <a href="{{ route('dokumentasi.show', $item->slug) }}">
                                    {{ $item->judul }}
                                </a>
                            </h3>

                            <p class="dokumentasi-excerpt">
                                {{ $item->ringkasan_text }}
                            </p>

                            <div class="dokumentasi-footer">
                                <span style="font-size: 0.75rem; color: var(--light); font-weight: 600;">
                                    SDN 6 Lengkong
                                </span>
                                <a href="{{ route('dokumentasi.show', $item->slug) }}" class="dokumentasi-readmore">
                                    <span>Lihat Detail</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div style="text-align: center; margin-top: 3rem;" data-aos="fade-up">
                <a href="{{ route('dokumentasi.index') }}" class="btn-secondary" style="padding: 0.85rem 2rem; border-radius: 30px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <span>Lihat Seluruh Dokumentasi &amp; Galeri</span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                        <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        @else
            {{-- Clean, transparent empty state as per instruction --}}
            <div style="background: white; border: 2px dashed var(--pale); border-radius: var(--radius-lg); padding: 3.5rem 2rem; text-align: center; max-width: 720px; margin: 0 auto;" data-aos="fade-up">
                <div style="font-size: 3.5rem; margin-bottom: 1rem;">📷</div>
                <h3 style="font-family: var(--font-heading); color: var(--dark); font-size: 1.25rem; margin-bottom: 0.5rem; font-weight: 700;">
                    Dokumentasi Kegiatan Sedang Disiapkan
                </h3>
                <p style="color: var(--medium); font-size: 0.92rem; line-height: 1.6; margin: 0 auto; max-width: 520px;">
                    Galeri dan dokumentasi kegiatan pembelajaran, upacara bendera, Pramuka, serta pembiasaan karakter di SD Negeri 6 Lengkong sedang dalam tahap pengumpulan dokumentasi resmi dan akan diperbarui secara berkala.
                </p>
                <div style="margin-top: 1.5rem;">
                    <span style="display: inline-block; font-size: 0.8rem; background: var(--bg-light); color: var(--primary); padding: 0.4rem 1rem; border-radius: 20px; font-weight: 600;">
                        ℹ️ Hanya menampilkan dokumentasi resmi yang telah diverifikasi
                    </span>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ======================================
     SECTION 6: PRESTASI SEKOLAH
====================================== --}}
<section class="section prestasi-section" id="prestasi">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">🏆 Pencapaian</div>
            <h2 class="section-title">Prestasi Sekolah</h2>
            <p class="section-subtitle">Apresiasi atas torehan prestasi siswa dan satuan pendidikan SD Negeri 6 Lengkong</p>
        </div>

        @if(count($prestasi) > 0)
            <div class="dokumentasi-grid" data-aos="fade-up">
                @foreach($prestasi as $item)
                    <article class="dokumentasi-card">
                        <div class="dokumentasi-img-wrap">
                            <span class="dokumentasi-badge-cat badge-prestasi">
                                🏆 Prestasi
                            </span>
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy">
                        </div>

                        <div class="dokumentasi-body">
                            <div class="dokumentasi-meta">
                                <span class="dokumentasi-date">
                                    📅 {{ $item->formatted_tanggal }}
                                </span>
                                <span>
                                    👁️ {{ $item->views_count }} tayangan
                                </span>
                            </div>

                            <h3 class="dokumentasi-title">
                                <a href="{{ route('dokumentasi.show', $item->slug) }}">
                                    {{ $item->judul }}
                                </a>
                            </h3>

                            <p class="dokumentasi-excerpt">
                                {{ $item->ringkasan_text }}
                            </p>

                            <div class="dokumentasi-footer">
                                <span style="font-size: 0.75rem; color: #b78103; font-weight: 700;">
                                    Prestasi Terverifikasi
                                </span>
                                <a href="{{ route('dokumentasi.show', $item->slug) }}" class="dokumentasi-readmore">
                                    <span>Lihat Detail</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            {{-- Honest, respectful empty state --}}
            <div style="background: white; border: 2px dashed var(--pale); border-radius: var(--radius-lg); padding: 3.5rem 2rem; text-align: center; max-width: 720px; margin: 0 auto;" data-aos="fade-up">
                <div style="font-size: 3.5rem; margin-bottom: 1rem;">🎖️</div>
                <h3 style="font-family: var(--font-heading); color: var(--dark); font-size: 1.25rem; margin-bottom: 0.5rem; font-weight: 700;">
                    Data Prestasi Sedang Dalam Tahap Pendataan
                </h3>
                <p style="color: var(--medium); font-size: 0.92rem; line-height: 1.6; margin: 0 auto; max-width: 520px;">
                    Daftar prestasi akademik maupun non-akademik siswa SD Negeri 6 Lengkong sedang dalam proses verifikasi dan pendataan resmi agar informasi yang disajikan akurat dan dapat dipertanggungjawabkan.
                </p>
                <div style="margin-top: 1.5rem;">
                    <span style="display: inline-block; font-size: 0.8rem; background: #fff8e6; color: #b78103; padding: 0.4rem 1rem; border-radius: 20px; font-weight: 600;">
                        ⚠️ Tidak menampilkan data fiktif atau klaim yang belum terverifikasi
                    </span>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ======================================
     SECTION 7: KONTAK & LOKASI
====================================== --}}
<section class="section" id="lokasi" style="background: var(--bg-light); padding: var(--section-py) 0;">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-badge">📍 Informasi Kontak</div>
            <h2 class="section-title">Lokasi &amp; Kontak Resmi</h2>
            <p class="section-subtitle">Hubungi kami atau kunjungi kampus SD Negeri 6 Lengkong</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;" data-aos="fade-up">
            {{-- Kartu Info Kontak --}}
            <div style="background: white; border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-card);">
                <h3 style="font-family: var(--font-heading); font-size: 1.2rem; color: var(--dark); font-weight: 700; margin-bottom: 1.5rem;">
                    SD Negeri 6 Lengkong
                </h3>
                <div style="display: flex; flex-direction: column; gap: 1.2rem;">
                    <div style="display: flex; gap: 1rem; align-items: flex-start;">
                        <span style="font-size: 1.4rem;">📍</span>
                        <div>
                            <strong style="display: block; font-size: 0.95rem; color: var(--dark);">Alamat:</strong>
                            <p style="font-size: 0.88rem; color: var(--medium); margin: 0;">
                                {{ $sekolah['alamat'] }}, Kelurahan {{ $sekolah['desa_kelurahan'] }}, Kecamatan {{ $sekolah['kecamatan'] }}, Kabupaten {{ $sekolah['kabupaten'] }}, Provinsi {{ $sekolah['provinsi'] }} {{ $sekolah['kode_pos'] }}
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 1rem; align-items: flex-start;">
                        <span style="font-size: 1.4rem;">📞</span>
                        <div>
                            <strong style="display: block; font-size: 0.95rem; color: var(--dark);">Telepon / WhatsApp:</strong>
                            <p style="font-size: 0.88rem; color: var(--medium); margin: 0;">
                                <a href="tel:{{ $sekolah['kontak']['telepon'] }}" style="color: var(--primary); text-decoration: underline; font-weight: 600;">
                                    {{ $sekolah['kontak']['telepon'] }}
                                </a>
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 1rem; align-items: flex-start;">
                        <span style="font-size: 1.4rem;">✉️</span>
                        <div>
                            <strong style="display: block; font-size: 0.95rem; color: var(--dark);">Email Resmi:</strong>
                            <p style="font-size: 0.88rem; color: var(--medium); margin: 0;">
                                <a href="mailto:{{ $sekolah['kontak']['email'] }}" style="color: var(--primary); text-decoration: underline; font-weight: 600;">
                                    {{ $sekolah['kontak']['email'] }}
                                </a>
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 1rem; align-items: flex-start;">
                        <span style="font-size: 1.4rem;">🕐</span>
                        <div>
                            <strong style="display: block; font-size: 0.95rem; color: var(--dark);">Jam Operasional:</strong>
                            <p style="font-size: 0.88rem; color: var(--medium); margin: 0;">
                                {{ $sekolah['operasional']['jam_kerja'] }} ({{ $sekolah['operasional']['waktu'] }})
                            </p>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 2rem; display: flex; gap: 0.75rem; flex-wrap: wrap;">
                    <a href="https://wa.me/62{{ ltrim($sekolah['kontak']['telepon'], '0') }}" target="_blank" rel="noopener noreferrer" style="background: #25D366; color: white; padding: 0.65rem 1.25rem; border-radius: var(--radius-sm); font-size: 0.88rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <span>💬</span> Chat via WhatsApp
                    </a>
                    <a href="mailto:{{ $sekolah['kontak']['email'] }}" style="background: var(--primary); color: white; padding: 0.65rem 1.25rem; border-radius: var(--radius-sm); font-size: 0.88rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                        <span>✉️</span> Kirim Email
                    </a>
                </div>
            </div>

            {{-- Kartu Koordinat & Peta --}}
            <div style="background: white; border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-card); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h3 style="font-family: var(--font-heading); font-size: 1.2rem; color: var(--dark); font-weight: 700; margin-bottom: 0.75rem;">
                        Koordinat Geografis (Dapodik)
                    </h3>
                    <p style="font-size: 0.88rem; color: var(--medium); line-height: 1.6; margin-bottom: 1.5rem;">
                        Posisi sekolah tercatat secara resmi pada koordinat:
                        <br>
                        <strong>Lintang:</strong> {{ $sekolah['posisi_geografis']['lintang'] }} • <strong>Bujur:</strong> {{ $sekolah['posisi_geografis']['bujur'] }}
                    </p>

                    <div style="background: var(--bg-light); border-radius: var(--radius-sm); padding: 1.25rem; border: 1px solid var(--pale);">
                        <p style="font-size: 0.85rem; color: var(--dark-medium); margin-bottom: 1rem; line-height: 1.5;">
                            Anda dapat melihat titik lokasi persis SD Negeri 6 Lengkong di Google Maps menggunakan tautan resmi di bawah ini:
                        </p>
                        <a href="https://www.google.com/maps?q={{ $sekolah['posisi_geografis']['lintang'] }},{{ $sekolah['posisi_geografis']['bujur'] }}" target="_blank" rel="noopener noreferrer" class="btn-hero-primary" style="display: inline-flex; justify-content: center; width: 100%; text-align: center;">
                            <span>Buka di Google Maps</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                                <path fill-rule="evenodd" d="M5.22 14.78a.75.75 0 001.06 0l7.22-7.22v5.69a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75h-7.5a.75.75 0 000 1.5h5.69l-7.22 7.22a.75.75 0 000 1.06z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div style="margin-top: 1.5rem; font-size: 0.8rem; color: var(--light); text-align: center;">
                    Titik koordinat disesuaikan langsung dengan dokumen Dapodik resmi sekolah.
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
