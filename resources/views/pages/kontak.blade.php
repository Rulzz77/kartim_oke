@extends('layouts.app')

@section('title', 'Kontak | Kelurahan Karang Timur')

@section('content')
@php
    $phoneDigits = preg_replace('/\D+/', '', (string) config('kelurahan.telepon'));
    $whatsappNumber = preg_replace('/^0/', '62', $phoneDigits);
    $whatsappMessage = 'Halo, saya ingin bertanya mengenai informasi dan pelayanan Kelurahan Karang Timur. Mohon informasinya. Terima kasih.';
    $whatsappUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($whatsappMessage);
    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode(config('kelurahan.alamat') . ', ' . config('kelurahan.kota') . ', ' . config('kelurahan.provinsi'));
@endphp

<section class="kt-page-intro kt-page-intro-green">
    <div class="kt-container">
        <div class="kt-breadcrumb kt-breadcrumb-light"><a href="{{ route('home') }}">Beranda</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>Kontak</span></div>
        <div class="kt-page-heading-row">
            <div><span class="kt-overline kt-overline-light">KAMI SIAP MEMBANTU / 04</span><h1>Mulai percakapan<br><em>dengan kami.</em></h1></div>
            <p>Gunakan informasi kontak berikut untuk bertanya mengenai kantor dan informasi pelayanan Kelurahan Karang Timur.</p>
        </div>
    </div>
</section>

<section class="kt-contact-section">
    <div class="kt-container kt-contact-layout">
        <div class="kt-contact-main" data-reveal>
            <span class="kt-overline">INFORMASI KANTOR</span>
            <h2>Hubungi<br><em>Kelurahan Karang Timur.</em></h2>
            <p class="kt-contact-lead">Pilih cara yang paling nyaman untuk menghubungi atau menemukan lokasi kantor kelurahan.</p>

            <div class="kt-contact-list">
                <article class="kt-contact-row">
                    <span class="kt-contact-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                    <div><span>ALAMAT KANTOR</span><strong>{{ config('kelurahan.alamat') }}</strong><a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer">Buka petunjuk lokasi <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></div>
                </article>
                <article class="kt-contact-row">
                    <span class="kt-contact-icon"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                    <div><span>TELEPON</span><strong><a href="tel:{{ $phoneDigits }}">{{ config('kelurahan.telepon') }}</a></strong><small>Tekan nomor untuk melakukan panggilan.</small></div>
                </article>
                <article class="kt-contact-row">
                    <span class="kt-contact-icon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                    <div><span>EMAIL</span><strong><a href="mailto:{{ config('kelurahan.email') }}">{{ config('kelurahan.email') }}</a></strong><small>Kirim pesan melalui email.</small></div>
                </article>
                <article class="kt-contact-row">
                    <span class="kt-contact-icon"><i class="bi bi-clock" aria-hidden="true"></i></span>
                    <div><span>JAM PELAYANAN</span><strong>{{ config('kelurahan.jam_pelayanan') }}</strong><small>Perhatikan jam pelayanan sebelum berkunjung.</small></div>
                </article>
            </div>
        </div>

        <aside class="kt-contact-card" data-reveal>
            <div class="kt-contact-card-mark"><img src="{{ asset('images/logo-karang-timur-full.webp') }}" alt="Logo Kelurahan Karang Timur" loading="lazy"></div>
            <span class="kt-contact-card-label">PORTAL INFORMASI RESMI</span>
            <h3>Ada pertanyaan<br>yang ingin disampaikan?</h3>
            <p>Mulai dengan mengirim pesan kepada kantor Kelurahan Karang Timur melalui WhatsApp.</p>
            <a href="{{ $whatsappUrl }}" class="kt-button kt-button-whatsapp" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp" aria-hidden="true"></i> Kirim pesan WhatsApp <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
            <div class="kt-contact-card-foot"><i class="bi bi-shield-check" aria-hidden="true"></i><span>{{ config('kelurahan.slogan') }}</span></div>
        </aside>
    </div>
</section>
@endsection