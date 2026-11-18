@extends('layouts.app')

@section('title', 'Statistik | Kelurahan Karang Timur')

@section('content')

@php
    $data = config('kelurahan.statistik', []);

    $total = (int) ($data['jumlah_penduduk'] ?? 0);
    $male = (int) ($data['laki_laki'] ?? 0);
    $female = (int) ($data['perempuan'] ?? 0);
    $malePercent = $total > 0 ? round(($male / $total) * 100, 1) : 0;
    $femalePercent = $total > 0 ? round(($female / $total) * 100, 1) : 0;

    $ageTotal = (int) ($data['total_penduduk_umur'] ?? 0);
    $ageGroups = (array) ($data['kelompok_umur'] ?? []);
    $maxAge = count($ageGroups) ? max(array_column($ageGroups, 'jumlah')) : 1;

    $ageChild = (int) ($data['usia_0_14'] ?? 0);
    $ageWork = (int) ($data['usia_15_64'] ?? 0);
    $ageSenior = (int) ($data['usia_65_plus'] ?? 0);

    $pctChild = $ageTotal > 0 ? round(($ageChild / $ageTotal) * 100, 1) : 0;
    $pctWork = $ageTotal > 0 ? round(($ageWork / $ageTotal) * 100, 1) : 0;
    $pctSenior = $ageTotal > 0 ? round(($ageSenior / $ageTotal) * 100, 1) : 0;
@endphp

<section class="page-hero stats-hero">
    <div class="container" data-reveal>
        <span class="section-kicker">DATA KELURAHAN</span>
        <h1>Statistik <span>Karang Timur</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Infografis</span>
        </div>
    </div>
</section>

