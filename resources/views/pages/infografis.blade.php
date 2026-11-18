@extends('layouts.app')

@section('title', 'Infografis | Kelurahan Karang Timur')

@section('content')

<section class="page-hero infographic-hero">
    <div class="container" data-reveal>
        <span class="section-kicker">DATA DAN INFORMASI • TAHUN 2026</span>
        <h1>Infografis <span>Kelurahan</span></h1>
        <p>Data kependudukan, demografi, dan wilayah Kelurahan Karang Timur berdasarkan materi resmi tahun 2026.</p>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Infografis</span>
        </div>
    </div>
</section>

<section class="section infographic-statistics-section" style="padding-top: 48px;">
    <div class="container">
        <picture>
            <source
                media="(max-width: 767px)"
                srcset="{{ asset('images/infografis-dashboard-mobile.svg') }}"
            >
            <img
                src="{{ asset('images/infografis-dashboard.svg') }}"
                alt="Infografis resmi Kelurahan Karang Timur tahun 2026: 17.817 penduduk, 8.807 laki-laki, 9.010 perempuan, 4.941 kepala keluarga, luas 152.620 Ha, 44 RT, 14 RW, serta jarak ke pusat pemerintahan."
                loading="eager"
                decoding="async"
                style="display:block;width:100%;height:auto;border-radius:24px;box-shadow:0 18px 48px rgba(11,45,82,.10);"
            >
        </picture>
        <p style="margin:18px 4px 0;color:#63778d;font-size:.9rem;">
            Sumber: Infografis resmi Kelurahan Karang Timur Tahun 2026.
        </p>
    </div>
</section>

@endsection
