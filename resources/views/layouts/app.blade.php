<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b2d52">
    <meta name="description" content="@yield('meta_description', config('kelurahan.deskripsi'))">
    <meta name="robots" content="index, follow">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>@yield('title', config('kelurahan.nama') . ' | Portal Informasi')</title>
    @stack('styles')
</head>
<body>
    <a class="skip-link" href="#main-content">Langsung ke konten utama</a>

    <div class="top-bar" role="region" aria-label="Informasi kantor kelurahan">
        <div class="container top-bar-content">
            <span><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ config('kelurahan.nama') }}</span>
            <span><i class="bi bi-clock" aria-hidden="true"></i>{{ config('kelurahan.jam_pelayanan') }}</span>
        </div>
    </div>

    <header class="navbar">
        <div class="container nav-content">
            <a href="{{ route('home') }}" class="brand" aria-label="Beranda Kelurahan Karang Timur">
                <span class="brand-logo" aria-hidden="true"><i class="bi bi-buildings"></i></span>
                <span class="brand-text">
                    <strong>KARANG TIMUR</strong>
                    <span>PORTAL INFORMASI KELURAHAN</span>
                </span>
            </a>

            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="navMenu">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>

            <nav class="nav-menu" id="navMenu" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'active' : '' }}" @if(request()->routeIs('profil')) aria-current="page" @endif>Profil</a>
                <a href="{{ route('organisasi') }}" class="{{ request()->routeIs('organisasi') ? 'active' : '' }}" @if(request()->routeIs('organisasi')) aria-current="page" @endif>Struktur Organisasi</a>
                <a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan*') ? 'active' : '' }}" @if(request()->routeIs('layanan*')) aria-current="page" @endif>Layanan</a>
                <a href="{{ route('infografis') }}" class="{{ request()->routeIs('infografis') ? 'active' : '' }}" @if(request()->routeIs('infografis')) aria-current="page" @endif>Infografis</a>
                <a href="{{ route('kontak') }}" class="nav-contact {{ request()->routeIs('kontak') ? 'active' : '' }}" @if(request()->routeIs('kontak')) aria-current="page" @endif>Kontak <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            </nav>
        </div>
    </header>

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="brand footer-logo">
                    <span class="brand-logo" aria-hidden="true"><i class="bi bi-buildings"></i></span>
                    <span class="brand-text">
                        <strong>KARANG TIMUR</strong>
                        <span>PORTAL INFORMASI KELURAHAN</span>
                    </span>
                </a>
                <p>{{ config('kelurahan.deskripsi') }}</p>
            </div>

            <div class="footer-links">
                <h4>Navigasi</h4>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('profil') }}">Profil</a>
                <a href="{{ route('organisasi') }}">Organisasi</a>
                <a href="{{ route('layanan') }}">Layanan</a>
                <a href="{{ route('infografis') }}">Infografis</a>
                <a href="{{ route('kontak') }}">Kontak</a>
            </div>

            <div class="footer-links footer-contact">
                <h4>Kontak Kelurahan</h4>
                <p><i class="bi bi-geo-alt" aria-hidden="true"></i><span>{{ config('kelurahan.alamat') }}</span></p>
                <p><i class="bi bi-telephone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/\D+/', '', config('kelurahan.telepon')) }}">{{ config('kelurahan.telepon') }}</a></p>
                <p><i class="bi bi-envelope" aria-hidden="true"></i><a href="mailto:{{ config('kelurahan.email') }}">{{ config('kelurahan.email') }}</a></p>
            </div>
        </div>

        <div class="container footer-bottom">
            <p>© {{ date('Y') }} Kelurahan Karang Timur. Semua Hak Dilindungi.</p>
            <span>Melayani dengan Sepenuh Hati</span>
        </div>
    </footer>

    <button class="back-to-top" id="backToTop" type="button" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>