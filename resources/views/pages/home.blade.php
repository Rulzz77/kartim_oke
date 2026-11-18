@extends('layouts.app')

@section('title', 'Beranda | Kelurahan Karang Timur')

@section('content')

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-glow hero-glow-one"></div>
    <div class="hero-glow hero-glow-two"></div>

    <div class="container hero-grid">

        <div class="hero-content" data-reveal>

            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                PORTAL INFORMASI KELURAHAN
            </div>

            <h1>
                Membangun Pelayanan
                <span>Untuk Masyarakat</span>
                yang Lebih Baik.
            </h1>

            <p>
                Selamat datang di website resmi
                Kelurahan Karang Timur. Temukan informasi
                profil, pelayanan administrasi, dan berbagai
                informasi kelurahan dalam satu tempat.
            </p>

            <div class="hero-actions">

                <a href="{{ route('layanan') }}" class="btn btn-primary">
                    Jelajahi Layanan
                    <i class="bi bi-arrow-right"></i>
                </a>

                <a href="{{ route('profil') }}" class="btn btn-outline">
                    Tentang Kelurahan
                </a>

            </div>

            <div class="hero-trust">
                <div class="trust-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div>
                    <strong>Informasi Kelurahan</strong>
                    <span>Mudah diakses oleh masyarakat</span>
                </div>
            </div>

        </div>

        <!-- HERO VISUAL -->
        <div class="hero-visual" data-reveal>

            <div class="visual-orbit orbit-one"></div>
            <div class="visual-orbit orbit-two"></div>

            <div class="visual-main-card">

                <div class="visual-top">
                    <span class="visual-tag">KARANG TIMUR</span>
                    <i class="bi bi-buildings"></i>
                </div>

                <div class="building-illustration">
                    <div class="building-sky">
                        <i class="bi bi-cloud"></i>
                    </div>

                    <div class="building-roof"></div>

                    <div class="building-body">
                        <div class="building-sign">
                            KANTOR KELURAHAN
                        </div>

                        <div class="building-columns">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>

                        <div class="building-door"></div>

                        <div class="building-window window-one"></div>
                        <div class="building-window window-two"></div>
                    </div>

                    <div class="building-ground"></div>
                </div>

                <div class="visual-card-bottom">
                    <div>
                        <strong>Karang Timur</strong>
                        <span>Pelayanan dan Informasi</span>
                    </div>

                    <div class="visual-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                </div>

            </div>

            <div class="floating-card floating-card-one">
                <div class="floating-icon">
                    <i class="bi bi-file-earmark-check"></i>
                </div>

                <div>
                    <strong>{{ count((array) config('kelurahan.services', [])) }} Layanan</strong>
                    <span>Informasi Administrasi</span>
                </div>
            </div>

            <div class="floating-card floating-card-two">
                <i class="bi bi-people-fill"></i>
                <span>Untuk Masyarakat</span>
            </div>

        </div>

    </div>

    <div class="hero-bottom">
        <div class="container">
            <span>INFORMASI</span>
            <i class="bi bi-arrow-down"></i>
            <span>LAYANAN</span>
            <i class="bi bi-arrow-down"></i>
            <span>MASYARAKAT</span>
        </div>
    </div>

</section>


<!-- INTRODUCTION -->
<section class="section intro-section">

    <div class="container intro-grid">

        <div class="intro-label" data-reveal>
            <span class="section-kicker">TENTANG KAMI</span>

            <h2>
                Lebih Dekat dengan
                <span>Kelurahan Karang Timur</span>
            </h2>
        </div>

        <div class="intro-text" data-reveal>

            <p>
                {{ config('kelurahan.deskripsi') }}
            </p>

            <a href="{{ route('profil') }}" class="text-link">
                Selengkapnya tentang kami
                <i class="bi bi-arrow-up-right"></i>
            </a>

        </div>

    </div>

</section>


<!-- QUICK INFORMATION -->
<section class="quick-section">

    <div class="container quick-grid">

        <div class="quick-card" data-reveal>
            <div class="quick-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div>
                <h3>{{ count((array) config('kelurahan.services', [])) }} Kategori Layanan</h3>
                <p>Informasi persyaratan administrasi.</p>
            </div>
        </div>

        <div class="quick-card" data-reveal>
            <div class="quick-icon">
                <i class="bi bi-info-circle"></i>
            </div>

            <div>
                <h3>Informasi Kelurahan</h3>
                <p>Profil, organisasi, dan informasi publik.</p>
            </div>
        </div>

        <div class="quick-card" data-reveal>
            <div class="quick-icon">
                <i class="bi bi-bar-chart"></i>
            </div>

            <div>
                <h3>Infografis</h3>
                <p>Informasi data dan dokumentasi kelurahan.</p>
            </div>
        </div>

    </div>

</section>


