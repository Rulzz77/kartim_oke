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

        <div class="area-card" data-reveal>

            <div class="area-card-icon">
                <i class="bi bi-geo-alt"></i>
            </div>

            <div>
                <h3>Lokasi Kelurahan</h3>

                <p>
                    {{ config('kelurahan.alamat') }}
                </p>

                <small>
                    Lengkapi dengan informasi kecamatan,
                    kota/kabupaten, provinsi, dan batas wilayah resmi.
                </small>
            </div>

        </div>

    </div>

</section>

@endsection