<section class="section stats-dashboard-section">
    <div class="container">

        <div class="stats-overview stats-dashboard-overview">

            <article class="stat-card stat-card-primary" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-people"></i></div>
                <span class="stat-card-label">PENDUDUK</span>
                <strong class="stat-card-value">{{ number_format($total, 0, ',', '.') }}</strong>
                <span class="stat-card-meta">Jiwa · BPS 2024</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-bounding-box"></i></div>
                <span class="stat-card-label">LUAS WILAYAH</span>
                <strong class="stat-card-value">{{ number_format((float) ($data['luas_km2'] ?? 0), 2, ',', '.') }}</strong>
                <span class="stat-card-meta">Km² · 2025</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-diagram-3"></i></div>
                <span class="stat-card-label">RW</span>
                <strong class="stat-card-value">{{ number_format((int) ($data['jumlah_rw'] ?? 0), 0, ',', '.') }}</strong>
                <span class="stat-card-meta">Wilayah administrasi</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-houses"></i></div>
                <span class="stat-card-label">RT</span>
                <strong class="stat-card-value">{{ number_format((int) ($data['jumlah_rt'] ?? 0), 0, ',', '.') }}</strong>
                <span class="stat-card-meta">Wilayah administrasi</span>
            </article>

        </div>

        <div class="stats-dashboard-grid">

            <article class="stats-panel chart-panel" data-reveal>
                <div class="chart-panel-heading">
                    <div>
                        <span class="stats-panel-kicker">BPS KOTA TANGERANG · 2024</span>
                        <h3>Jenis Kelamin</h3>
                    </div>
                </div>

                <div class="gender-chart-layout">
                    <div class="gender-donut" style="--male-share: {{ $malePercent }}%">
                        <div class="gender-donut-center">
                            <strong>{{ number_format($total, 0, ',', '.') }}</strong>
                            <span>jiwa</span>
                        </div>
                    </div>

                    <div class="gender-chart-legend">
                        <div class="gender-chart-item">
                            <span class="gender-chart-name"><i class="gender-dot gender-dot-male"></i>Laki-laki</span>
                            <strong>{{ number_format($male, 0, ',', '.') }}</strong>
                            <small>{{ number_format($malePercent, 1, ',', '.') }}%</small>
                        </div>
                        <div class="gender-chart-item">
                            <span class="gender-chart-name"><i class="gender-dot gender-dot-female"></i>Perempuan</span>
                            <strong>{{ number_format($female, 0, ',', '.') }}</strong>
                            <small>{{ number_format($femalePercent, 1, ',', '.') }}%</small>
                        </div>
                    </div>
                </div>

                <details class="stats-source-details">
                    <summary>Sumber data</summary>
                    <p>{{ $data['sumber_penduduk'] }}</p>
                    <a href="{{ $data['tautan_penduduk'] }}" target="_blank" rel="noopener noreferrer">Buka sumber BPS</a>
                </details>
            </article>

            <article class="stats-panel chart-panel" data-reveal>
                <div class="chart-panel-heading">
                    <div>
                        <span class="stats-panel-kicker">DATA HISTORIS · JUNI 2020</span>
                        <h3>Kelompok Usia</h3>
                    </div>
                    <span class="age-chart-total">{{ number_format($ageTotal, 0, ',', '.') }} jiwa</span>
                </div>

                <div class="age-summary-list age-summary-compact">
                    <div class="age-summary-item">
                        <div class="age-summary-label">
                            <span>0–14 tahun</span>
                            <strong>{{ number_format($ageChild, 0, ',', '.') }} · {{ number_format($pctChild, 1, ',', '.') }}%</strong>
                        </div>
                        <div class="age-summary-track">
                            <span class="age-summary-child" style="width: {{ $pctChild }}%"></span>
                        </div>
                    </div>

                    <div class="age-summary-item">
                        <div class="age-summary-label">
                            <span>15–64 tahun</span>
                            <strong>{{ number_format($ageWork, 0, ',', '.') }} · {{ number_format($pctWork, 1, ',', '.') }}%</strong>
                        </div>
                        <div class="age-summary-track">
                            <span class="age-summary-working" style="width: {{ $pctWork }}%"></span>
                        </div>
                    </div>

                    <div class="age-summary-item">
                        <div class="age-summary-label">
                            <span>65+ tahun</span>
                            <strong>{{ number_format($ageSenior, 0, ',', '.') }} · {{ number_format($pctSenior, 1, ',', '.') }}%</strong>
                        </div>
                        <div class="age-summary-track">
                            <span class="age-summary-senior" style="width: {{ $pctSenior }}%"></span>
                        </div>
                    </div>
                </div>

                <details class="stats-source-details">
                    <summary>Sumber data</summary>
                    <p>{{ $data['sumber_demografi_historis'] }}</p>
                    <a href="{{ $data['tautan_demografi_historis'] }}" target="_blank" rel="noopener noreferrer">Buka data kelompok usia</a>
                </details>
            </article>

            <article class="stats-panel chart-panel" data-reveal>
                <div class="chart-panel-heading">
                    <div>
                        <span class="stats-panel-kicker">BANK DATA KECAMATAN · JUNI 2020</span>
                        <h3>Rumah Tangga</h3>
                    </div>
                </div>

                <div class="household-visual">
                    <div>
                        <strong>{{ number_format((int) ($data['jumlah_rumah_tangga'] ?? 0), 0, ',', '.') }}</strong>
                        <span>rumah tangga</span>
                    </div>
                    <div class="household-average-badge">
                        <strong>{{ (int) ($data['rata_rata_anggota_rumah_tangga'] ?? 0) }}</strong>
                        <span>rata-rata anggota</span>
                    </div>
                </div>

                <details class="stats-source-details">
                    <summary>Sumber data</summary>
                    <p>{{ $data['sumber_demografi_historis'] }}</p>
                    <a href="{{ $data['tautan_demografi_historis'] }}" target="_blank" rel="noopener noreferrer">Buka publikasi 2020</a>
                </details>
            </article>

            <article class="stats-panel chart-panel" data-reveal>
                <div class="chart-panel-heading">
                    <div>
                        <span class="stats-panel-kicker">DATA WILAYAH · 2025</span>
                        <h3>Administrasi Wilayah</h3>
                    </div>
                </div>

                <div class="territory-visual">
                    <div class="territory-count">
                        <strong>{{ number_format((int) ($data['jumlah_rw'] ?? 0), 0, ',', '.') }}</strong>
                        <span>RW</span>
                    </div>
                    <div class="territory-count">
                        <strong>{{ number_format((int) ($data['jumlah_rt'] ?? 0), 0, ',', '.') }}</strong>
                        <span>RT</span>
                    </div>
                </div>

                <div class="territory-area">
                    <span>Luas wilayah</span>
                    <strong>{{ number_format((float) ($data['luas_km2'] ?? 0), 2, ',', '.') }} km²</strong>
                </div>

                <details class="stats-source-details">
                    <summary>Sumber data</summary>
                    <p>{{ $data['sumber_wilayah'] }}</p>
                    <a href="{{ $data['tautan_rt'] }}" target="_blank" rel="noopener noreferrer">RT</a>
                    ·
                    <a href="{{ $data['tautan_rw'] }}" target="_blank" rel="noopener noreferrer">RW</a>
                    ·
                    <a href="{{ $data['tautan_luas'] }}" target="_blank" rel="noopener noreferrer">Luas wilayah</a>
                </details>
            </article>

        </div>

        <article class="stats-panel age-detail-panel" data-reveal>
            <div class="chart-panel-heading">
                <div>
                    <span class="stats-panel-kicker">DATA HISTORIS · JUNI 2020</span>
                    <h3>Distribusi Umur</h3>
                </div>
                <span class="age-chart-total">{{ count($ageGroups) }} kelompok</span>
            </div>

            <div class="age-chart age-chart-compact">
                @foreach($ageGroups as $group)
                    @php
                        $countAge = (int) ($group['jumlah'] ?? 0);
                        $widthAge = $maxAge > 0 ? round(($countAge / $maxAge) * 100, 1) : 0;
                    @endphp
                    <div class="age-row">
                        <div class="age-row-label">
                            <span>{{ $group['label'] }}</span>
                            <strong>{{ number_format($countAge, 0, ',', '.') }}</strong>
                        </div>
                        <div class="age-track">
                            <span style="width: {{ $widthAge }}%"></span>
                        </div>
                    </div>
                @endforeach
            </div>

            <details class="stats-source-details">
                <summary>Sumber data</summary>
                <p>{{ $data['sumber_demografi_historis'] }}</p>
                <a href="{{ $data['tautan_demografi_historis'] }}" target="_blank" rel="noopener noreferrer">Buka publikasi Kecamatan Karang Tengah 2020</a>
            </details>
        </article>

        <p class="stats-footnote">
            * Tahun data berbeda: penduduk 2024 · umur dan rumah tangga 2020 · wilayah 2025.
        </p>

    </div>
</section>

@endsection
