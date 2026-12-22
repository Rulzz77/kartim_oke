@extends('layouts.app')

@section('title', 'Kelurahan Karang Timur | Portal Informasi dan Layanan Kota Tangerang')
@section('meta_description', 'Portal informasi Kelurahan Karang Timur, Kecamatan Karang Tengah, Kota Tangerang, Banten. Akses persyaratan layanan, profil wilayah, data penduduk, organisasi, dan kontak kantor.')

@section('content')
@php
    $stats = (array) config('kelurahan.statistik', []);
    $services = (array) config('kelurahan.services', []);
    $whatsappNumber = preg_replace('/\D+/', '', (string) config('kelurahan.telepon'));
    $whatsappNumber = preg_replace('/^0/', '62', $whatsappNumber);
    $whatsappMessage = 'Halo, saya ingin bertanya mengenai informasi dan pelayanan Kelurahan Karang Timur. Mohon informasinya. Terima kasih.';
    $whatsappUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($whatsappMessage);
    $organizationPhone = preg_replace('/\D+/', '', (string) config('kelurahan.telepon'));
    if (str_starts_with($organizationPhone, '0')) {
        $organizationPhone = '62' . substr($organizationPhone, 1);
    }
    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'GovernmentOrganization',
        '@id' => url('/') . '#organization',
        'name' => config('kelurahan.nama'),
        'url' => url('/'),
        'description' => config('kelurahan.deskripsi'),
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
    ];
@endphp

<script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

<section class="kt-home-hero">
    <div class="kt-hero-noise" aria-hidden="true"></div>
    <div class="kt-container kt-hero-layout">
        <div class="kt-hero-copy" data-reveal>
            <span class="kt-overline kt-overline-light"><i></i> PORTAL RESMI KELURAHAN KARANG TIMUR</span>
            <h1>Urusan warga,<br><em>lebih dekat.</em></h1>
            <p>Temukan informasi pelayanan, persyaratan administrasi, data wilayah, dan kontak kantor kelurahan dalam satu tempat.</p>
            <div class="kt-hero-actions">
                <a class="kt-button kt-button-gold" href="{{ route('layanan') }}">Temukan layanan <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                <a class="kt-button kt-button-ghost" href="{{ route('profil') }}">Kenali kelurahan <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="kt-hero-note">
                <span class="kt-live-dot" aria-hidden="true"></span>
                <span>Informasi resmi untuk masyarakat {{ config('kelurahan.kota') }}</span>
            </div>
        </div>

        <div class="kt-hero-side" data-reveal>
            <div class="kt-hero-seal">
                <img src="{{ asset('images/logo-karang-timur-full.webp') }}" alt="Lambang Kelurahan Karang Timur">
            </div>
            <div class="kt-hero-stat">
                <span class="kt-hero-stat-label">DATA PENDUDUK</span>
                <strong data-count="{{ (int) ($stats['jumlah_penduduk'] ?? 0) }}">{{ number_format((int) ($stats['jumlah_penduduk'] ?? 0), 0, ',', '.') }}</strong>
                <span>jiwa · tahun {{ $stats['tahun_data'] ?? date('Y') }}</span>
            </div>
            <div class="kt-hero-coordinate" aria-hidden="true">
                <span>01</span><i></i><span>KARANG TIMUR</span>
            </div>
        </div>
    </div>
    <div class="kt-hero-bottom">
        <div class="kt-container">
            <span>INFORMASI WILAYAH</span>
            <span class="kt-hero-bottom-line"></span>
            <span>PELAYANAN PUBLIK</span>
            <span class="kt-hero-bottom-line"></span>
            <span>MASYARAKAT</span>
        </div>
    </div>
</section>

