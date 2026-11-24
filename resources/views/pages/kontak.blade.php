@extends('layouts.app')

@section('title', 'Kontak | Kelurahan Karang Timur')

@section('content')

@php
    $whatsappNumber = preg_replace('/\\D+/', '', config('kelurahan.telepon'));
    $whatsappNumber = preg_replace('/^0/', '62', $whatsappNumber);
    $whatsappMessage = 'Halo, saya ingin bertanya mengenai informasi dan pelayanan Kelurahan Karang Timur. Mohon informasinya. Terima kasih.';
    $whatsappUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($whatsappMessage);
@endphp


<section class="page-hero">

    <div class="container" data-reveal>

        <span class="section-kicker">HUBUNGI KAMI</span>

        <h1>
            Kontak <span>Kelurahan</span>
        </h1>

        <p>
            Informasi alamat dan kontak kantor
            Kelurahan Karang Timur.
        </p>

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Kontak</span>
        </div>

    </div>

</section>


<section class="section">

    <div class="container contact-grid">

        <div class="contact-information" data-reveal>

            <span class="section-kicker">INFORMASI KANTOR</span>

            <h2>
                Kami Siap Memberikan
                <span>Informasi</span>
            </h2>

            <p class="contact-description">
                Silakan gunakan informasi berikut
                untuk mengetahui lokasi dan kontak kantor kelurahan.
            </p>


            <div class="contact-item">

                <div class="contact-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>

                <div>
                    <span>Alamat Kantor</span>
                    <strong>{{ config('kelurahan.alamat') }}</strong>
                </div>

            </div>


            <div class="contact-item">

                <div class="contact-icon">
                    <i class="bi bi-telephone"></i>
                </div>

                <div>
                    <span>Nomor Telepon</span>
                    <strong><a href="tel:{{ preg_replace('/\\D+/', '', config('kelurahan.telepon')) }}">{{ config('kelurahan.telepon') }}</a></strong>
                </div>

            </div>

            <div class="contact-item">

                <div class="contact-icon">
                    <i class="bi bi-whatsapp"></i>
                </div>

                <div>
                    <span>WhatsApp</span>
                    <strong><a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Kirim pesan ke Kelurahan</a></strong>
                </div>

            </div>




            <div class="contact-item">

                <div class="contact-icon">
                    <i class="bi bi-envelope"></i>
                </div>

                <div>
                    <span>Email</span>
                    <strong><a href="mailto:{{ config('kelurahan.email') }}">{{ config('kelurahan.email') }}</a></strong>
                </div>

            </div>


            <div class="contact-item">

                <div class="contact-icon">
                    <i class="bi bi-clock"></i>
                </div>

                <div>
                    <span>Jam Pelayanan</span>
                    <strong>{{ config('kelurahan.jam_pelayanan') }}</strong>
                </div>

            </div>

        </div>


        <div class="contact-visual" data-reveal>

            <div class="contact-visual-inner">

                <div class="contact-decoration decoration-one"></div>
                <div class="contact-decoration decoration-two"></div>

                <div class="contact-building-icon">
                    <i class="bi bi-buildings"></i>
                </div>

                <span>OFFICIAL INFORMATION</span>

                <h3>
                    Kelurahan
                    <br>
                    Karang Timur
                </h3>

                <p>
                    Portal Informasi dan Pelayanan Masyarakat.
                </p>

                <a href="{{ $whatsappUrl }}" class="btn btn-whatsapp" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                    Kirim Pesan WhatsApp
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>

                <div class="contact-visual-bottom">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Informasi Lokasi Kantor</span>
                </div>

            </div>

        </div>

    </div>

</section>

@endsection