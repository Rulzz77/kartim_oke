@extends('layouts.app')

@section('title', 'Kelurahan Karang Timur | Portal Informasi dan Layanan Kota Tangerang')

@section('meta_description', 'Portal informasi Kelurahan Karang Timur, Kecamatan Karang Tengah, Kota Tangerang, Banten. Temukan profil wilayah, persyaratan layanan administrasi, struktur organisasi, data kependudukan 2026, alamat, dan kontak kantor.')

@section('content')

@php
    $organizationUrl = url('/');
    $organizationPhone = preg_replace('/\\D+/', '', (string) config('kelurahan.telepon'));
    if (str_starts_with($organizationPhone, '0')) {
        $organizationPhone = '62' . substr($organizationPhone, 1);
    }

    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'GovernmentOrganization',
        '@id' => $organizationUrl . '#organization',
        'name' => config('kelurahan.nama'),
        'url' => $organizationUrl,
        'description' => 'Portal informasi Kelurahan Karang Timur, Kecamatan Karang Tengah, Kota Tangerang, Provinsi Banten.',
        'logo' => asset('images/logo-karang-timur-box.jpg'),
        'telephone' => '+' . $organizationPhone,
        'email' => config('kelurahan.email'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => config('kelurahan.alamat'),
            'addressLocality' => config('kelurahan.kota'),
            'addressRegion' => config('kelurahan.provinsi'),
            'postalCode' => config('kelurahan.kode_pos'),
            'addressCountry' => 'ID',
        ],
        'areaServed' => 'Kelurahan Karang Timur, Kecamatan Karang Tengah, Kota Tangerang, Banten',
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => '+' . $organizationPhone,
            'email' => config('kelurahan.email'),
            'contactType' => 'Informasi pelayanan masyarakat',
            'availableLanguage' => 'Indonesian',
        ],
    ];
@endphp

<script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>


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
                Kelurahan Karang Timur berada di Kecamatan Karang Tengah, Kota Tangerang, Provinsi Banten.
                Portal informasi ini membantu masyarakat menemukan profil wilayah, susunan organisasi,
                persyaratan layanan administrasi, data kependudukan, dan informasi kontak kantor kelurahan.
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

        <div class="quick-card">
            <div class="quick-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div>
                <h3>{{ count((array) config('kelurahan.services', [])) }} Jenis Layanan</h3>
                <p>Informasi persyaratan administrasi.</p>
            </div>
        </div>

        <div class="quick-card">
            <div class="quick-icon">
                <i class="bi bi-info-circle"></i>
            </div>

            <div>
                <h3>Informasi Kelurahan</h3>
                <p>Profil, organisasi, dan informasi publik.</p>
            </div>
        </div>

        <div class="quick-card">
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


<!-- LOCAL IDENTITY AND OFFICE INFORMATION -->
<section class="section home-local-info" aria-labelledby="home-local-info-title">
    <div class="container home-local-info-grid">
        <div class="home-local-copy" data-reveal>
            <span class="section-kicker">WILAYAH DAN INFORMASI KANTOR</span>
            <h2 id="home-local-info-title">
                Mengenal Kelurahan <span>Karang Timur</span>
            </h2>
            <p>
                Kelurahan Karang Timur merupakan bagian dari Kecamatan Karang Tengah,
                Kota Tangerang, Provinsi Banten. Melalui portal ini, masyarakat dapat
                mengakses informasi administrasi kelurahan, mengenal struktur organisasi,
                serta melihat data kependudukan dan wilayah yang dipublikasikan.
            </p>
            <div class="home-local-links">
                <a href="{{ route('profil') }}" class="text-link">
                    Baca profil kelurahan <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
                <a href="{{ route('organisasi') }}" class="text-link">
                    Lihat struktur organisasi <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="home-local-facts" data-reveal>
            <div class="home-local-fact">
                <span><i class="bi bi-geo-alt" aria-hidden="true"></i> Alamat kantor</span>
                <strong>{{ config('kelurahan.alamat') }}</strong>
            </div>
            <div class="home-local-fact">
                <span><i class="bi bi-clock" aria-hidden="true"></i> Jam pelayanan</span>
                <strong>{{ config('kelurahan.jam_pelayanan') }}</strong>
            </div>
            <div class="home-local-fact">
                <span><i class="bi bi-telephone" aria-hidden="true"></i> Telepon kantor</span>
                <strong><a href="tel:{{ preg_replace('/\\D+/', '', config('kelurahan.telepon')) }}">{{ config('kelurahan.telepon') }}</a></strong>
            </div>
            <div class="home-local-fact">
                <span><i class="bi bi-envelope" aria-hidden="true"></i> Email</span>
                <strong><a href="mailto:{{ config('kelurahan.email') }}">{{ config('kelurahan.email') }}</a></strong>
            </div>
            <a href="{{ route('kontak') }}" class="btn btn-outline home-local-contact-link">
                Informasi kontak lengkap <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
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
                <h2>Infografis <span>Kelurahan</span></h2>
                <p>
                    Data kependudukan, demografi, dan wilayah Kelurahan Karang Timur Tahun 2026.
                </p>
            </div>

            <a href="{{ route('infografis') }}" class="text-link">
                Lihat Infografis
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>

        <div class="infographic-home-preview">
            <div class="infographic-home-item" data-reveal>
                <i class="bi bi-people-fill"></i>
                <div>
                    <span>JUMLAH PENDUDUK</span>
                    <strong>{{ number_format((int) config('kelurahan.statistik.jumlah_penduduk'), 0, ',', '.') }} orang</strong>
                </div>
            </div>

            <div class="infographic-home-item" data-reveal>
                <i class="bi bi-gender-ambiguous"></i>
                <div>
                    <span>DEMOGRAFI</span>
                    <strong>{{ number_format((int) config('kelurahan.statistik.laki_laki'), 0, ',', '.') }} laki-laki · {{ number_format((int) config('kelurahan.statistik.perempuan'), 0, ',', '.') }} perempuan</strong>
                </div>
            </div>

            <div class="infographic-home-item" data-reveal>
                <i class="bi bi-house-heart-fill"></i>
                <div>
                    <span>KEPALA KELUARGA</span>
                    <strong>{{ number_format((int) config('kelurahan.statistik.jumlah_keluarga'), 0, ',', '.') }} keluarga</strong>
                </div>
            </div>

            <div class="infographic-home-item" data-reveal>
                <i class="bi bi-houses-fill"></i>
                <div>
                    <span>WILAYAH</span>
                    <strong>{{ number_format((int) config('kelurahan.statistik.jumlah_rt'), 0, ',', '.') }} RT · {{ number_format((int) config('kelurahan.statistik.jumlah_rw'), 0, ',', '.') }} RW</strong>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- FREQUENTLY ASKED QUESTIONS -->
