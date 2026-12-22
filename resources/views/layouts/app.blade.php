<!doctype html>
@php
    $seoTitle = trim($__env->yieldContent('title'));
    $seoCanonical = request()->routeIs('home') ? rtrim(url('/'), '/') . '/' : url()->current();
    $seoTitle = $seoTitle !== '' ? $seoTitle : config('kelurahan.nama') . ' | Portal Informasi';

    $seoDescription = trim($__env->yieldContent('meta_description'));

    if ($seoDescription === '') {
        if (request()->routeIs('home')) {
            $seoDescription = 'Portal informasi Kelurahan Karang Timur, Kota Tangerang. Akses informasi layanan administrasi, profil wilayah, organisasi, data kependudukan, dan kontak kantor.';
        } elseif (request()->routeIs('profil')) {
            $seoDescription = 'Profil, visi misi, alamat, luas wilayah, peta, dan batas administrasi Kelurahan Karang Timur, Kota Tangerang.';
        } elseif (request()->routeIs('organisasi')) {
            $seoDescription = 'Struktur organisasi dan daftar pejabat serta staf Kelurahan Karang Timur, Kota Tangerang.';
        } elseif (request()->routeIs('layanan.detail') && isset($service)) {
            $seoDescription = \Illuminate\Support\Str::limit($service['deskripsi'] . ' Persyaratan dokumen layanan ' . $service['judul'] . ' di Kelurahan Karang Timur.', 155);
        } elseif (request()->routeIs('layanan')) {
            $seoDescription = 'Daftar layanan administrasi Kelurahan Karang Timur beserta informasi persyaratan dokumen untuk kebutuhan masyarakat.';
        } elseif (request()->routeIs('infografis')) {
            $seoDescription = 'Data kependudukan, demografi, kepala keluarga, luas wilayah, RT, dan RW Kelurahan Karang Timur Tahun 2026.';
        } elseif (request()->routeIs('kontak')) {
            $seoDescription = 'Alamat, telepon, WhatsApp, email, dan jam pelayanan Kelurahan Karang Timur, Kota Tangerang.';
        } else {
            $seoDescription = config('kelurahan.deskripsi');
        }
    }
@endphp
<html lang="id">
<head>
    <meta name="google-site-verification" content="dU1qzEbVmRIemyi3zNUntintS-6nYrClhopIjMuyX5w">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#142f27">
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
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/total-redesign.css') . '?v=20261204-total-v1' }}">
    <title>{{ $seoTitle }}</title>
    @stack('styles')
</head>
<body>
    <a class="kt-skip-link" href="#main-content">Lewati ke konten utama</a>
    <div class="kt-reading-progress" id="scrollProgress" aria-hidden="true"><span></span></div>

    <div class="kt-utility">
        <div class="kt-container kt-utility-inner">
            <span><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ config('kelurahan.kecamatan') }}, {{ config('kelurahan.kota') }}</span>
            <span><i class="bi bi-clock" aria-hidden="true"></i> {{ config('kelurahan.jam_pelayanan') }}</span>
            <a href="{{ route('kontak') }}">Informasi kantor <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </div>

    <header class="kt-header" id="siteHeader">
        <div class="kt-container kt-header-inner">
            <a href="{{ route('home') }}" class="kt-brand" aria-label="Beranda Kelurahan Karang Timur">
                <span class="kt-brand-mark">
                    <img src="{{ asset('images/logo-karang-timur-box.jpg') }}" alt="">
                </span>
                <span class="kt-brand-copy">
                    <strong>KARANG TIMUR</strong>
                    <small>PORTAL INFORMASI KELURAHAN</small>
                </span>
            </a>

            <button class="kt-menu-button" id="menuToggle" type="button" aria-label="Buka navigasi" aria-expanded="false" aria-controls="primaryNavigation">
                <span></span><span></span>
            </button>

            <nav class="kt-navigation" id="primaryNavigation" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'is-active' : '' }}" @if(request()->routeIs('profil')) aria-current="page" @endif>Profil</a>
                <a href="{{ route('organisasi') }}" class="{{ request()->routeIs('organisasi') ? 'is-active' : '' }}" @if(request()->routeIs('organisasi')) aria-current="page" @endif>Organisasi</a>
                <a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan*') ? 'is-active' : '' }}" @if(request()->routeIs('layanan*')) aria-current="page" @endif>Layanan</a>
                <a href="{{ route('infografis') }}" class="{{ request()->routeIs('infografis') ? 'is-active' : '' }}" @if(request()->routeIs('infografis')) aria-current="page" @endif>Data Wilayah</a>
                <a href="{{ route('kontak') }}" class="kt-nav-contact {{ request()->routeIs('kontak') ? 'is-active' : '' }}" @if(request()->routeIs('kontak')) aria-current="page" @endif>Hubungi Kami <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            </nav>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="kt-main">
        @yield('content')
    </main>

    <footer class="kt-footer">
        <div class="kt-container">
            <div class="kt-footer-main">
                <div class="kt-footer-about">
                    <a href="{{ route('home') }}" class="kt-brand kt-brand-footer">
                        <span class="kt-brand-mark"><img src="{{ asset('images/logo-karang-timur-box.jpg') }}" alt=""></span>
                        <span class="kt-brand-copy"><strong>KARANG TIMUR</strong><small>PORTAL INFORMASI KELURAHAN</small></span>
                    </a>
                    <p>{{ config('kelurahan.deskripsi') }}</p>
                    <span class="kt-footer-motto">{{ config('kelurahan.slogan') }}</span>
                </div>

                <div class="kt-footer-column">
                    <span class="kt-footer-heading">JELAJAHI</span>
                    <a href="{{ route('profil') }}">Profil kelurahan</a>
                    <a href="{{ route('organisasi') }}">Struktur organisasi</a>
                    <a href="{{ route('layanan') }}">Daftar layanan</a>
                    <a href="{{ route('infografis') }}">Data dan infografis</a>
                </div>

                <div class="kt-footer-column kt-footer-contact">
                    <span class="kt-footer-heading">KANTOR KELURAHAN</span>
                    <p><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ config('kelurahan.alamat') }}</p>
                    <a href="tel:{{ preg_replace('/\D+/', '', config('kelurahan.telepon')) }}"><i class="bi bi-telephone" aria-hidden="true"></i>{{ config('kelurahan.telepon') }}</a>
                    <a href="mailto:{{ config('kelurahan.email') }}"><i class="bi bi-envelope" aria-hidden="true"></i>{{ config('kelurahan.email') }}</a>
                    <span><i class="bi bi-clock" aria-hidden="true"></i>{{ config('kelurahan.jam_pelayanan') }}</span>
                </div>
            </div>

            <div class="kt-footer-bottom">
                <span>© {{ date('Y') }} Kelurahan Karang Timur · Kota Tangerang</span>
                <a href="#main-content">Kembali ke atas <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
            </div>
        </div>
    </footer>

    <button class="kt-back-top" id="backToTop" type="button" aria-label="Kembali ke atas" title="Kembali ke atas" aria-hidden="true">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <script src="{{ asset('js/total-redesign.js') . '?v=20261204-total-v1' }}" defer></script>
    @stack('scripts')
</body>
</html>