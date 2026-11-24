@extends('layouts.app')

@section('title', 'Infografis | Kelurahan Karang Timur')

@section('content')

@php
    $data = config('kelurahan.statistik', []);
    $total = (int) ($data['jumlah_penduduk'] ?? 0);
    $male = (int) ($data['laki_laki'] ?? 0);
    $female = (int) ($data['perempuan'] ?? 0);
    $families = (int) ($data['jumlah_keluarga'] ?? 0);
    $area = $data['luas_wilayah'] ?? '—';
    $rt = (int) ($data['jumlah_rt'] ?? 0);
    $rw = (int) ($data['jumlah_rw'] ?? 0);
    $year = (int) ($data['tahun_data'] ?? 2026);

    $malePercent = $total > 0 ? round(($male / $total) * 100, 2) : 0;
    $femalePercent = $total > 0 ? round(($female / $total) * 100, 2) : 0;
@endphp

<section class="page-hero infographic-hero">
    <div class="container" data-reveal>
        <span class="section-kicker">DATA DAN INFORMASI • TAHUN {{ $year }}</span>
        <h1>Infografis <span>Kelurahan</span></h1>
        <p>Ringkasan data kependudukan dan wilayah Kelurahan Karang Timur Tahun {{ $year }}.</p>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
            <span>Infografis</span>
        </div>
    </div>
</section>

<section class="section infographic-statistics-section">
    <div class="container">

        <div class="infographic-summary-grid">
            <article class="infographic-summary-card summary-population" data-reveal>
                <div class="infographic-summary-top">
                    <span class="infographic-summary-icon"><i class="bi bi-people-fill" aria-hidden="true"></i></span>
                    <span class="infographic-summary-kicker">KEPENDUDUKAN</span>
                </div>
                <strong class="infographic-summary-value infographic-counter" data-count-to="{{ $total }}">{{ number_format($total, 0, ',', '.') }}</strong>
                <span class="infographic-summary-label">Jumlah Penduduk <small>orang</small></span>
                <span class="infographic-summary-meta">Data tahun {{ $year }}</span>
            </article>

            <article class="infographic-summary-card summary-family" data-reveal>
                <div class="infographic-summary-top">
                    <span class="infographic-summary-icon"><i class="bi bi-house-heart-fill" aria-hidden="true"></i></span>
                    <span class="infographic-summary-kicker">KELUARGA</span>
                </div>
                <strong class="infographic-summary-value infographic-counter" data-count-to="{{ $families }}">{{ number_format($families, 0, ',', '.') }}</strong>
                <span class="infographic-summary-label">Kepala Keluarga</span>
                <span class="infographic-summary-meta">Data tahun {{ $year }}</span>
            </article>

            <article class="infographic-summary-card summary-area" data-reveal>
                <div class="infographic-summary-top">
                    <span class="infographic-summary-icon"><i class="bi bi-map-fill" aria-hidden="true"></i></span>
                    <span class="infographic-summary-kicker">WILAYAH</span>
                </div>
                <strong class="infographic-summary-value">{{ $area }} <small>Ha</small></strong>
                <span class="infographic-summary-label">Luas Wilayah</span>
                <span class="infographic-summary-meta">Luas administratif kelurahan</span>
            </article>

            <article class="infographic-summary-card summary-admin" data-reveal>
                <div class="infographic-summary-top">
                    <span class="infographic-summary-icon"><i class="bi bi-buildings-fill" aria-hidden="true"></i></span>
                    <span class="infographic-summary-kicker">ADMINISTRASI</span>
                </div>
                <div class="infographic-admin-values">
                    <div><strong class="infographic-counter" data-count-to="{{ $rt }}">{{ number_format($rt, 0, ',', '.') }}</strong><span>RT</span></div>
                    <i aria-hidden="true"></i>
                    <div><strong class="infographic-counter" data-count-to="{{ $rw }}">{{ number_format($rw, 0, ',', '.') }}</strong><span>RW</span></div>
                </div>
                <span class="infographic-summary-label">Pembagian Wilayah</span>
                <span class="infographic-summary-meta">Data tahun {{ $year }}</span>
            </article>
        </div>

        <article class="infographic-demographic-panel" data-reveal>
            <div class="infographic-demographic-heading">
                <div>
                    <span class="infographic-summary-kicker">DATA DEMOGRAFI</span>
                    <h2>Komposisi Penduduk</h2>
                    <p>Perbandingan jumlah penduduk laki-laki dan perempuan di Kelurahan Karang Timur.</p>
                </div>
                <span class="infographic-year-chip">TAHUN {{ $year }}</span>
            </div>

            <div class="infographic-demographic-content">
                <div
                    class="demographic-donut"
                    role="img"
                    aria-label="Komposisi penduduk: {{ number_format($male, 0, ',', '.') }} laki-laki ({{ number_format($malePercent, 2, ',', '.') }} persen) dan {{ number_format($female, 0, ',', '.') }} perempuan ({{ number_format($femalePercent, 2, ',', '.') }} persen)"
                    data-animate-share="{{ $malePercent }}"
                    style="--male-share: 0%;"
                >
                    <div class="demographic-donut-center">
                        <strong class="infographic-counter" data-count-to="{{ $total }}">{{ number_format($total, 0, ',', '.') }}</strong>
                        <span>penduduk</span>
                    </div>
                </div>

                <div class="infographic-demographic-legend">
                    <div class="infographic-demographic-item">
                        <div class="infographic-demographic-label">
                            <span><i class="demographic-dot male-dot" aria-hidden="true"></i>Laki-laki</span>
                            <strong><span class="infographic-counter" data-count-to="{{ $male }}">{{ number_format($male, 0, ',', '.') }}</span> <small>orang</small></strong>
                        </div>
                        <div class="infographic-share-track" role="img" aria-label="{{ number_format($malePercent, 2, ',', '.') }} persen">
                            <span class="male-share-bar" style="width: {{ $malePercent }}%;"></span>
                        </div>
                        <small class="infographic-share-percent">{{ number_format($malePercent, 2, ',', '.') }}% dari jumlah penduduk</small>
                    </div>

                    <div class="infographic-demographic-item">
                        <div class="infographic-demographic-label">
                            <span><i class="demographic-dot female-dot" aria-hidden="true"></i>Perempuan</span>
                            <strong><span class="infographic-counter" data-count-to="{{ $female }}">{{ number_format($female, 0, ',', '.') }}</span> <small>orang</small></strong>
                        </div>
                        <div class="infographic-share-track" role="img" aria-label="{{ number_format($femalePercent, 2, ',', '.') }} persen">
                            <span class="female-share-bar" style="width: {{ $femalePercent }}%;"></span>
                        </div>
                        <small class="infographic-share-percent">{{ number_format($femalePercent, 2, ',', '.') }}% dari jumlah penduduk</small>
                    </div>
                </div>
            </div>
        </article>

        <div class="infographic-profile-link" data-reveal>
            <div class="infographic-profile-link-icon"><i class="bi bi-map" aria-hidden="true"></i></div>
            <div>
                <strong>Ingin melihat peta dan batas wilayah?</strong>
                <span>Informasi administrasi wilayah tersedia di halaman Profil Kelurahan.</span>
            </div>
            <a href="{{ route('profil') }}">Lihat Profil <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>

    </div>
</section>

@endsection
