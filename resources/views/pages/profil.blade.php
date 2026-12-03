@extends('layouts.app')

@section('title', 'Profil | Kelurahan Karang Timur')

@section('content')
@php
    $areaDirectionIcons = [
        'utara' => 'bi-arrow-up',
        'timur' => 'bi-arrow-right',
        'selatan' => 'bi-arrow-down',
        'barat' => 'bi-arrow-left',
    ];
    $stats = (array) config('kelurahan.statistik', []);
@endphp

<section class="kt-page-intro kt-page-intro-sand">
    <div class="kt-container">
        <div class="kt-breadcrumb"><a href="{{ route('home') }}">Beranda</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>Profil Kelurahan</span></div>
        <div class="kt-page-heading-row">
            <div><span class="kt-overline">TENTANG KAMI / 01</span><h1>Mengenal<br><em>Karang Timur.</em></h1></div>
            <p>Informasi wilayah, arah pembangunan, serta batas administrasi Kelurahan Karang Timur.</p>
        </div>
    </div>
</section>

<section class="kt-profile-story">
    <div class="kt-container kt-profile-story-grid">
        <div class="kt-profile-emblem" data-reveal>
            <div class="kt-profile-emblem-inner"><img src="{{ asset('images/logo-karang-timur-full.webp') }}" alt="Lambang Kelurahan Karang Timur" loading="lazy"></div>
            <span class="kt-profile-emblem-caption">KELURAHAN KARANG TIMUR · {{ config('kelurahan.kota') }}</span>
        </div>
        <div class="kt-profile-story-copy" data-reveal>
            <span class="kt-overline">SEKILAS KELURAHAN</span>
            <h2>Satu wilayah,<br><em>banyak cerita.</em></h2>
            <p>{{ config('kelurahan.sejarah') }}</p>
            <div class="kt-editorial-note"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Informasi sejarah sedang disiapkan dan akan diperbarui setelah memperoleh keterangan yang terverifikasi dari pihak kelurahan.</span></div>
            <div class="kt-profile-facts">
                <div><span>KECAMATAN</span><strong>{{ config('kelurahan.kecamatan') }}</strong></div>
                <div><span>KOTA</span><strong>{{ config('kelurahan.kota') }}</strong></div>
                <div><span>PROVINSI</span><strong>{{ config('kelurahan.provinsi') }}</strong></div>
            </div>
        </div>
    </div>
</section>

<section class="kt-vision-section">
    <div class="kt-container">
        <div class="kt-section-intro" data-reveal>
            <span class="kt-overline">ARAH PEMERINTAHAN</span>
            <h2>Tujuan dan langkah<br><em>pelayanan.</em></h2>
        </div>
        <div class="kt-vision-grid">
            <article class="kt-vision-card kt-vision-main" data-reveal>
                <span class="kt-vision-index">01 / VISI</span>
                <i class="bi bi-eye" aria-hidden="true"></i>
                <h3>Visi Kelurahan</h3>
                <p>{{ config('kelurahan.visi') }}</p>
            </article>
            <article class="kt-vision-card kt-mission-card" data-reveal>
                <span class="kt-vision-index">02 / MISI</span>
                <i class="bi bi-bullseye" aria-hidden="true"></i>
                <h3>Misi Kelurahan</h3>
                <ol>
                    @foreach(config('kelurahan.misi') as $index => $mission)
                        <li><span>{{ sprintf('%02d', $index + 1) }}</span><p>{{ $mission }}</p></li>
                    @endforeach
                </ol>
            </article>
        </div>
        <div class="kt-editorial-note kt-editorial-note-wide" data-reveal><i class="bi bi-info-circle" aria-hidden="true"></i><span>Rumusan visi dan misi masih bersifat sementara berdasarkan referensi awal dan akan diperbarui setelah mendapat konfirmasi resmi dari pihak Kelurahan Karang Timur.</span></div>
    </div>
</section>

<section class="kt-territory-section">
    <div class="kt-container">
        <div class="kt-section-intro kt-section-intro-inline" data-reveal>
            <div><span class="kt-overline">DATA ADMINISTRATIF</span><h2>Wilayah dalam angka.</h2></div>
            <p>Informasi luas wilayah dan pembagian lingkungan berdasarkan data yang dipublikasikan.</p>
        </div>

        <div class="kt-territory-top">
            <article class="kt-territory-map" data-reveal>
                <div class="kt-territory-map-head"><span>PETA BATAS WILAYAH</span><a href="{{ asset('images/peta-batas-kelurahan-karang-timur.jpg') }}" target="_blank" rel="noopener noreferrer">Buka ukuran penuh <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></div>
                <a href="{{ asset('images/peta-batas-kelurahan-karang-timur.jpg') }}" target="_blank" rel="noopener noreferrer" aria-label="Buka peta batas wilayah Kelurahan Karang Timur">
                    <img src="{{ asset('images/peta-batas-kelurahan-karang-timur.jpg') }}" alt="Peta batas wilayah Kelurahan Karang Timur" loading="lazy" decoding="async">
                </a>
            </article>
            <div class="kt-territory-stats">
                <article data-reveal><span>LUAS WILAYAH</span><strong>{{ $stats['luas_wilayah'] ?? '—' }} <small>Ha</small></strong><i class="bi bi-bounding-box" aria-hidden="true"></i></article>
                <article data-reveal><span>RUKUN TETANGGA</span><strong>{{ number_format((int) ($stats['jumlah_rt'] ?? 0), 0, ',', '.') }} <small>RT</small></strong><i class="bi bi-signpost" aria-hidden="true"></i></article>
                <article data-reveal><span>RUKUN WARGA</span><strong>{{ number_format((int) ($stats['jumlah_rw'] ?? 0), 0, ',', '.') }} <small>RW</small></strong><i class="bi bi-houses" aria-hidden="true"></i></article>
                <article data-reveal><span>TAHUN DATA</span><strong>{{ $stats['tahun_data'] ?? '—' }}</strong><i class="bi bi-calendar3" aria-hidden="true"></i></article>
            </div>
        </div>

        <div class="kt-address-strip" data-reveal>
            <i class="bi bi-geo-alt" aria-hidden="true"></i>
            <div><span>ALAMAT KANTOR KELURAHAN</span><strong>{{ config('kelurahan.alamat') }}</strong></div>
            <a href="{{ route('kontak') }}">Kontak kantor <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>

        <div class="kt-boundaries">
            <div class="kt-boundaries-heading" data-reveal><span class="kt-overline">BATAS ADMINISTRASI</span><h2>Wilayah yang<br><em>berdampingan.</em></h2><p>Kelurahan yang berbatasan langsung dengan Karang Timur.</p></div>
            <div class="kt-boundary-grid">
                @foreach(config('kelurahan.batas_wilayah', []) as $direction => $regions)
                    <article class="kt-boundary-card" data-reveal>
                        <span class="kt-boundary-direction"><i class="bi {{ $areaDirectionIcons[$direction] ?? 'bi-compass' }}" aria-hidden="true"></i> SEBELAH {{ strtoupper($direction) }}</span>
                        <ul>@foreach($regions as $region)<li>{{ $region }}</li>@endforeach</ul>
                    </article>
                @endforeach
            </div>
        </div>
        <a class="kt-source-link" href="{{ config('kelurahan.sumber_batas_wilayah_url') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Sumber peta batas wilayah: {{ config('kelurahan.sumber_batas_wilayah') }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
    </div>
</section>
@endsection