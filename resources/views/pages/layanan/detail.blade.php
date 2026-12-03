@extends('layouts.app')

@section('title', $service['judul'] . ' | Kelurahan Karang Timur')

@section('content')
@php
    $whatsappNumber = preg_replace('/\D+/', '', (string) config('kelurahan.telepon'));
    $whatsappNumber = preg_replace('/^0/', '62', $whatsappNumber);
    $message = 'Halo, saya ingin bertanya mengenai layanan ' . $service['judul'] . ' di Kelurahan Karang Timur. Mohon informasinya. Terima kasih.';
    $whatsappUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($message);
@endphp

<section class="kt-page-intro kt-page-intro-green kt-page-intro-compact">
    <div class="kt-container">
        <div class="kt-breadcrumb"><a href="{{ route('home') }}">Beranda</a><i class="bi bi-chevron-right" aria-hidden="true"></i><a href="{{ route('layanan') }}">Layanan</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>{{ $service['judul'] }}</span></div>
        <div class="kt-page-heading-row">
            <div><span class="kt-overline kt-overline-light">PANDUAN PERSYARATAN</span><h1>{{ $service['judul'] }}</h1></div>
            <p>{{ $service['deskripsi'] }}</p>
        </div>
    </div>
</section>

<section class="kt-service-detail-section">
    <div class="kt-container kt-service-detail-layout">
        <article class="kt-document-panel" data-reveal>
            <div class="kt-document-heading">
                <span class="kt-document-icon"><i class="bi {{ $service['icon'] }}" aria-hidden="true"></i></span>
                <div><span class="kt-directory-category">{{ $service['kategori'] }}</span><h2>Dokumen yang Perlu Dibawa</h2><p>Gunakan daftar ini untuk mempersiapkan dokumen sebelum datang ke kantor kelurahan.</p></div>
            </div>
            <div class="kt-document-total"><strong>{{ count($service['persyaratan']) }}</strong><span>dokumen / persyaratan</span></div>
            <ol class="kt-document-list">
                @foreach($service['persyaratan'] as $index => $requirement)
                    <li><span>{{ sprintf('%02d', $index + 1) }}</span><p>{{ $requirement }}</p></li>
                @endforeach
            </ol>
            <div class="kt-document-footnote"><i class="bi bi-info-circle" aria-hidden="true"></i><p>Daftar ini merupakan informasi persyaratan yang dipublikasikan pada portal. Untuk memastikan ketentuan terbaru atau menanyakan kondisi khusus, silakan hubungi kantor kelurahan.</p></div>
            <a href="{{ route('layanan') }}" class="kt-back-link"><i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke daftar layanan</a>
        </article>

        <aside class="kt-service-aside" data-reveal>
            <div class="kt-aside-card kt-aside-help">
                <span class="kt-aside-kicker">BUTUH BANTUAN?</span>
                <h3>Masih ada yang ingin ditanyakan?</h3>
                <p>Hubungi petugas untuk memperoleh informasi lebih lanjut mengenai layanan ini.</p>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="kt-button kt-button-whatsapp"><i class="bi bi-whatsapp" aria-hidden="true"></i> Tanya via WhatsApp</a>
            </div>
            <div class="kt-aside-card">
                <span class="kt-aside-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                <span class="kt-aside-kicker">LOKASI PELAYANAN</span>
                <p>{{ config('kelurahan.alamat') }}</p>
                <a href="{{ route('kontak') }}" class="kt-text-link">Lihat kontak kantor <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            </div>
            <div class="kt-aside-card">
                <span class="kt-aside-icon"><i class="bi bi-clock" aria-hidden="true"></i></span>
                <span class="kt-aside-kicker">JAM PELAYANAN</span>
                <p>{{ config('kelurahan.jam_pelayanan') }}</p>
            </div>
        </aside>
    </div>
</section>
@endsection