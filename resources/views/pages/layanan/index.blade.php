@extends('layouts.app')

@section('title', 'Layanan | Kelurahan Karang Timur')

@section('content')

<section class="page-hero">

    <div class="container" data-reveal>

        <span class="section-kicker">PELAYANAN MASYARAKAT</span>

        <h1>
            Informasi <span>Layanan</span>
        </h1>

        <p>
            Temukan informasi dan persyaratan administrasi
            Kelurahan Karang Timur.
        </p>

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Layanan</span>
        </div>

    </div>

</section>


<section class="section services-page">

    <div class="container">

        <div class="service-intro" data-reveal>

            <div>
                <span class="section-kicker">DAFTAR PELAYANAN</span>

                <h2>
                    Pilih Layanan yang
                    <span>Anda Butuhkan</span>
                </h2>

                <p>
                    Klik salah satu layanan untuk melihat
                    daftar dokumen persyaratan yang diperlukan.
                </p>
            </div>

            <div class="service-total">
                <strong>{{ count((array) config('kelurahan.services', [])) }}</strong>
                <span>Jenis Layanan</span>
            </div>

        </div>


        <div class="service-search-wrap" data-reveal>
            <div class="service-search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="search"
                    id="serviceSearch"
                    placeholder="Contoh: KTP, Kartu Keluarga, surat pindah..."
                    aria-label="Cari layanan berdasarkan nama atau kategori"
                    aria-describedby="serviceSearchStatus"
                    autocomplete="off"
                    spellcheck="false"
                >
                <button class="service-search-clear" id="clearServiceSearch" type="button" aria-label="Bersihkan pencarian" title="Bersihkan pencarian" hidden>
                    <i class="bi bi-x-circle" aria-hidden="true"></i>
                </button>
            </div>
            <p class="service-search-status" id="serviceSearchStatus" role="status" aria-live="polite">
                {{ count((array) config('kelurahan.services', [])) }} layanan tersedia. Pilih salah satu untuk melihat persyaratannya.
            </p>
        </div>


        <div class="service-grid service-grid-full" id="serviceGrid">

            @foreach((array) config('kelurahan.services', []) as $slug => $service)

                <a href="{{ route('layanan.detail', $slug) }}"
                   class="service-card"
                   data-service-name="{{ strtolower($service['judul'] . ' ' . $service['kategori']) }}"
                   data-reveal>

                    <div class="service-card-top">

                        <div class="service-icon">
                            <i class="bi {{ $service['icon'] }}"></i>
                        </div>

                        <span class="service-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>

                    </div>

                    <span class="service-category">
                        {{ $service['kategori'] }}
                    </span>

                    <h3>{{ $service['judul'] }}</h3>

                    <p>
                        {{ $service['deskripsi'] }}
                    </p>

                    <div class="service-card-bottom">
                        Lihat Persyaratan
                        <i class="bi bi-arrow-right"></i>
                    </div>

                </a>

            @endforeach

        </div>

        <div id="emptySearch" class="empty-search" role="status" aria-live="polite" hidden>
            <i class="bi bi-search"></i>
            <h3>Layanan tidak ditemukan</h3>
            <p>Coba gunakan kata kunci lainnya.</p>
        </div>

    </div>

</section>

@endsection