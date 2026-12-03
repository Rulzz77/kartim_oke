@extends('layouts.app')

@section('title', 'Layanan | Kelurahan Karang Timur')

@section('content')
@php
    $services = (array) config('kelurahan.services', []);
    $categories = collect($services)->pluck('kategori')->filter()->unique()->values();
@endphp

<section class="kt-page-intro kt-page-intro-green">
    <div class="kt-container">
        <div class="kt-breadcrumb"><a href="{{ route('home') }}">Beranda</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>Layanan</span></div>
        <div class="kt-page-heading-row">
            <div><span class="kt-overline kt-overline-light">PUSAT INFORMASI PELAYANAN / 02</span><h1>Temukan layanan<br><em>yang Anda butuhkan.</em></h1></div>
            <p>Telusuri jenis layanan dan periksa dokumen yang perlu disiapkan sebelum mengunjungi kantor kelurahan.</p>
        </div>
    </div>
</section>

<section class="kt-service-directory">
    <div class="kt-container">
        <div class="kt-directory-toolbar" data-reveal>
            <div class="kt-directory-count"><strong>{{ count($services) }}</strong><span>jenis informasi layanan</span></div>
            <div class="kt-search-box">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" id="serviceSearch" placeholder="Cari KTP, KK, surat pindah..." aria-label="Cari layanan berdasarkan nama atau kategori" aria-describedby="serviceSearchStatus" autocomplete="off" spellcheck="false">
                <button id="clearServiceSearch" type="button" aria-label="Bersihkan pencarian" title="Bersihkan pencarian" hidden><i class="bi bi-x-lg" aria-hidden="true"></i></button>
            </div>
        </div>
        <p class="kt-search-status" id="serviceSearchStatus" role="status" aria-live="polite">{{ count($services) }} layanan tersedia. Pilih layanan untuk melihat persyaratannya.</p>

        <div class="kt-filter-row" role="group" aria-label="Filter kategori layanan" data-reveal>
            <button type="button" class="kt-filter-chip is-selected" data-category-filter="all" aria-pressed="true">Semua layanan</button>
            @foreach($categories as $category)
                <button type="button" class="kt-filter-chip" data-category-filter="{{ \Illuminate\Support\Str::slug($category) }}" aria-pressed="false">{{ $category }}</button>
            @endforeach
        </div>

        <div class="kt-service-directory-grid" id="serviceGrid">
            @foreach($services as $slug => $service)
                <a href="{{ route('layanan.detail', $slug) }}" class="kt-directory-card" data-service-card data-service-name="{{ \Illuminate\Support\Str::lower($service['judul'] . ' ' . $service['kategori'] . ' ' . $service['deskripsi']) }}" data-category="{{ \Illuminate\Support\Str::slug($service['kategori']) }}" data-reveal>
                    <span class="kt-directory-card-top"><i class="bi {{ $service['icon'] }}" aria-hidden="true"></i><small>{{ sprintf('%02d', $loop->iteration) }}</small></span>
                    <span class="kt-directory-category">{{ $service['kategori'] }}</span>
                    <strong>{{ $service['judul'] }}</strong>
                    <p>{{ $service['deskripsi'] }}</p>
                    <span class="kt-directory-card-bottom">Lihat persyaratan <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
                </a>
            @endforeach
        </div>

        <div class="kt-empty-state" id="emptySearch" role="status" aria-live="polite" hidden>
            <i class="bi bi-search" aria-hidden="true"></i>
            <h2>Layanan belum ditemukan</h2>
            <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
            <button type="button" class="kt-button kt-button-dark" id="resetServiceFilters">Tampilkan semua layanan</button>
        </div>
    </div>
</section>
@endsection