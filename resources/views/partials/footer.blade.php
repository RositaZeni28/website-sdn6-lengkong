<footer class="sdn-footer" id="kontak">
    <div class="footer-wave">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path d="M0,40 C240,80 480,0 720,40 C960,80 1200,0 1440,40 L1440,80 L0,80 Z" fill="#1a3a5c"/>
        </svg>
    </div>

    <div class="footer-main">
        <div class="footer-container">

            {{-- Kolom 1: Tentang Sekolah --}}
            <div class="footer-col footer-about">
                <div class="footer-brand">
                    <div class="footer-logo-icon" style="background: white; padding: 2px; border-radius: 8px;">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo SD Negeri 6 Lengkong" style="width: 100%; height: 100%; object-fit: contain;">
                    </div>
                    <div>
                        <h3 class="footer-school-name">{{ $sekolah['nama'] ?? 'SD Negeri 6 Lengkong' }}</h3>
                        <p class="footer-school-tagline">{{ $visiMisi['singkatan_visi'] ?? 'SITEKI APIK' }} • Cerdas &amp; Berkarakter</p>
                    </div>
                </div>
                <p class="footer-desc">
                    Mewujudkan generasi penerus bangsa yang Spiritual Religius, Tegas Empati, Kritis Intelektual, Aktif, Peduli Lingkungan, Inklusif, dan Kreatif (SITEKI APIK) dalam lingkungan belajar yang aman dan menyenangkan.
                </p>
                <div class="footer-contact-actions" style="margin-top: 1rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="tel:{{ $sekolah['kontak']['telepon'] ?? '082138700553' }}" class="btn-footer-contact" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.4rem 0.8rem; background: rgba(255,255,255,0.12); color: #fff; border-radius: 6px; font-size: 0.82rem; text-decoration: none;">
                        <span>📞</span> Telepon
                    </a>
                    <a href="https://wa.me/62{{ ltrim($sekolah['kontak']['telepon'] ?? '082138700553', '0') }}" target="_blank" rel="noopener noreferrer" class="btn-footer-contact" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.4rem 0.8rem; background: #25D366; color: #fff; border-radius: 6px; font-size: 0.82rem; text-decoration: none; font-weight: 600;">
                        <span>💬</span> WhatsApp
                    </a>
                    <a href="mailto:{{ $sekolah['kontak']['email'] ?? 'sdnegeri6lengkong@gmail.com' }}" class="btn-footer-contact" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.4rem 0.8rem; background: rgba(255,255,255,0.12); color: #fff; border-radius: 6px; font-size: 0.82rem; text-decoration: none;">
                        <span>✉️</span> Email
                    </a>
                </div>
            </div>

            {{-- Kolom 2: Menu Cepat --}}
            <div class="footer-col">
                <h4 class="footer-heading">Menu Cepat</h4>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">🏠 Beranda</a></li>
                    <li><a href="{{ url('/#profil') }}">🏫 Profil Sekolah</a></li>
                    <li><a href="{{ url('/#visi-misi') }}">🎯 Visi &amp; Misi</a></li>
                    <li><a href="{{ url('/#guru') }}">👩‍🏫 Daftar Guru &amp; PTK</a></li>
                    <li><a href="{{ url('/#kegiatan') }}">📚 Kegiatan</a></li>
                    <li><a href="{{ url('/#prestasi') }}">🏆 Prestasi</a></li>
                    <li><a href="{{ route('dokumentasi.index') }}">📸 Galeri &amp; Dokumentasi</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Identitas Resmi --}}
            <div class="footer-col">
                <h4 class="footer-heading">Identitas Resmi</h4>
                <ul class="footer-links" style="font-size: 0.88rem; color: rgba(255,255,255,0.85); line-height: 1.8;">
                    <li><strong>NPSN:</strong> {{ $sekolah['npsn'] ?? '20340899' }}</li>
                    <li><strong>Status:</strong> {{ $sekolah['status'] ?? 'Negeri' }}</li>
                    <li><strong>Bentuk:</strong> {{ $sekolah['bentuk_pendidikan'] ?? 'Sekolah Dasar (SD)' }}</li>
                    <li><strong>SK Pendirian:</strong> {{ $sekolah['sk_pendirian'] ?? '421.2/029/XI/39/84' }}</li>
                    <li><strong>Kepala Sekolah:</strong> {{ $sekolah['kepala_sekolah']['nama'] ?? 'AMIN FIRDAUS, S.Pd.SD.' }}</li>
                </ul>
            </div>

            {{-- Kolom 4: Kontak & Lokasi --}}
            <div class="footer-col">
                <h4 class="footer-heading">Kontak &amp; Lokasi</h4>
                <div class="footer-contact-list">
                    <div class="footer-contact-item">
                        <span class="contact-icon">📍</span>
                        <span>{{ $sekolah['alamat'] ?? 'Lengkong, RT 01 / RW 05' }}, Kel. {{ $sekolah['desa_kelurahan'] ?? 'Lengkong' }}, Kec. {{ $sekolah['kecamatan'] ?? 'Rakit' }}, Kab. {{ $sekolah['kabupaten'] ?? 'Banjarnegara' }}, Prov. {{ $sekolah['provinsi'] ?? 'Jawa Tengah' }} {{ $sekolah['kode_pos'] ?? '53463' }}</span>
                    </div>
                    <div class="footer-contact-item">
                        <span class="contact-icon">📞</span>
                        <a href="tel:{{ $sekolah['kontak']['telepon'] ?? '082138700553' }}" style="color: inherit; text-decoration: underline;">{{ $sekolah['kontak']['telepon'] ?? '082138700553' }}</a>
                    </div>
                    <div class="footer-contact-item">
                        <span class="contact-icon">✉️</span>
                        <a href="mailto:{{ $sekolah['kontak']['email'] ?? 'sdnegeri6lengkong@gmail.com' }}" style="color: inherit; text-decoration: underline;">{{ $sekolah['kontak']['email'] ?? 'sdnegeri6lengkong@gmail.com' }}</a>
                    </div>
                    <div class="footer-contact-item">
                        <span class="contact-icon">🕐</span>
                        <span>{{ $sekolah['operasional']['jam_kerja'] ?? 'Senin – Sabtu: 07.00 – 13.00 WIB' }} ({{ $sekolah['operasional']['waktu'] ?? 'Pagi / 6 hari' }})</span>
                    </div>
                    <div class="footer-contact-item">
                        <span class="contact-icon">🗺️</span>
                        <a href="https://www.google.com/maps?q={{ $sekolah['posisi_geografis']['lintang'] ?? '-7.4067' }},{{ $sekolah['posisi_geografis']['bujur'] ?? '109.5704' }}" target="_blank" rel="noopener noreferrer" style="color: var(--secondary); text-decoration: underline; font-weight: 600;">
                            Buka di Google Maps (-7.4067, 109.5704) &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Footer Bottom --}}
    <div class="footer-bottom">
        <div class="footer-container">
            <p class="footer-copyright">
                &copy; {{ date('Y') }} {{ $sekolah['nama'] ?? 'SD Negeri 6 Lengkong' }}. Hak cipta dilindungi.
            </p>
            <p class="footer-disclaimer">
                Data profil resmi disinkronkan berdasarkan dokumen Dapodik dan dokumen kurikulum SD Negeri 6 Lengkong.
            </p>
        </div>
    </div>
</footer>
