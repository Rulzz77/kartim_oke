@extends('layouts.app')

@section('title', 'Infografis | Kelurahan Karang Timur')

@section('content')

@php
    $data = config('kelurahan.statistik', []);
    $total = (int) ($data['jumlah_penduduk'] ?? 0);
    $male = (int) ($data['laki_laki'] ?? 0);
    $female = (int) ($data['perempuan'] ?? 0);
    $rw = (int) ($data['jumlah_rw'] ?? 0);
    $rt = (int) ($data['jumlah_rt'] ?? 0);

    $malePercent = $total > 0 ? round(($male / $total) * 100, 2) : 0;
    $femalePercent = $total > 0 ? round(($female / $total) * 100, 2) : 0;
    $maxRegion = max($rw, $rt, 1);
    $rwWidth = round(($rw / $maxRegion) * 100, 1);
    $rtWidth = round(($rt / $maxRegion) * 100, 1);
    $sourceUrl = $data['tautan_sumber'] ?? '#';
    $sourceName = $data['sumber'] ?? 'BPS Kota Tangerang 2024';
    $dataYear = $data['tahun_data'] ?? 2024;
@endphp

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

<section class="section infographic-statistics-section">
    <div class="container">

        <div class="infographic-three-grid">

            <article class="infographic-stat-card population-card" data-reveal>
                <div class="infographic-card-heading">
                    <div class="infographic-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <span class="infographic-kicker">DATA KEPENDUDUKAN</span>
                </div>

                <h2>Jumlah Penduduk</h2>
                <p class="infographic-description">
                    Statistik jumlah penduduk berdasarkan data kependudukan resmi.
                </p>

                <div class="population-visual">
                    <div class="population-number">
                        <strong>{{ number_format($total, 0, ',', '.') }}</strong>
                        <span>Jiwa</span>
                    </div>
                    <div class="population-illustration" aria-hidden="true">
                        <i class="bi bi-person-fill"></i>
                        <i class="bi bi-person-fill"></i>
                        <i class="bi bi-person-fill"></i>
                        <i class="bi bi-person-fill"></i>
                        <i class="bi bi-person-fill"></i>
                        <i class="bi bi-person-fill"></i>
                        <i class="bi bi-person-fill"></i>
                        <i class="bi bi-person-fill"></i>
                        <i class="bi bi-person-fill"></i>
                    </div>
                </div>

                <div class="infographic-card-footer">
                    <span>Data tahun {{ $dataYear }}</span>
                    <details class="infographic-source">
                        <summary>Sumber data</summary>
                        <p>{{ $sourceName }}</p>
                        <a href="{{ $sourceUrl }}" target="_blank" rel="noopener noreferrer">Lihat publikasi resmi</a>
                    </details>
                </div>
            </article>

            <article class="infographic-stat-card demographic-card" data-reveal>
                <div class="infographic-card-heading">
                    <div class="infographic-icon">
                        <i class="bi bi-gender-ambiguous"></i>
                    </div>
                    <span class="infographic-kicker">DEMOGRAFI</span>
                </div>

                <h2>Laki-laki dan Perempuan</h2>
                <p class="infographic-description">
                    Informasi komposisi penduduk berdasarkan jenis kelamin.
                </p>

                <div class="demographic-visual">
                    <div
                        class="demographic-donut"
                        style="--male-share: {{ $malePercent }}%"
                        role="img"
                        aria-label="Laki-laki {{ $malePercent }} persen dan perempuan {{ $femalePercent }} persen"
                    >
                        <div class="demographic-donut-center">
                            <strong>{{ number_format($total, 0, ',', '.') }}</strong>
                            <span>Total jiwa</span>
                        </div>
                    </div>

                    <div class="demographic-legend">
                        <div class="demographic-legend-item">
                            <span class="demographic-legend-label">
                                <i class="demographic-dot male-dot"></i>
                                Laki-laki
                            </span>
                            <strong>{{ number_format($male, 0, ',', '.') }}</strong>
                            <small>{{ number_format($malePercent, 2, ',', '.') }}%</small>
                        </div>

                        <div class="demographic-legend-item">
                            <span class="demographic-legend-label">
                                <i class="demographic-dot female-dot"></i>
                                Perempuan
                            </span>
                            <strong>{{ number_format($female, 0, ',', '.') }}</strong>
                            <small>{{ number_format($femalePercent, 2, ',', '.') }}%</small>
                        </div>
                    </div>
                </div>

                <div class="infographic-card-footer">
                    <span>Data tahun {{ $dataYear }}</span>
                    <details class="infographic-source">
                        <summary>Sumber data</summary>
                        <p>{{ $sourceName }}</p>
                        <a href="{{ $sourceUrl }}" target="_blank" rel="noopener noreferrer">Lihat publikasi resmi</a>
                    </details>
                </div>
            </article>

            <article class="infographic-stat-card region-card" data-reveal>
                <div class="infographic-card-heading">
                    <div class="infographic-icon">
                        <i class="bi bi-houses-fill"></i>
                    </div>
                    <span class="infographic-kicker">WILAYAH</span>
                </div>

                <h2>Data RT dan RW</h2>
                <p class="infographic-description">
                    Informasi pembagian wilayah administrasi.
                </p>

                <div class="region-chart">
                    <div class="region-chart-row">
                        <div class="region-chart-label">
                            <span>RT</span>
                            <strong>{{ number_format($rt, 0, ',', '.') }}</strong>
                        </div>
                        <div class="region-chart-track">
                            <span class="rt-bar" style="width: {{ $rtWidth }}%"></span>
                        </div>
                    </div>

                    <div class="region-chart-row">
                        <div class="region-chart-label">
                            <span>RW</span>
                            <strong>{{ number_format($rw, 0, ',', '.') }}</strong>
                        </div>
                        <div class="region-chart-track">
                            <span class="rw-bar" style="width: {{ $rwWidth }}%"></span>
                        </div>
                    </div>
                </div>

                <div class="region-total">
                    <div>
                        <strong>{{ number_format($rt + $rw, 0, ',', '.') }}</strong>
                        <span>Total satuan RT + RW</span>
                    </div>
                    <i class="bi bi-diagram-3-fill"></i>
                </div>

                <div class="infographic-card-footer">
                    <span>Data tahun {{ $dataYear }}</span>
                    <details class="infographic-source">
                        <summary>Sumber data</summary>
                        <p>{{ $sourceName }}</p>
                        <a href="{{ $sourceUrl }}" target="_blank" rel="noopener noreferrer">Lihat publikasi resmi</a>
                    </details>
                </div>
            </article>

        </div>

    </div>
</section>

@endsection
