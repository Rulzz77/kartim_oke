@extends('layouts.app')

@section('title', 'Struktur Organisasi | Kelurahan Karang Timur')

@section('content')

<section class="page-hero">
    <div class="container" data-reveal>

        <span class="section-kicker">PEMERINTAHAN KELURAHAN</span>

        <h1>
            Struktur <span>Organisasi</span>
        </h1>

        <p>
            Susunan organisasi dan pejabat Kelurahan Karang Timur.
        </p>

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Struktur Organisasi</span>
        </div>

    </div>
</section>


<section class="section organization-section">

    <div class="container">

        <div class="section-heading center-heading organization-heading" data-reveal>
            <span class="section-kicker">STRUKTUR PEMERINTAHAN</span>

            <h2>
                Bagan Organisasi
                <span>Kelurahan</span>
            </h2>

            <p>
                Berikut susunan jabatan Kelurahan Karang Timur.
            </p>
        </div>


        <div class="organization-chart">

            <div class="organization-level" data-reveal>

               
@foreach((array) config('kelurahan.pejabat', []) as $index => $pejabat)

    <div class="organization-card {{ $index === 0 ? 'leader-card' : '' }}">

        <div class="organization-photo">

            @if(!empty($pejabat['foto']) && is_file(public_path($pejabat['foto'])) && filesize(public_path($pejabat['foto'])) > 0)
                <img
                    src="{{ asset($pejabat['foto']) . '?v=20261118-centerframe' }}"
                    alt="{{ $pejabat['nama'] ?? 'Pejabat Kelurahan' }}"
                >
            @else
                <div class="organization-photo-placeholder">
                    <i class="bi bi-person-badge"></i>
                </div>
            @endif

        </div>

        <span class="organization-role">
            {{ $pejabat['jabatan'] ?? 'Jabatan belum diisi' }}
        </span>

        <h3>
            {{ $pejabat['nama'] ?? 'Nama belum diisi' }}
        </h3>

    </div>

@endforeach


            </div>

        </div>


        <div class="profile-note organization-note">
            <i class="bi bi-info-circle"></i>

            Susunan jabatan di atas merupakan template.
            Silakan sesuaikan urutan, nama, dan jabatan dengan
            struktur organisasi resmi Kelurahan Karang Timur.
        </div>

    </div>

</section>

@endsection