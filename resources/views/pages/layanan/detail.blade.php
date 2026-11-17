@extends('layouts.app')

@section('title', $service['judul'] . ' | Kelurahan Karang Timur')

@section('content')

<!-- PAGE HEADER -->
<section class="page-hero">

    <div class="container" data-reveal>

        <span class="section-kicker">
            INFORMASI PERSYARATAN
        </span>

        <h1>
            Detail <span>Layanan</span>
        </h1>

        <p>
            Informasi dokumen untuk {{ $service['judul'] }}.
        </p>

        <div class="breadcrumb">

            <a href="{{ route('home') }}">
                Beranda
            </a>

            <i class="bi bi-chevron-right"></i>

            <a href="{{ route('layanan') }}">
                Layanan
            </a>

            <i class="bi bi-chevron-right"></i>

            <span>
                {{ $service['judul'] }}
            </span>

        </div>

    </div>

</section>


<!-- DETAIL LAYANAN -->
<section class="section detail-section">

    <div class="container detail-layout">


        <!-- KONTEN UTAMA -->
        <div class="detail-main" data-reveal>

            <!-- ICON -->
            <div class="detail-icon">
                <i class="bi {{ $service['icon'] }}"></i>
            </div>

            <!-- KATEGORI -->
            <span class="section-kicker">
                {{ $service['kategori'] }}
            </span>

            <!-- JUDUL LAYANAN -->
            <h2>
                {{ $service['judul'] }}
            </h2>

            <!-- DESKRIPSI -->
            <p class="detail-description">
                {{ $service['deskripsi'] }}
            </p>


            <!-- PERSYARATAN -->
            <div class="requirements-box">

                <div class="requirements-heading">

                    <div>

                        <h3>
                            Persyaratan Dokumen
                        </h3>

                        <p>
                            Berikut daftar dokumen yang diperlukan
                            untuk mengikuti proses pelayanan.
                        </p>

                    </div>

                    <div class="requirements-count">

                        {{ count($service['persyaratan']) }} Dokumen

                    </div>

                </div>


                <!-- DAFTAR PERSYARATAN -->
                <div class="requirement-list">

                    @foreach($service['persyaratan'] as $index => $requirement)

                        <div class="requirement-item">

                            <span class="requirement-number">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>

                            <span class="requirement-text">
                                {{ $requirement }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>


            <!-- TOMBOL KEMBALI -->
            <div class="requirement-actions">

                <a href="{{ route('layanan') }}"
                   class="btn btn-outline">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

            </div>

        </div>


        <!-- SIDEBAR INFORMASI -->
        <aside class="detail-sidebar" data-reveal>


            <!-- INFORMASI PENTING -->
            <div class="sidebar-card">

                <div class="sidebar-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <h3>
                    Informasi Penting
                </h3>

                <p>
                    Pastikan seluruh dokumen telah disiapkan
                    sesuai daftar persyaratan yang ditampilkan.
                </p>

            </div>


            <!-- LOKASI PELAYANAN -->
            <div class="sidebar-card sidebar-green">

                <div class="sidebar-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>

                <h3>
                    Lokasi Pelayanan
                </h3>

                <p>
                    {{ config('kelurahan.alamat') }}
                </p>

            </div>


            <!-- JAM PELAYANAN -->
            <div class="sidebar-card">

                <div class="sidebar-icon">
                    <i class="bi bi-clock"></i>
                </div>

                <h3>
                    Jam Pelayanan
                </h3>

                <p>
                    {{ config('kelurahan.jam_pelayanan') }}
                </p>

            </div>

        </aside>


    </div>  

</section>

@endsection