<section class="kt-shortcuts-section">
    <div class="kt-container">
        <div class="kt-section-intro kt-section-intro-inline" data-reveal>
            <div>
                <span class="kt-overline">MULAI DARI SINI</span>
                <h2>Apa yang sedang Anda cari?</h2>
            </div>
            <p>Pilih kebutuhan Anda untuk langsung menuju informasi yang tepat.</p>
        </div>

        <div class="kt-shortcut-grid">
            <a href="{{ route('layanan') }}" class="kt-shortcut kt-shortcut-featured" data-reveal>
                <span class="kt-shortcut-icon"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span>
                <span class="kt-shortcut-number">01 / PELAYANAN</span>
                <strong>Cari persyaratan<br>administrasi</strong>
                <span class="kt-shortcut-link">Lihat semua layanan <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
            </a>
            <a href="{{ route('profil') }}" class="kt-shortcut" data-reveal>
                <span class="kt-shortcut-icon"><i class="bi bi-compass" aria-hidden="true"></i></span>
                <span class="kt-shortcut-number">02 / WILAYAH</span>
                <strong>Kenali profil<br>kelurahan</strong>
                <span class="kt-shortcut-link">Baca profil <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
            </a>
            <a href="{{ route('organisasi') }}" class="kt-shortcut" data-reveal>
                <span class="kt-shortcut-icon"><i class="bi bi-diagram-3" aria-hidden="true"></i></span>
                <span class="kt-shortcut-number">03 / PEMERINTAHAN</span>
                <strong>Lihat struktur<br>organisasi</strong>
                <span class="kt-shortcut-link">Kenali petugas <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
            </a>
            <a href="{{ route('kontak') }}" class="kt-shortcut" data-reveal>
                <span class="kt-shortcut-icon"><i class="bi bi-chat-dots" aria-hidden="true"></i></span>
                <span class="kt-shortcut-number">04 / BANTUAN</span>
                <strong>Hubungi kantor<br>kelurahan</strong>
                <span class="kt-shortcut-link">Info kontak <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
            </a>
        </div>
    </div>
</section>

<section class="kt-home-services">
    <div class="kt-container">
        <div class="kt-section-intro" data-reveal>
            <span class="kt-overline">PELAYANAN ADMINISTRASI</span>
            <h2>Informasi layanan,<br><em>tanpa harus bingung.</em></h2>
            <p>Pilih jenis keperluan untuk melihat dokumen yang perlu disiapkan sebelum datang ke kantor kelurahan.</p>
        </div>

        <div class="kt-service-feature-grid">
            @foreach(array_slice($services, 0, 6, true) as $slug => $service)
                <a href="{{ route('layanan.detail', $slug) }}" class="kt-service-tile" data-reveal>
                    <span class="kt-service-tile-icon"><i class="bi {{ $service['icon'] }}" aria-hidden="true"></i></span>
                    <span class="kt-service-tile-category">{{ $service['kategori'] }}</span>
                    <strong>{{ $service['judul'] }}</strong>
                    <span class="kt-service-tile-desc">{{ $service['deskripsi'] }}</span>
                    <span class="kt-service-tile-arrow"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
                </a>
            @endforeach
        </div>

        <div class="kt-inline-more" data-reveal>
            <span>Belum menemukan yang dicari?</span>
            <a href="{{ route('layanan') }}">Cari di seluruh daftar layanan <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>

