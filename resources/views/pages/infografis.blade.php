@extends('layouts.app')

@section('title', 'Infografis | Kelurahan Karang Timur')

@section('content')

<section class="page-hero infographic-hero">
    <div class="container" data-reveal>
        <span class="section-kicker">DATA DAN INFORMASI</span>
        <h1>Infografis <span>Kelurahan</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Infografis</span>
        </div>
    </div>
</section>

<section class="section infographic-statistics-section" style="padding-top: 64px;">
    <div class="container">
        <picture>
            <source
                media="(max-width: 767px)"
                srcset="{{ asset('images/infografis-dashboard-mobile.svg') }}"
            >
            <img
                src="{{ asset('images/infografis-dashboard.svg') }}"
                alt="Dashboard statistik Kelurahan Karang Timur: jumlah penduduk 17.966 jiwa, laki-laki 8.995, perempuan 8.971, serta 44 RT dan 14 RW. Sumber BPS Kota Tangerang tahun 2024."
                loading="lazy"
                decoding="async"
                style="display:block;width:100%;height:auto;border-radius:24px;box-shadow:0 18px 48px rgba(23,75,57,.10);"
            >
        </picture>
    </div>
</section>

@endsection
