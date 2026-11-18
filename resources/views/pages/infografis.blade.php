@extends('layouts.app')

@section('title', 'Infografis | Kelurahan Karang Timur')

@section('content')

@php
    $statistik = config('kelurahan.statistik', []);
    $jumlahPenduduk = (int) ($statistik['jumlah_penduduk'] ?? 0);
    $lakiLaki = (int) ($statistik['laki_laki'] ?? 0);
    $perempuan = (int) ($statistik['perempuan'] ?? 0);
    $persenLaki = $jumlahPenduduk > 0 ? round(($lakiLaki / $jumlahPenduduk) * 100, 2) : 0;
    $persenPerempuan = $jumlahPenduduk > 0 ? round(($perempuan / $jumlahPenduduk) * 100, 2) : 0;
@endphp

<section class="page-hero">
    <div class="container" data-reveal>
        <span class="section-kicker">DATA DAN INFORMASI</span>

        <h1>
            Infografis <span>Kelurahan</span>
        </h1>

        <p>
            Statistik kependudukan dan kondisi wilayah
            Kelurahan Karang Timur berdasarkan sumber data yang dicantumkan.
        </p>

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Infografis</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="section-heading center-heading" data-reveal>
            <span class="section-kicker">DATA TERUKUR</span>
            <h2>Statistik <span>Kelurahan</span></h2>
            <p>
                Ringkasan data penduduk dan wilayah. Setiap indikator
                disertai tahun rujukan agar tidak disalahartikan sebagai data terkini.
            </p>
        </div>

        <div class="stats-overview">

            <article class="stat-card stat-card-primary" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-people"></i></div>
                <span class="stat-card-label">JUMLAH PENDUDUK</span>
                <strong class="stat-card-value">{{ number_format($jumlahPenduduk, 0, ',', '.') }}</strong>
                <span class="stat-card-meta">Jiwa · Data rujukan {{ $statistik['tahun_penduduk'] ?? 2022 }}</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-bounding-box"></i></div>
                <span class="stat-card-label">LUAS WILAYAH</span>
                <strong class="stat-card-value">{{ number_format((float) ($statistik['luas_km2'] ?? 0), 3, ',', '.') }}</strong>
                <span class="stat-card-meta">Km² · Data wilayah 2024</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-diagram-3"></i></div>
                <span class="stat-card-label">RUKUN WARGA</span>
                <strong class="stat-card-value">{{ number_format((int) ($statistik['jumlah_rw'] ?? 0), 0, ',', '.') }}</strong>
                <span class="stat-card-meta">RW · Data Satu Data 2025</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-houses"></i></div>
                <span class="stat-card-label">RUKUN TETANGGA</span>
                <strong class="stat-card-value">{{ number_format((int) ($statistik['jumlah_rt'] ?? 0), 0, ',', '.') }}</strong>
                <span class="stat-card-meta">RT · Data Satu Data 2025</span>
            </article>

        </div>

        <div class="stats-analysis-grid">

            <article class="stats-panel" data-reveal>
                <span class="stats-panel-kicker">DEMOGRAFI · RUJUKAN {{ $statistik['tahun_penduduk'] ?? 2022 }}</span>
                <h3>Komposisi Penduduk</h3>
                <p class="gender-note">
                    Perbandingan jumlah penduduk laki-laki dan perempuan
                    dari data rujukan tahun {{ $statistik['tahun_penduduk'] ?? 2022 }}.
                </p>

                <div class="gender-bar" role="img" aria-label="Grafik komposisi penduduk laki-laki dan perempuan">
                    <span class="gender-bar-male" style="width: {{ $persenLaki }}%"></span>
                    <span class="gender-bar-female" style="width: {{ $persenPerempuan }}%"></span>
                </div>

                <div class="gender-legend">
                    <div class="gender-legend-row">
                        <span class="gender-legend-label">
                            <i class="gender-dot gender-dot-male"></i>
                            Laki-laki
                        </span>
                        <strong>{{ number_format($lakiLaki, 0, ',', '.') }} · {{ number_format($persenLaki, 2, ',', '.') }}%</strong>
                    </div>
                    <div class="gender-legend-row">
                        <span class="gender-legend-label">
                            <i class="gender-dot gender-dot-female"></i>
                            Perempuan
                        </span>
                        <strong>{{ number_format($perempuan, 0, ',', '.') }} · {{ number_format($persenPerempuan, 2, ',', '.') }}%</strong>
                    </div>
                </div>

                <div class="stats-source">
                    Sumber: {{ $statistik['sumber_penduduk'] }}.
                    <br>
                    <a href="{{ $statistik['tautan_penduduk'] }}" target="_blank" rel="noopener noreferrer">Buka publikasi BPS</a>
                    ·
                    <a href="{{ $statistik['tautan_tabel_penduduk'] }}" target="_blank" rel="noopener noreferrer">Lihat tabel statistik sektoral</a>
                </div>
            </article>

            <article class="stats-panel" data-reveal>
                <span class="stats-panel-kicker">ADMINISTRASI WILAYAH · 2025</span>
                <h3>Pembagian Wilayah</h3>
                <p class="gender-note">
                    Jumlah satuan lingkungan administrasi yang tercatat pada sumber data pemerintah.
                </p>

                <div class="stat-admin-grid">
                    <div class="admin-stat">
                        <strong>{{ number_format((int) ($statistik['jumlah_rw'] ?? 0), 0, ',', '.') }}</strong>
                        <span>Rukun Warga (RW)</span>
                    </div>
                    <div class="admin-stat">
                        <strong>{{ number_format((int) ($statistik['jumlah_rt'] ?? 0), 0, ',', '.') }}</strong>
                        <span>Rukun Tetangga (RT)</span>
                    </div>
                </div>

                <div class="stat-area-row">
                    <span>Luas wilayah (data 2024)</span>
                    <strong>{{ number_format((float) ($statistik['luas_km2'] ?? 0), 3, ',', '.') }} km²</strong>
                </div>

                <div class="stats-source">
                    Sumber: {{ $statistik['sumber_wilayah'] }}.
                    <br>
                    <a href="{{ $statistik['tautan_rt'] }}" target="_blank" rel="noopener noreferrer">Data RT</a>
                    ·
                    <a href="{{ $statistik['tautan_rw'] }}" target="_blank" rel="noopener noreferrer">Data RW</a>
                    ·
                    <a href="{{ $statistik['tautan_luas'] }}" target="_blank" rel="noopener noreferrer">Profil Daerah 2025</a>
                </div>
            </article>

        </div>

        <div class="stats-note" data-reveal>
            <strong>Catatan tahun data:</strong>
            Angka penduduk 17.966 jiwa (8.995 laki-laki dan 8.971 perempuan)
            merupakan data rujukan tahun 2022 yang dipublikasikan dalam sumber statistik BPS 2023,
            bukan jumlah penduduk terkini tahun 2026. Data RT/RW merujuk pada seri Satu Data tahun 2025,
            sedangkan luas wilayah merujuk pada data tahun 2024 yang dimuat dalam Profil Daerah Kota Tangerang 2025.
            Untuk angka penduduk terbaru, diperlukan pembaruan atau konfirmasi dari pihak kelurahan/Disdukcapil.
        </div>

        <div class="documentation-section" data-reveal>
            <div class="section-heading">
                <div>
                    <span class="section-kicker">GALERI KEGIATAN</span>
                    <h2>Dokumentasi <span>Kelurahan</span></h2>
                    <p>
                        Dokumentasi kegiatan dan aktivitas Kelurahan Karang Timur.
                    </p>
                </div>
            </div>

            <div class="documentation-placeholder">
                <div class="documentation-placeholder-icon">
                    <i class="bi bi-images"></i>
                </div>
                <h3>Galeri Kegiatan Kelurahan</h3>
                <p>
                    Foto kegiatan kelurahan dapat ditambahkan pada folder public/images setelah tersedia.
                </p>
            </div>
        </div>

    </div>
</section>

@endsection
