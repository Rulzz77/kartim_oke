<!doctype html>
@php
    $seoTitle = trim($__env->yieldContent('title'));
    $seoCanonical = request()->routeIs('home') ? rtrim(url('/'), '/') . '/' : url()->current();
    $seoTitle = $seoTitle !== '' ? $seoTitle : config('kelurahan.nama') . ' | Portal Informasi';

    $seoDescription = trim($__env->yieldContent('meta_description'));

    if ($seoDescription === '') {
        if (request()->routeIs('home')) {
            $seoDescription = 'Website resmi Kelurahan Karang Timur, Kota Tangerang. Informasi profil, layanan administrasi, struktur organisasi, data kependudukan, dan kontak pelayanan.';
        } elseif (request()->routeIs('profil')) {
            $seoDescription = 'Profil Kelurahan Karang Timur, Kecamatan Karang Tengah, Kota Tangerang. Informasi alamat kantor, wilayah, visi, misi, dan batas administrasi.';
        } elseif (request()->routeIs('organisasi')) {
            $seoDescription = 'Struktur organisasi Kelurahan Karang Timur, Kota Tangerang, beserta susunan pejabat, sekretariat, dan bidang pelayanan kelurahan.';
        } elseif (request()->routeIs('layanan.detail') && isset($service)) {
            $seoDescription = \Illuminate\Support\Str::limit($service['deskripsi'] . ' Persyaratan dokumen layanan ' . $service['judul'] . ' di Kelurahan Karang Timur.', 155);
        } elseif (request()->routeIs('layanan')) {
            $seoDescription = 'Daftar layanan administrasi Kelurahan Karang Timur beserta informasi persyaratan dokumen untuk kebutuhan masyarakat.';
        } elseif (request()->routeIs('infografis')) {
            $seoDescription = 'Infografis Kelurahan Karang Timur Tahun 2026: data penduduk, laki-laki dan perempuan, kepala keluarga, luas wilayah, RT, dan RW.';
        } elseif (request()->routeIs('kontak')) {
            $seoDescription = 'Alamat kantor, nomor telepon, WhatsApp, email, dan jam pelayanan Kelurahan Karang Timur, Kota Tangerang.';
        } else {
            $seoDescription = config('kelurahan.deskripsi');
        }
    }
@endphp


<html lang="id">
<head>
    <meta name="google-site-verification" content="dU1qzEbVmRIemyi3zNUntintS-6nYrClhopIjMuyX5w" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#174b39">
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('kelurahan.nama') }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ asset('images/logo-karang-timur-full.webp') }}">
    <meta property="og:image:alt" content="Logo Kelurahan Karang Timur">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') . '?v=20261204-redesign-v2' }}">
    <link rel="stylesheet" href="{{ asset('css/redesign.css') . '?v=20261204-redesign-v2' }}">
    <title>{{ $seoTitle }}</title>
    @stack('styles')
</head>
<body>
    <div class="scroll-progress" id="scrollProgress" aria-hidden="true"><span></span></div>
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <div class="top-bar" role="region" aria-label="Informasi kantor kelurahan">
        <div class="container top-bar-content">
            <span><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ config('kelurahan.nama') }}</span>
            <span><i class="bi bi-clock" aria-hidden="true"></i>{{ config('kelurahan.jam_pelayanan') }}</span>
        </div>
    </div>

    <header class="navbar">
        <div class="container nav-content">
            <a href="{{ route('home') }}" class="brand" aria-label="Beranda Kelurahan Karang Timur">
                <img class="brand-logo brand-emblem" src="{{ asset('images/logo-karang-timur-box.jpg') }}" alt="Logo Kelurahan Karang Timur">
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
                    <img class="brand-logo brand-emblem" src="{{ asset('images/logo-karang-timur-box.jpg') }}" alt="Logo Kelurahan Karang Timur">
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

    <button class="back-to-top" id="backToTop" type="button" aria-label="Kembali ke atas" title="Kembali ke atas" aria-hidden="true">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <script src="{{ asset('js/app.js') . '?v=20261204-redesign-v2' }}"></script>
    @stack('scripts')
</body>
</html>