@extends('layouts.app')

@section('title', 'Infografis | Kelurahan Karang Timur')

@section('content')
@php
    $data = (array) config('kelurahan.statistik', []);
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

<section class="kt-page-intro kt-page-intro-ink">
    <div class="kt-container">
        <div class="kt-breadcrumb kt-breadcrumb-light"><a href="{{ route('home') }}">Beranda</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>Data Wilayah</span></div>
        <div class="kt-page-heading-row">
            <div><span class="kt-overline kt-overline-light">ANGKA DAN FAKTA / {{ $year }}</span><h1>Karang Timur<br><em>dalam angka.</em></h1></div>
            <p>Ringkasan informasi penduduk dan wilayah yang dipublikasikan untuk membantu masyarakat mengenal lingkungan tempat tinggalnya.</p>
        </div>
    </div>
</section>

<section class="kt-statistics-section">
    <div class="kt-container">
        <div class="kt-statistics-heading" data-reveal><span class="kt-overline">RINGKASAN DATA / TAHUN {{ $year }}</span><h2>Potret wilayah<br><em>secara ringkas.</em></h2></div>
        <div class="kt-statistics-grid">
            <article class="kt-stat-card kt-stat-population" data-reveal>
                <span class="kt-stat-label">JUMLAH PENDUDUK</span>
                <i class="bi bi-people" aria-hidden="true"></i>
                <strong data-count="{{ $total }}">{{ number_format($total, 0, ',', '.') }}</strong>
                <small>orang</small>
            </article>
            <article class="kt-stat-card" data-reveal>
                <span class="kt-stat-label">KEPALA KELUARGA</span>
                <i class="bi bi-house-heart" aria-hidden="true"></i>
                <strong data-count="{{ $families }}">{{ number_format($families, 0, ',', '.') }}</strong>
                <small>keluarga</small>
            </article>
            <article class="kt-stat-card" data-reveal>
                <span class="kt-stat-label">LUAS WILAYAH</span>
                <i class="bi bi-map" aria-hidden="true"></i>
                <strong>{{ $area }}</strong>
                <small>hektare</small>
            </article>
            <article class="kt-stat-card" data-reveal>
                <span class="kt-stat-label">PEMBAGIAN LINGKUNGAN</span>
                <i class="bi bi-signpost-split" aria-hidden="true"></i>
                <strong>{{ number_format($rt, 0, ',', '.') }} <small>RT</small> / {{ number_format($rw, 0, ',', '.') }} <small>RW</small></strong>
                <small>unit lingkungan</small>
            </article>
        </div>

        <article class="kt-demographic-panel" data-reveal>
            <div class="kt-demographic-heading">
                <div><span class="kt-overline">KOMPOSISI PENDUDUK</span><h2>Demografi {{ $year }}</h2><p>Perbandingan jumlah penduduk laki-laki dan perempuan.</p></div>
                <span class="kt-data-period">DATA {{ $year }}</span>
            </div>
            <div class="kt-demographic-body">
                <div class="kt-donut-wrap">
                    <div class="kt-donut" style="--male-share: {{ $malePercent }}%;" role="img" aria-label="Komposisi penduduk: {{ number_format($male, 0, ',', '.') }} laki-laki ({{ number_format($malePercent, 2, ',', '.') }} persen) dan {{ number_format($female, 0, ',', '.') }} perempuan ({{ number_format($femalePercent, 2, ',', '.') }} persen)">
                        <div><strong>{{ number_format($total, 0, ',', '.') }}</strong><span>penduduk</span></div>
                    </div>
                </div>
                <div class="kt-demographic-legend">
                    <div class="kt-legend-item">
                        <div><span><i class="kt-legend-dot kt-dot-male" aria-hidden="true"></i> Laki-laki</span><strong>{{ number_format($male, 0, ',', '.') }} orang</strong></div>
                        <div class="kt-legend-track"><span style="width: {{ $malePercent }}%;"></span></div>
                        <small>{{ number_format($malePercent, 2, ',', '.') }}% dari jumlah penduduk</small>
                    </div>
                    <div class="kt-legend-item">
                        <div><span><i class="kt-legend-dot kt-dot-female" aria-hidden="true"></i> Perempuan</span><strong>{{ number_format($female, 0, ',', '.') }} orang</strong></div>
                        <div class="kt-legend-track"><span style="width: {{ $femalePercent }}%;"></span></div>
                        <small>{{ number_format($femalePercent, 2, ',', '.') }}% dari jumlah penduduk</small>
                    </div>
                </div>
            </div>
        </article>

        <div class="kt-data-note" data-reveal>
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            <div><strong>Sumber dan catatan data</strong><p>{{ $data['sumber'] ?? 'Data statistik Kelurahan Karang Timur.' }} {{ $data['catatan'] ?? '' }}</p></div>
        </div>

        <div class="kt-statistics-footer" data-reveal>
            <div><span class="kt-overline">JELAJAHI LEBIH LANJUT</span><h3>Lihat peta dan batas wilayah.</h3></div>
            <a href="{{ route('profil') }}" class="kt-button kt-button-dark">Buka profil wilayah <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>
@endsection