<section class="section home-faq-section" aria-labelledby="home-faq-title">
    <div class="container">
        <div class="section-heading" data-reveal>
            <div>
                <span class="section-kicker">BANTUAN INFORMASI</span>
                <h2 id="home-faq-title">Pertanyaan <span>yang Sering Diajukan</span></h2>
                <p>Jawaban singkat untuk membantu masyarakat menemukan informasi Kelurahan Karang Timur.</p>
            </div>
            <a href="{{ route('kontak') }}" class="text-link">
                Hubungi kelurahan <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
        </div>

        <div class="home-faq-grid">
            <article class="home-faq-card home-faq-services" data-reveal>
                <span class="home-faq-number">01</span>
                <h3>Apa saja layanan administrasi yang informasinya tersedia?</h3>
                <p>Berikut daftar layanan yang memiliki halaman informasi persyaratan di portal Kelurahan Karang Timur:</p>
                <ul class="home-faq-service-list">
                    @foreach((array) config('kelurahan.services', []) as $slug => $service)
                        <li>
                            <a href="{{ route('layanan.detail', $slug) }}">{{ $service['judul'] }}</a>
                            <span>{{ $service['kategori'] }}</span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('layanan') }}" class="home-faq-more">
                    Lihat seluruh informasi layanan <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </article>

            <article class="home-faq-card" data-reveal>
                <span class="home-faq-number">02</span>
                <h3>Bagaimana cara mengetahui persyaratan dokumen?</h3>
                <p>Buka halaman Layanan, pilih jenis layanan yang dibutuhkan, lalu baca daftar dokumen pada halaman detail layanan tersebut.</p>
                <a href="{{ route('layanan') }}" class="home-faq-more">
                    Buka daftar layanan <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </article>

            <article class="home-faq-card" data-reveal>
                <span class="home-faq-number">03</span>
                <h3>Di mana alamat kantor dan kapan jam pelayanannya?</h3>
                <p><strong>Alamat:</strong> {{ config('kelurahan.alamat') }}</p>
                <p><strong>Jam pelayanan:</strong> {{ config('kelurahan.jam_pelayanan') }}</p>
                <a href="{{ route('kontak') }}" class="home-faq-more">
                    Lihat informasi kontak <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </article>

            <article class="home-faq-card" data-reveal>
                <span class="home-faq-number">04</span>
                <h3>Di mana masyarakat dapat melihat data kependudukan?</h3>
                <p>Halaman Infografis memuat data penduduk, komposisi laki-laki dan perempuan, jumlah keluarga, serta informasi wilayah Kelurahan Karang Timur Tahun {{ config('kelurahan.statistik.tahun_data') }}.</p>
                <a href="{{ route('infografis') }}" class="home-faq-more">
                    Buka infografis kelurahan <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </article>

            <article class="home-faq-card" data-reveal>
                <span class="home-faq-number">05</span>
                <h3>Bagaimana cara menghubungi Kelurahan Karang Timur?</h3>
                <p>Gunakan nomor telepon {{ config('kelurahan.telepon') }} atau email {{ config('kelurahan.email') }}. Tautan WhatsApp dan informasi kontak lainnya tersedia pada halaman Kontak.</p>
                <a href="{{ route('kontak') }}" class="home-faq-more">
                    Buka halaman kontak <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </article>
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

        @php
            $whatsappNumber = preg_replace('/\\D+/', '', config('kelurahan.telepon'));
            $whatsappNumber = preg_replace('/^0/', '62', $whatsappNumber);
            $whatsappMessage = 'Halo, saya ingin bertanya mengenai informasi dan pelayanan Kelurahan Karang Timur. Mohon informasinya. Terima kasih.';
            $whatsappUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($whatsappMessage);
        @endphp
        <a href="{{ $whatsappUrl }}" class="btn btn-light" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-whatsapp" aria-hidden="true"></i>
            Hubungi via WhatsApp
            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>

    </div>

</section>

@endsection