@extends('layouts.app')

@section('title', 'Infografis | Kelurahan Karang Timur')

@section('content')

@php
    $data = config('kelurahan.statistik', []);
    $total = (int) ($data['jumlah_penduduk'] ?? 0);
    $male = (int) ($data['laki_laki'] ?? 0);
    $female = (int) ($data['perempuan'] ?? 0);
    $families = (int) ($data['jumlah_keluarga'] ?? 0);
    $rt = (int) ($data['jumlah_rt'] ?? 0);
    $rw = (int) ($data['jumlah_rw'] ?? 0);
    $year = (int) ($data['tahun_data'] ?? 2026);

    $malePercent = $total > 0 ? round(($male / $total) * 100, 2) : 0;
    $femalePercent = $total > 0 ? round(($female / $total) * 100, 2) : 0;
    $largestRegionValue = max($rt, $rw, 1);
    $rtWidth = round(($rt / $largestRegionValue) * 100, 1);
    $rwWidth = round(($rw / $largestRegionValue) * 100, 1);
@endphp

<section class="page-hero infographic-hero">
    <div class="container" data-reveal>
        <span class="section-kicker">DATA DAN INFORMASI • TAHUN {{ $year }}</span>
        <h1>Infografis <span>Kelurahan</span></h1>
        <p>Data kependudukan, demografi, dan wilayah Kelurahan Karang Timur Tahun {{ $year }}.</p>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
            <span>Infografis</span>
        </div>
    </div>
</section>

<section class="section infographic-statistics-section">
    <div class="container">
        <div class="infographic-three-grid">

            <article class="infographic-stat-card population-card" data-reveal>
                <div class="infographic-card-heading">
                    <div class="infographic-icon" aria-hidden="true">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <span class="infographic-kicker">DATA KEPENDUDUKAN</span>
                </div>

                <h2>Jumlah Penduduk</h2>
                <p class="infographic-description">Statistik jumlah penduduk berdasarkan data kependudukan resmi.</p>

                <div class="population-visual">
                    <div class="population-number">
                        <strong>{{ number_format($total, 0, ',', '.') }}</strong>
                        <span>orang</span>
                    </div>
                    <div class="population-illustration" aria-hidden="true">
                        @for ($i = 0; $i < 9; $i++)
                            <i class="bi bi-person-fill"></i>
                        @endfor
                    </div>
                </div>

                <div class="infographic-card-footer">
                    <span>{{ number_format($families, 0, ',', '.') }} kepala keluarga</span>
                    <strong>Data {{ $year }}</strong>
                </div>
            </article>

            <article class="infographic-stat-card" data-reveal>
                <div class="infographic-card-heading">
                    <div class="infographic-icon" aria-hidden="true">
                        <i class="bi bi-gender-ambiguous"></i>
                    </div>
                    <span class="infographic-kicker">DEMOGRAFI</span>
                </div>

                <h2>Laki-laki dan Perempuan</h2>
                <p class="infographic-description">Informasi komposisi penduduk berdasarkan jenis kelamin.</p>

                <div class="demographic-visual">
                    <div
                        class="demographic-donut"
                        role="img"
                        aria-label="Komposisi penduduk: {{ number_format($male, 0, ',', '.') }} laki-laki dan {{ number_format($female, 0, ',', '.') }} perempuan"
                        style="--male-share: {{ $malePercent }}%;"
                    >
                        <div class="demographic-donut-center">
                            <strong>{{ number_format($total, 0, ',', '.') }}</strong>
                            <span>penduduk</span>
                        </div>
                    </div>

                    <div class="demographic-legend">
                        <div class="demographic-legend-item">
                            <span class="demographic-legend-label">
                                <i class="demographic-dot male-dot" aria-hidden="true"></i>
                                Laki-laki
                            </span>
                            <strong>{{ number_format($male, 0, ',', '.') }}</strong>
                            <small>{{ number_format($malePercent, 2, ',', '.') }}%</small>
                        </div>
                        <div class="demographic-legend-item">
                            <span class="demographic-legend-label">
                                <i class="demographic-dot female-dot" aria-hidden="true"></i>
                                Perempuan
                            </span>
                            <strong>{{ number_format($female, 0, ',', '.') }}</strong>
                            <small>{{ number_format($femalePercent, 2, ',', '.') }}%</small>
                        </div>
                    </div>
                </div>

                <div class="infographic-card-footer">
                    <span>Komposisi berdasarkan jenis kelamin</span>
                    <strong>Data {{ $year }}</strong>
                </div>
            </article>

            <article class="infographic-stat-card" data-reveal>
                <div class="infographic-card-heading">
                    <div class="infographic-icon" aria-hidden="true">
                        <i class="bi bi-houses-fill"></i>
                    </div>
                    <span class="infographic-kicker">WILAYAH</span>
                </div>

                <h2>Data RT dan RW</h2>
                <p class="infographic-description">Informasi pembagian wilayah administrasi.</p>

                <div class="region-chart">
                    <div class="region-chart-row">
                        <div class="region-chart-label">
                            <span>Rukun Tetangga (RT)</span>
                            <strong>{{ number_format($rt, 0, ',', '.') }}</strong>
                        </div>
                        <div class="region-chart-track" role="img" aria-label="{{ $rt }} RT">
                            <span class="rt-bar" style="width: {{ $rtWidth }}%;"></span>
                        </div>
                    </div>

                    <div class="region-chart-row">
                        <div class="region-chart-label">
                            <span>Rukun Warga (RW)</span>
                            <strong>{{ number_format($rw, 0, ',', '.') }}</strong>
                        </div>
                        <div class="region-chart-track" role="img" aria-label="{{ $rw }} RW">
                            <span class="rw-bar" style="width: {{ $rwWidth }}%;"></span>
                        </div>
                    </div>
                </div>

                <div class="infographic-card-footer">
                    <span>Pembagian wilayah administrasi</span>
                    <strong>Data {{ $year }}</strong>
                </div>
            </article>

        </div>
    </div>
</section>

@endsection