<section class="kt-home-data">
    <div class="kt-container kt-data-layout">
        <div class="kt-data-heading" data-reveal>
            <span class="kt-overline kt-overline-light">SEKILAS KARANG TIMUR</span>
            <h2>Kenali wilayah<br>dari <em>datanya.</em></h2>
            <p>Ringkasan informasi kependudukan dan administrasi wilayah berdasarkan data yang dipublikasikan.</p>
            <a class="kt-button kt-button-gold" href="{{ route('infografis') }}">Lihat infografis lengkap <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
        <div class="kt-data-bento">
            <article class="kt-data-card kt-data-card-large" data-reveal>
                <span>JUMLAH PENDUDUK</span>
                <strong data-count="{{ (int) ($stats['jumlah_penduduk'] ?? 0) }}">{{ number_format((int) ($stats['jumlah_penduduk'] ?? 0), 0, ',', '.') }}</strong>
                <small>jiwa · {{ $stats['tahun_data'] ?? date('Y') }}</small>
                <i class="bi bi-people" aria-hidden="true"></i>
            </article>
            <article class="kt-data-card" data-reveal>
                <span>KEPALA KELUARGA</span>
                <strong data-count="{{ (int) ($stats['jumlah_keluarga'] ?? 0) }}">{{ number_format((int) ($stats['jumlah_keluarga'] ?? 0), 0, ',', '.') }}</strong>
                <small>keluarga</small>
                <i class="bi bi-house-heart" aria-hidden="true"></i>
            </article>
            <article class="kt-data-card" data-reveal>
                <span>LUAS WILAYAH</span>
                <strong>{{ $stats['luas_wilayah'] ?? '—' }}</strong>
                <small>hektare</small>
                <i class="bi bi-map" aria-hidden="true"></i>
            </article>
            <article class="kt-data-card" data-reveal>
                <span>LINGKUNGAN</span>
                <strong>{{ (int) ($stats['jumlah_rt'] ?? 0) }} <small>RT</small> / {{ (int) ($stats['jumlah_rw'] ?? 0) }} <small>RW</small></strong>
                <small>pembagian wilayah</small>
                <i class="bi bi-signpost-split" aria-hidden="true"></i>
            </article>
        </div>
    </div>
</section>

<section class="kt-home-area">
    <div class="kt-container kt-area-layout">
        <div class="kt-area-map-card" data-reveal>
            <div class="kt-area-map-top">
                <span>WILAYAH ADMINISTRATIF</span>
                <span class="kt-map-index">PETA / 2026</span>
            </div>
            <a href="{{ asset('images/peta-batas-kelurahan-karang-timur.jpg') }}" target="_blank" rel="noopener noreferrer" aria-label="Buka peta wilayah dalam ukuran penuh">
                <img src="{{ asset('images/peta-batas-kelurahan-karang-timur.jpg') }}" alt="Peta batas wilayah Kelurahan Karang Timur" loading="lazy" decoding="async">
            </a>
            <div class="kt-map-caption"><i class="bi bi-info-circle" aria-hidden="true"></i> Peta batas wilayah Kelurahan Karang Timur</div>
        </div>
        <div class="kt-area-copy" data-reveal>
            <span class="kt-overline">MENGENAL LINGKUNGAN</span>
            <h2>Karang Timur,<br><em>tempat kita tumbuh.</em></h2>
            <p>Kelurahan Karang Timur berada di Kecamatan {{ config('kelurahan.kecamatan') }}, {{ config('kelurahan.kota') }}, Provinsi {{ config('kelurahan.provinsi') }}. Kenali batas wilayah, alamat kantor, serta informasi administratifnya.</p>
            <div class="kt-area-address">
                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                <div><span>ALAMAT KANTOR</span><strong>{{ config('kelurahan.alamat') }}</strong></div>
            </div>
            <a class="kt-text-link" href="{{ route('profil') }}">Lihat profil dan batas wilayah <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>

<section class="kt-home-contact">
    <div class="kt-container kt-home-contact-inner" data-reveal>
        <div>
            <span class="kt-overline kt-overline-light">ADA YANG INGIN DITANYAKAN?</span>
            <h2>Kami siap membantu<br><em>memberikan informasi.</em></h2>
            <p>Gunakan kontak kantor untuk mendapatkan informasi lebih lanjut mengenai kelurahan dan pelayanan.</p>
        </div>
        <div class="kt-home-contact-actions">
            <a class="kt-button kt-button-light" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp" aria-hidden="true"></i> Tanya melalui WhatsApp</a>
            <a class="kt-button kt-button-ghost" href="{{ route('kontak') }}">Semua informasi kontak <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>
@endsection