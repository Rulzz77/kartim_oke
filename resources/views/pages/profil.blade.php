@extends('layouts.app')

@section('title', 'Profil | Kelurahan Karang Timur')

@section('content')

<section class="page-hero">
    <div class="container" data-reveal>
        <span class="section-kicker">TENTANG KAMI</span>

        <h1>
            Profil <span>Kelurahan</span>
        </h1>

        <p>
            Mengenal lebih dekat Kelurahan Karang Timur.
        </p>

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Profil</span>
        </div>
    </div>
</section>


<section class="section">

    <div class="container profile-layout">

        <div class="profile-image" data-reveal>
            <div class="profile-image-inner">
                <i class="bi bi-buildings"></i>

                <span>KELURAHAN KARANG TIMUR</span>
            </div>

            <div class="image-decoration"></div>
        </div>


        <div class="profile-content" data-reveal>

            <span class="section-kicker">SEJARAH KELURAHAN</span>

            <h2>
                Mengenal Karang Timur
            </h2>

            <p>
                {{ config('kelurahan.sejarah') }}
            </p>

            <div class="profile-note">
                <i class="bi bi-info-circle"></i>
                Informasi ini akan dilengkapi setelah data sejarah resmi tersedia.
            </div>

        </div>

    </div>

</section>


<section class="section vision-section">

    <div class="container vision-grid">

        <div class="vision-card" data-reveal>

            <div class="vision-icon">
                <i class="bi bi-eye"></i>
            </div>

            <span class="section-kicker">ARAH DAN TUJUAN</span>

            <h2>Visi Kelurahan</h2>

            <p>
                {{ config('kelurahan.visi') }}
            </p>

        </div>


        <div class="mission-card" data-reveal>

            <div class="vision-icon">
                <i class="bi bi-bullseye"></i>
            </div>

            <span class="section-kicker">LANGKAH PELAKSANAAN</span>

            <h2>Misi Kelurahan</h2>

            <div class="mission-list">

                @foreach(config('kelurahan.misi') as $index => $mission)

                    <div class="mission-item">
                        <span>{{ sprintf('%02d', $index + 1) }}</span>

                        <p>{{ $mission }}</p>
                    </div>

                @endforeach

            </div>

        </div>

    </div>

    <div class="container" data-reveal>
        <div class="profile-note">
            <i class="bi bi-info-circle"></i>
            Rumusan visi dan misi ini masih bersifat sementara berdasarkan referensi awal dan akan diperbarui setelah mendapat konfirmasi resmi dari pihak Kelurahan Karang Timur.
        </div>
    </div>

</section>


<section class="section area-section">

    <div class="container">

        <div class="section-heading" data-reveal>
            <div>
                <span class="section-kicker">WILAYAH KELURAHAN</span>

                <h2>
                    Mengenal Wilayah
                    <span>Karang Timur</span>
                </h2>
            </div>
        </div>

        @php
            $areaDirectionIcons = [
                'utara' => 'bi-arrow-up',
                'timur' => 'bi-arrow-right',
                'selatan' => 'bi-arrow-down',
                'barat' => 'bi-arrow-left',
            ];
        @endphp

        <div class="area-overview-grid">
            <article class="area-location-card" data-reveal>
                <div class="area-card-heading">
                    <div class="area-card-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <span class="area-card-eyebrow">ALAMAT RESMI</span>
                        <h3>Lokasi Kelurahan</h3>
                    </div>
                </div>

                <p class="area-official-address">{{ config('kelurahan.alamat') }}</p>

                <div class="area-admin-grid">
                    <div class="area-admin-item">
                        <span>Kecamatan</span>
                        <strong>{{ config('kelurahan.kecamatan') }}</strong>
                    </div>
                    <div class="area-admin-item">
                        <span>Kota / Kabupaten</span>
                        <strong>{{ config('kelurahan.kota') }}</strong>
                    </div>
                    <div class="area-admin-item">
                        <span>Provinsi</span>
                        <strong>{{ config('kelurahan.provinsi') }}</strong>
                    </div>
                    <div class="area-admin-item">
                        <span>Kode Pos</span>
                        <strong>{{ config('kelurahan.kode_pos') }}</strong>
                    </div>
                </div>
            </article>

            <aside class="area-statistics-card" data-reveal>
                <div class="area-statistics-icon">
                    <i class="bi bi-map"></i>
                </div>
                <span class="area-card-eyebrow">LUAS WILAYAH</span>
                <div class="area-land-size">
                    <strong>{{ config('kelurahan.statistik.luas_wilayah') }}</strong>
                    <span>Ha</span>
                </div>
                <p>Kelurahan Karang Timur</p>
                <div class="area-rt-rw">
                    <div>
                        <strong>{{ number_format((int) config('kelurahan.statistik.jumlah_rt'), 0, ',', '.') }}</strong>
                        <span>RT</span>
                    </div>
                    <div>
                        <strong>{{ number_format((int) config('kelurahan.statistik.jumlah_rw'), 0, ',', '.') }}</strong>
                        <span>RW</span>
                    </div>
                </div>
                <small>Data wilayah tahun {{ config('kelurahan.statistik.tahun_data') }}</small>
            </aside>
        </div>

        <div class="area-boundary-layout">
            <article class="area-map-card" data-reveal>
                <div class="area-map-heading">
                    <span class="area-card-eyebrow">PETA WILAYAH</span>
                    <h3>Kelurahan Karang Timur</h3>
                </div>
                <a href="{{ asset('images/peta-batas-kelurahan-karang-timur.jpg') }}" target="_blank" rel="noopener noreferrer" aria-label="Buka peta wilayah Kelurahan Karang Timur dalam ukuran penuh">
                    <img
                        src="{{ asset('images/peta-batas-kelurahan-karang-timur.jpg') }}"
                        alt="Peta wilayah Kelurahan Karang Timur, Kecamatan Karang Tengah, Kota Tangerang"
                        loading="lazy"
                        decoding="async"
                    >
                </a>
                <small>Peta wilayah dari infografis luas wilayah tahun 2026.</small>
            </article>

            <article class="area-boundaries-card" data-reveal>
                <div class="area-map-heading">
                    <span class="area-card-eyebrow">BATAS ADMINISTRASI RESMI</span>
                    <h3>Batas Wilayah Kelurahan</h3>
                    <p>Wilayah yang berbatasan langsung dengan Kelurahan Karang Timur.</p>
                </div>

                <div class="area-boundaries-grid">
                    @foreach(config('kelurahan.batas_wilayah', []) as $direction => $regions)
                        <div class="area-boundary-item">
                            <div class="area-boundary-icon">
                                <i class="bi {{ $areaDirectionIcons[$direction] ?? 'bi-compass' }}" aria-hidden="true"></i>
                            </div>
                            <div>
                                <span>{{ ucfirst($direction) }}</span>
                                <ul>
                                    @foreach($regions as $region)
                                        <li>{{ $region }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a class="area-source-link" href="{{ config('kelurahan.sumber_batas_wilayah_url') }}" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                    {{ config('kelurahan.sumber_batas_wilayah') }}
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            </article>
        </div>

    </div>

</section>

@endsection
