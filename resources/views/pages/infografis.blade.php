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

    $jumlahRumahTangga = (int) ($statistik['jumlah_rumah_tangga'] ?? 0);
    $rataAnggotaRumahTangga = (int) ($statistik['rata_rata_anggota_rumah_tangga'] ?? 0);
    $kelompokUmur = (array) ($statistik['kelompok_umur'] ?? []);
    $nilaiUmurTerbesar = count($kelompokUmur) > 0 ? max(array_column($kelompokUmur, 'jumlah')) : 1;

    $totalUmur = (int) ($statistik['total_penduduk_umur'] ?? 0);
    $usiaMuda = (int) ($statistik['usia_0_14'] ?? 0);
    $usiaProduktif = (int) ($statistik['usia_15_64'] ?? 0);
    $usiaLansia = (int) ($statistik['usia_65_plus'] ?? 0);
    $persenUsiaMuda = $totalUmur > 0 ? round(($usiaMuda / $totalUmur) * 100, 1) : 0;
    $persenUsiaProduktif = $totalUmur > 0 ? round(($usiaProduktif / $totalUmur) * 100, 1) : 0;
    $persenUsiaLansia = $totalUmur > 0 ? round(($usiaLansia / $totalUmur) * 100, 1) : 0;
@endphp

<section class="page-hero">
    <div class="container" data-reveal>
        <span class="section-kicker">DATA DAN INFORMASI</span>
        <h1>Statistik <span>Kelurahan</span></h1>
        <p>
            Gambaran data kependudukan dan wilayah Kelurahan Karang Timur,
            disertai grafik, periode data, dan sumber resmi.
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
            <span class="section-kicker">RINGKASAN DATA</span>
            <h2>Karang Timur dalam <span>Angka</span></h2>
            <p>
                Indikator utama dari publikasi BPS dan Satu Data Kota Tangerang.
                Periode setiap data ditampilkan langsung pada kartu.
            </p>
        </div>

        <div class="stats-overview">

            <article class="stat-card stat-card-primary" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-people"></i></div>
                <span class="stat-card-label">JUMLAH PENDUDUK</span>
                <strong class="stat-card-value">{{ number_format($jumlahPenduduk, 0, ',', '.') }}</strong>
                <span class="stat-card-meta">Jiwa · {{ $statistik['label_penduduk'] ?? 'Sumber BPS 2024' }}</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-bounding-box"></i></div>
                <span class="stat-card-label">LUAS WILAYAH</span>
                <strong class="stat-card-value">{{ number_format((float) ($statistik['luas_km2'] ?? 0), 2, ',', '.') }}</strong>
                <span class="stat-card-meta">Km² · Data 2025</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-diagram-3"></i></div>
                <span class="stat-card-label">RUKUN WARGA</span>
                <strong class="stat-card-value">{{ number_format((int) ($statistik['jumlah_rw'] ?? 0), 0, ',', '.') }}</strong>
                <span class="stat-card-meta">RW · Data 2025</span>
            </article>

            <article class="stat-card" data-reveal>
                <div class="stat-card-icon"><i class="bi bi-houses"></i></div>
                <span class="stat-card-label">RUKUN TETANGGA</span>
                <strong class="stat-card-value">{{ number_format((int) ($statistik['jumlah_rt'] ?? 0), 0, ',', '.') }}</strong>
                <span class="stat-card-meta">RT · Data 2025</span>
            </article>

        </div>

        <div class="stats-analysis-grid">

            <article class="stats-panel" data-reveal>
                <span class="stats-panel-kicker">DEMOGRAFI · PUBLIKASI BPS 2024</span>
                <h3>Komposisi Penduduk</h3>
                <p class="gender-note">
                    Perbandingan jumlah penduduk laki-laki dan perempuan
                    pada tabel statistik sektoral BPS Kota Tangerang.
                </p>

                <div class="gender-bar" role="img" aria-label="Laki-laki {{ $persenLaki }} persen dan perempuan {{ $persenPerempuan }} persen">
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
                    <a href="{{ $statistik['tautan_penduduk'] }}" target="_blank" rel="noopener noreferrer">Lihat publikasi statistik sektoral</a>
                </div>
            </article>

            <article class="stats-panel" data-reveal>
                <span class="stats-panel-kicker">ADMINISTRASI WILAYAH · 2025</span>
                <h3>Pembagian Wilayah</h3>
                <p class="gender-note">
                    Data jumlah RT, RW, dan luas Kelurahan Karang Timur.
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
                    <span>Luas wilayah</span>
                    <strong>{{ number_format((float) ($statistik['luas_km2'] ?? 0), 2, ',', '.') }} km²</strong>
                </div>

                <div class="stats-source">
                    Sumber: {{ $statistik['sumber_wilayah'] }}.
                    <br>
                    <a href="{{ $statistik['tautan_rt'] }}" target="_blank" rel="noopener noreferrer">Data RT</a>
                    ·
                    <a href="{{ $statistik['tautan_rw'] }}" target="_blank" rel="noopener noreferrer">Data RW</a>
                    ·
                    <a href="{{ $statistik['tautan_luas'] }}" target="_blank" rel="noopener noreferrer">Data luas wilayah</a>
                </div>
            </article>

        </div>

        <div class="stats-history-heading" data-reveal>
            <span class="section-kicker">DATA HISTORIS · JUNI 2020</span>
            <h2>Gambaran <span>Kependudukan</span></h2>
            <p>
                Rincian di bawah berasal dari Bank Data Kecamatan Karang Tengah
                dan dipisahkan dari publikasi BPS 2024 karena periode datanya berbeda.
            </p>
        </div>

        <div class="stats-analysis-grid">

            <article class="stats-panel" data-reveal>
                <span class="stats-panel-kicker">RUMAH TANGGA · JUNI 2020</span>
                <h3>Jumlah Rumah Tangga</h3>

                <div class="household-highlight">
                    <strong>{{ number_format($jumlahRumahTangga, 0, ',', '.') }}</strong>
                    <span>rumah tangga</span>
                </div>

                <div class="household-average">
                    <strong>{{ $rataAnggotaRumahTangga }}</strong>
                    <span>rata-rata anggota per rumah tangga</span>
                </div>

                <p class="gender-note">
                    Sumber ini mencatat rumah tangga, bukan angka KK yang diperbarui.
                    Karena itu, istilah pada statistik mengikuti istilah di publikasi.
                </p>

                <div class="stats-source">
                    Sumber: {{ $statistik['sumber_demografi_historis'] }}.
                    <br>
                    <a href="{{ $statistik['tautan_demografi_historis'] }}" target="_blank" rel="noopener noreferrer">Buka publikasi Kecamatan Karang Tengah 2020</a>
                </div>
            </article>

            <article class="stats-panel" data-reveal>
                <span class="stats-panel-kicker">STRUKTUR UMUR · JUNI 2020</span>
                <h3>Kelompok Usia Penduduk</h3>
                <p class="gender-note">
                    Pembagian kelompok usia dari total {{ number_format($totalUmur, 0, ',', '.') }}
                    penduduk yang tercatat pada data Juni 2020.
                </p>

                <div class="age-summary-list">
                    <div class="age-summary-item">
                        <div class="age-summary-label">
                            <span>Usia 0–14 tahun</span>
                            <strong>{{ number_format($usiaMuda, 0, ',', '.') }} · {{ number_format($persenUsiaMuda, 1, ',', '.') }}%</strong>
                        </div>
                        <div class="age-summary-track">
                            <span class="age-summary-child" style="width: {{ $persenUsiaMuda }}%"></span>
                        </div>
                    </div>

                    <div class="age-summary-item">
                        <div class="age-summary-label">
                            <span>Usia 15–64 tahun</span>
                            <strong>{{ number_format($usiaProduktif, 0, ',', '.') }} · {{ number_format($persenUsiaProduktif, 1, ',', '.') }}%</strong>
                        </div>
                        <div class="age-summary-track">
                            <span class="age-summary-working" style="width: {{ $persenUsiaProduktif }}%"></span>
                        </div>
                    </div>

                    <div class="age-summary-item">
                        <div class="age-summary-label">
                            <span>Usia 65 tahun ke atas</span>
                            <strong>{{ number_format($usiaLansia, 0, ',', '.') }} · {{ number_format($persenUsiaLansia, 1, ',', '.') }}%</strong>
                        </div>
                        <div class="age-summary-track">
                            <span class="age-summary-senior" style="width: {{ $persenUsiaLansia }}%"></span>
                        </div>
                    </div>
                </div>

                <div class="stats-source">
                    Sumber: Tabel 3.8, {{ $statistik['sumber_demografi_historis'] }}.
                    <br>
                    <a href="{{ $statistik['tautan_demografi_historis'] }}" target="_blank" rel="noopener noreferrer">Lihat tabel kelompok usia</a>
                </div>
            </article>

        </div>

        <article class="stats-panel age-detail-panel" data-reveal>
            <div class="age-detail-heading">
                <div>
                    <span class="stats-panel-kicker">RINCIAN KELOMPOK UMUR · JUNI 2020</span>
                    <h3>Distribusi Penduduk per Kelompok Umur</h3>
                    <p class="gender-note">
                        Grafik batang menampilkan jumlah penduduk di setiap rentang usia.
                        Panjang batang dibandingkan dengan kelompok usia berjumlah terbesar.
                    </p>
                </div>
                <span class="age-chart-total">{{ number_format($totalUmur, 0, ',', '.') }} jiwa</span>
            </div>

            <div class="age-chart">
                @foreach($kelompokUmur as $kelompok)
                    @php
                        $nilaiKelompok = (int) ($kelompok['jumlah'] ?? 0);
                        $lebarKelompok = $nilaiUmurTerbesar > 0
                            ? round(($nilaiKelompok / $nilaiUmurTerbesar) * 100, 1)
                            : 0;
                    @endphp
                    <div class="age-row">
                        <div class="age-row-label">
                            <span>{{ $kelompok['label'] }}</span>
                            <strong>{{ number_format($nilaiKelompok, 0, ',', '.') }}</strong>
                        </div>
                        <div class="age-track">
                            <span style="width: {{ $lebarKelompok }}%"></span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="stats-source">
                Sumber: Tabel 3.5, {{ $statistik['sumber_demografi_historis'] }}.
                <br>
                <a href="{{ $statistik['tautan_demografi_historis'] }}" target="_blank" rel="noopener noreferrer">Lihat publikasi sumber kelompok umur</a>
            </div>
        </article>

        <div class="stats-note" data-reveal>
            <strong>Penting tentang periode data:</strong>
            Angka penduduk 17.966 jiwa dan komposisi laki-laki/perempuan berasal dari
            publikasi statistik sektoral BPS Kota Tangerang Tahun Anggaran 2024.
            Jumlah rumah tangga serta struktur usia adalah data historis per Juni 2020,
            bukan angka terbaru saat ini. Angka tersebut ditampilkan sebagai data historis
            karena belum ditemukan data rinci rumah tangga dan kelompok umur tingkat kelurahan
            yang lebih baru dan dapat diverifikasi. Untuk pembaruan terkini, diperlukan konfirmasi
            dari Kelurahan Karang Timur atau Disdukcapil.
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
