<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <meta name="description" content="Website Informasi Kelurahan Karang Timur">

    <title>
        @yield('title', 'Kelurahan Karang Timur')
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>

<body>

    <div class="top-bar">
        <div class="container top-bar-content">
            <span>
                <i class="bi bi-geo-alt"></i>
                {{ config('kelurahan.nama') }}
            </span>

            <span>
                <i class="bi bi-clock"></i>
                {{ config('kelurahan.jam_pelayanan') }}
            </span>
        </div>
    </div>

    <header class="navbar">
        <div class="container nav-content">

            <a href="{{ route('home') }}" class="brand">

                <div class="brand-logo">
                    <i class="bi bi-buildings"></i>
                </div>

                <div class="brand-text">
                    <strong>KARANG TIMUR</strong>
                    <span>PORTAL INFORMASI KELURAHAN</span>
                </div>

            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Buka navigasi" aria-expanded="false" aria-controls="navMenu">
                <i class="bi bi-list"></i>
            </button>

            <nav class="nav-menu" id="navMenu">

                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Beranda
                </a>

                <a href="{{ route('profil') }}"
                   class="{{ request()->routeIs('profil') ? 'active' : '' }}">
                    Profil
                </a>

                <a href="{{ route('organisasi') }}"
                   class="{{ request()->routeIs('organisasi') ? 'active' : '' }}">
                    Struktur Organisasi
                </a>

                <a href="{{ route('layanan') }}"
                   class="{{ request()->routeIs('layanan*') ? 'active' : '' }}">
                    Layanan
                </a>

                <a href="{{ route('infografis') }}"
                   class="{{ request()->routeIs('infografis') ? 'active' : '' }}">
                    Infografis
                </a>

                <a href="{{ route('kontak') }}"
                   class="nav-contact {{ request()->routeIs('kontak') ? 'active' : '' }}">
                    Kontak <i class="bi bi-arrow-up-right"></i>
                </a>

            </nav>

        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">

        <div class="container footer-grid">

            <div class="footer-brand">

                <div class="brand footer-logo">
                    <div class="brand-logo">
                        <i class="bi bi-buildings"></i>
                    </div>

                    <div class="brand-text">
                        <strong>KARANG TIMUR</strong>
                        <span>PORTAL INFORMASI KELURAHAN</span>
                    </div>
                </div>

                <p>
                    {{ config('kelurahan.deskripsi') }}
                </p>

            </div>

            <div class="footer-links">
                <h4>Navigasi</h4>

                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('profil') }}">Profil</a>
                <a href="{{ route('organisasi') }}">Organisasi</a>
                <a href="{{ route('layanan') }}">Layanan</a>
                <a href="{{ route('infografis') }}">Infografis</a>
            </div>

            <div class="footer-links">
                <h4>Kontak</h4>

                <p>
                    <i class="bi bi-geo-alt"></i>
                    {{ config('kelurahan.alamat') }}
                </p>

                <p>
                    <i class="bi bi-telephone"></i>
                    {{ config('kelurahan.telepon') }}
                </p>

                <p>
                    <i class="bi bi-envelope"></i>
                    {{ config('kelurahan.email') }}
                </p>
            </div>

        </div>

        <div class="container footer-bottom">
            <p>
                © {{ date('Y') }} Kelurahan Karang Timur.
                Semua Hak Dilindungi.
            </p>

            <span>
                Melayani dengan Sepenuh Hati
            </span>
        </div>

    </footer>

    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')

</body>
</html>