@extends('layouts.app')

@section('title', 'Infografis | Kelurahan Karang Timur')

@section('content')

<section class="page-hero">
    <div class="container" data-reveal>

        <span class="section-kicker">DATA DAN INFORMASI</span>

        <h1>
            Infografis <span>Kelurahan</span>
        </h1>

        <p>
            Informasi statistik, kondisi wilayah,
            dan dokumentasi Kelurahan Karang Timur.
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

            <span class="section-kicker">INFORMASI PUBLIK</span>

            <h2>
                Data <span>Kelurahan</span>
            </h2>

            <p>
                Berikut kategori informasi yang dapat ditampilkan
                menggunakan data resmi kelurahan.
            </p>

        </div>


        <div class="info-grid">

            <div class="info-card info-card-large" data-reveal>

                <div class="info-card-icon">
                    <i class="bi bi-people"></i>
                </div>

                <span>DATA KEPENDUDUKAN</span>

                <h3>Jumlah Penduduk</h3>

                <p>
                    Statistik jumlah penduduk berdasarkan
                    data kependudukan resmi.
                </p>

                <div class="info-placeholder">
                    Data belum diisi
                </div>

            </div>


            <div class="info-card" data-reveal>

                <div class="info-card-icon">
                    <i class="bi bi-gender-ambiguous"></i>
                </div>

                <span>DEMOGRAFI</span>

                <h3>Laki-laki dan Perempuan</h3>

                <p>
                    Informasi komposisi penduduk berdasarkan jenis kelamin.
                </p>

                <div class="info-placeholder">
                    Data belum diisi
                </div>

            </div>


            <div class="info-card" data-reveal>

                <div class="info-card-icon">
                    <i class="bi bi-house"></i>
                </div>

                <span>WILAYAH</span>

                <h3>Data RT dan RW</h3>

                <p>
                    Informasi pembagian wilayah administrasi.
                </p>

                <div class="info-placeholder">
                    Data belum diisi
                </div>

            </div>


            <div class="info-card" data-reveal>

                <div class="info-card-icon">
                    <i class="bi bi-mortarboard"></i>
                </div>

                <span>PENDIDIKAN</span>

                <h3>Tingkat Pendidikan</h3>

                <p>
                    Informasi pendidikan masyarakat.
                </p>

                <div class="info-placeholder">
                    Data belum diisi
                </div>

            </div>


            <div class="info-card" data-reveal>

                <div class="info-card-icon">
                    <i class="bi bi-briefcase"></i>
                </div>

                <span>PEKERJAAN</span>

                <h3>Data Pekerjaan</h3>

                <p>
                    Informasi pekerjaan masyarakat.
                </p>

                <div class="info-placeholder">
                    Data belum diisi
                </div>

            </div>

        </div>


        <div class="documentation-section" data-reveal>

            <div class="section-heading">

                <div>
                    <span class="section-kicker">GALERI KEGIATAN</span>

                    <h2>
                        Dokumentasi <span>Kelurahan</span>
                    </h2>

                    <p>
                        Dokumentasi kegiatan dan aktivitas
                        Kelurahan Karang Timur.
                    </p>
                </div>

            </div>


            <div class="documentation-placeholder">

                <div class="documentation-placeholder-icon">
                    <i class="bi bi-images"></i>
                </div>

                <h3>Galeri Kegiatan Kelurahan</h3>

                <p>
                    Foto kegiatan kelurahan dapat ditambahkan
                    pada folder public/images setelah tersedia.
                </p>

            </div>

        </div>

    </div>

</section>

@endsection