<!-- SERVICES -->
<section class="section services-section">

    <div class="container">

        <div class="section-heading" data-reveal>

            <div>
                <span class="section-kicker">PELAYANAN MASYARAKAT</span>

                <h2>
                    Informasi <span>Layanan</span>
                </h2>

                <p>
                    Temukan berbagai informasi persyaratan
                    administrasi yang dibutuhkan masyarakat.
                </p>
            </div>

            <a href="{{ route('layanan') }}" class="btn btn-outline">
                Semua Layanan
                <i class="bi bi-arrow-up-right"></i>
            </a>

        </div>


        <div class="service-grid">

            @foreach(array_slice((array) config('kelurahan.services', []), 0, 6, true) as $slug => $service)

                <a href="{{ route('layanan.detail', $slug) }}"
                   class="service-card"
                   data-reveal>

                    <div class="service-card-top">

                        <div class="service-icon">
                            <i class="bi {{ $service['icon'] }}"></i>
                        </div>

                        <span class="service-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>

                    </div>

                    <span class="service-category">
                        {{ $service['kategori'] }}
                    </span>

                    <h3>{{ $service['judul'] }}</h3>

                    <p>{{ $service['deskripsi'] }}</p>

                    <div class="service-card-bottom">
                        Lihat Persyaratan
                        <i class="bi bi-arrow-right"></i>
                    </div>

                </a>

            @endforeach

        </div>

    </div>

</section>


<!-- FEATURE PROFILE -->
<section class="feature-section">

    <div class="container">

        <div class="feature-box" data-reveal>

            <div class="feature-content">

                <span class="section-kicker light-kicker">
                    INFORMASI KELURAHAN
                </span>

                <h2>
                    Mengenal Lebih Jauh
                    Kelurahan Karang Timur
                </h2>

                <p>
                    Kenali profil, sejarah, visi, misi,
                    serta struktur organisasi kelurahan.
                </p>

                <a href="{{ route('profil') }}" class="btn btn-light">
                    Jelajahi Profil
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="feature-decoration">
                <div class="feature-circle circle-one"></div>
                <div class="feature-circle circle-two"></div>
                <i class="bi bi-buildings"></i>
            </div>

        </div>

    </div>

</section>


<!-- INFOGRAPHICS -->
<section class="section infographic-section">

    <div class="container">

        <div class="section-heading" data-reveal>
            <div>
                <span class="section-kicker">DATA DAN INFORMASI</span>
                <h2>Statistik <span>Kelurahan</span></h2>
                <p>
                    Ringkasan data penduduk dan wilayah Karang Timur
                    berdasarkan publikasi resmi dan tahun data masing-masing.
                </p>
            </div>

            <a href="{{ route('infografis') }}" class="text-link">
                Lihat Statistik Lengkap
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>

        <div class="stats-overview home-stats-overview">

            <article class="stat-card stat-card-primary" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-people"></i></div>
                <span class="stat-card-label">PENDUDUK</span>
                <strong class="stat-card-value">{{ number_format((int) config('kelurahan.statistik.jumlah_penduduk', 17966), 0, ',', '.') }}</strong>
                <span class="stat-card-meta">Jiwa · Publikasi BPS 2024</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-bounding-box"></i></div>
                <span class="stat-card-label">LUAS WILAYAH</span>
                <strong class="stat-card-value">{{ number_format((float) config('kelurahan.statistik.luas_km2', 1.31), 2, ',', '.') }}</strong>
                <span class="stat-card-meta">Km² · Data 2025</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-diagram-3"></i></div>
                <span class="stat-card-label">RUKUN WARGA</span>
                <strong class="stat-card-value">{{ number_format((int) config('kelurahan.statistik.jumlah_rw', 14), 0, ',', '.') }}</strong>
                <span class="stat-card-meta">RW · Data 2025</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-houses"></i></div>
                <span class="stat-card-label">RUKUN TETANGGA</span>
                <strong class="stat-card-value">{{ number_format((int) config('kelurahan.statistik.jumlah_rt', 44), 0, ',', '.') }}</strong>
                <span class="stat-card-meta">RT · Data 2025</span>
            </article>

        </div>

        <div class="stats-note" data-reveal>
            Data rumah tangga dan kelompok usia tersedia pada publikasi historis Juni 2020.
            <a href="{{ route('infografis') }}">Lihat grafik statistik dan sumbernya.</a>
        </div>

    </div>
</section>


<!-- CONTACT CTA -->
<section class="contact-cta">

    <div class="container contact-cta-content" data-reveal>

        <div>
            <span class="section-kicker light-kicker">
                INFORMASI DAN KONTAK
            </span>

            <h2>
                Butuh Informasi Lebih Lanjut?
            </h2>

            <p>
                Silakan kunjungi halaman kontak untuk
                mengetahui informasi kantor kelurahan.
            </p>
        </div>

        <a href="{{ route('kontak') }}" class="btn btn-light">
            Hubungi Kami
            <i class="bi bi-arrow-right"></i>
        </a>

    </div>

</section>

@endsection