<nav class="sdn-navbar" id="main-navbar">
    <div class="navbar-container">
        {{-- Brand / Logo --}}
        <a href="{{ url('/') }}" class="navbar-brand">
            <div class="brand-logo-icon" style="background: white; padding: 2px;">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SD Negeri 6 Lengkong" style="width: 100%; height: 100%; object-fit: contain;">
            </div>
            <div class="brand-text">
                <span class="brand-name">SDN 6 Lengkong</span>
                <span class="brand-tagline">SITEKI APIK • Cerdas &amp; Berkarakter</span>
            </div>
        </a>

        {{-- Desktop Menu --}}
        <ul class="navbar-menu" id="navbar-menu">
            <li><a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ url('/#profil') }}" class="nav-link">Profil</a></li>
            <li><a href="{{ url('/#visi-misi') }}" class="nav-link">Visi &amp; Misi</a></li>
            <li><a href="{{ url('/#guru') }}" class="nav-link">Guru &amp; PTK</a></li>
            <li><a href="{{ url('/#kegiatan') }}" class="nav-link">Kegiatan</a></li>
            <li><a href="{{ url('/#prestasi') }}" class="nav-link">Prestasi</a></li>
            <li><a href="{{ route('dokumentasi.index') }}" class="nav-link {{ request()->routeIs('dokumentasi.*') ? 'active' : '' }}">Galeri</a></li>
            <li><a href="{{ url('/#lokasi') }}" class="nav-link">Kontak</a></li>
            @guest
            <li>
                <a href="{{ route('login') }}" class="nav-btn-login">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 015.25 2h5.5A2.25 2.25 0 0113 4.25v2a.75.75 0 01-1.5 0v-2a.75.75 0 00-.75-.75h-5.5a.75.75 0 00-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 00.75-.75v-2a.75.75 0 011.5 0v2A2.25 2.25 0 0110.75 18h-5.5A2.25 2.25 0 013 15.75V4.25z" clip-rule="evenodd"/>
                        <path fill-rule="evenodd" d="M19 10a.75.75 0 00-.75-.75H8.704l1.048-.943a.75.75 0 10-1.004-1.114l-2.5 2.25a.75.75 0 000 1.114l2.5 2.25a.75.75 0 101.004-1.114l-1.048-.943h9.546A.75.75 0 0019 10z" clip-rule="evenodd"/>
                    </svg>
                    Login
                </a>
            </li>
            @else
            <li>
                <a href="{{ route('dashboard') }}" class="nav-btn-login" style="background: var(--accent); box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 011.414 0l7 7A1 1 0 0117 11h-1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-3a1 1 0 00-1-1H9a1 1 0 00-1 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-6H3a1 1 0 01-.707-1.707l7-7z" clip-rule="evenodd" />
                    </svg>
                    Dashboard
                </a>
            </li>
            @endguest
        </ul>

        {{-- Mobile Hamburger --}}
        <button class="navbar-toggle" id="navbar-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="navbar-menu">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>
    </div>

    {{-- Mobile Overlay --}}
    <div class="mobile-overlay" id="mobile-overlay"></div>
</nav>
