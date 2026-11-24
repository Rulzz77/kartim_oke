@extends('layouts.app')

@section('title', 'Struktur Organisasi | Kelurahan Karang Timur')

@section('content')

<section class="page-hero">
    <div class="container" data-reveal>
        <span class="section-kicker">PEMERINTAHAN KELURAHAN</span>
        <h1>Struktur <span>Organisasi</span></h1>
        <p>Susunan organisasi dan pejabat Kelurahan Karang Timur.</p>
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Struktur Organisasi</span>
        </div>
    </div>
</section>

@php
    $struktur = (array) config('kelurahan.struktur_organisasi', []);
    $lurah = (array) ($struktur['lurah'] ?? []);
    $sekretariat = (array) ($struktur['sekretariat'] ?? []);
    $bidang = (array) ($struktur['bidang'] ?? []);
@endphp

<section class="section organization-section organization-page">
    <div class="container">
        <div class="section-heading center-heading organization-heading" data-reveal>
            <span class="section-kicker">STRUKTUR PEMERINTAHAN</span>
            <h2>Bagan Organisasi <span>Kelurahan Karang Timur</span></h2>
            <p>Susunan jabatan, pelaksana tugas, dan staf Kelurahan Karang Timur.</p>
        </div>

        <div class="org-chart" aria-label="Bagan struktur organisasi Kelurahan Karang Timur">
            <div class="org-layout org-flowchart">
                <article class="org-leader-card" data-reveal>
                    <div class="org-leader-photo">
                        @if(!empty($lurah['foto']) && is_file(public_path($lurah['foto'])) && filesize(public_path($lurah['foto'])) > 0)
                            <img
                                src="{{ asset($lurah['foto']) . '?v=20261123-lurah-transparent' }}"
                                alt="Foto {{ $lurah['nama'] ?? 'Lurah Karang Timur' }}"
                                loading="lazy"
                            >
                        @else
                            <div class="org-leader-photo-placeholder" aria-hidden="true">
                                <i class="bi bi-person-badge"></i>
                            </div>
                        @endif
                    </div>
                    <div class="org-leader-copy">
                        <span class="org-node-kicker">PIMPINAN KELURAHAN</span>
                        <span class="org-node-role">{{ $lurah['jabatan'] ?? 'Lurah' }}</span>
                        <h3>{{ $lurah['nama'] ?? 'Nama belum diisi' }}</h3>
                        @if(!empty($lurah['nip']))
                            <span class="org-nip">NIP {{ $lurah['nip'] }}</span>
                        @endif
                    </div>
                </article>

                <div class="org-leader-stem" aria-hidden="true"></div>

                <div class="org-chart-middle">
                    <svg class="org-middle-main-line" viewBox="0 0 1080 565" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                        <path d="M 540 0 V 565" />
                    </svg>
                    <svg class="org-middle-secretary-elbow" viewBox="0 0 360 30" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                        <path d="M 0 0 H 360 V 30" />
                    </svg>
                    <aside class="org-secretariat-branch" data-reveal>
                        <article class="org-secretariat-card">
                            <div class="org-card-header org-secretariat-header">
                                <span class="org-card-index"><i class="bi bi-diagram-2"></i></span>
                                <h3>{{ $sekretariat['jabatan'] ?? 'PLT Sekretaris' }}</h3>
                            </div>
                            <div class="org-card-body org-card-body-with-photo">
                                @if(!empty($sekretariat['foto']) && is_file(public_path($sekretariat['foto'])) && filesize(public_path($sekretariat['foto'])) > 0)
                                    <div class="org-person-photo">
                                        <img
                                            src="{{ asset($sekretariat['foto']) . '?v=20261123-staff-photos' }}"
                                            alt="Foto {{ $sekretariat['nama'] ?? 'PLT Sekretaris' }}"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </div>
                                @endif
                                <div class="org-person-copy">
                                    <span class="org-person-label">Pelaksana Tugas Sekretaris</span>
                                    <h4>{{ $sekretariat['nama'] ?? 'Nama belum diisi' }}</h4>
                                    @if(!empty($sekretariat['nip']))
                                        <span class="org-nip">NIP {{ $sekretariat['nip'] }}</span>
                                    @endif
                                </div>
                            </div>
                        </article>

                        <div class="org-secretariat-connector" aria-hidden="true"></div>

                        <section class="org-secretariat-staff" aria-label="Staf sekretariat">
                            <div class="org-staff-panel-heading">
                                <span class="org-staff-panel-icon"><i class="bi bi-people"></i></span>
                                <div>
                                    <h3>Staf Sekretariat</h3>
                                    <p>{{ count((array) ($sekretariat['staf'] ?? [])) }} orang</p>
                                </div>
                            </div>
                            <div class="org-secretariat-list">
                                @foreach((array) ($sekretariat['staf'] ?? []) as $index => $staf)
                                    <div class="org-secretariat-person" style="transition-delay: {{ $index * 75 }}ms;">
                                        <div class="org-staff-details">
                                            <strong>{{ $staf['nama'] ?? 'Staf' }}</strong>
                                            @if(!empty($staf['nip']))
                                                <span class="org-nip">NIP {{ $staf['nip'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    </aside>
                </div>

                <div class="org-department-connector" aria-hidden="true">
                    <svg class="org-department-stem-line" viewBox="0 0 1080 38" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                        <path d="M 540 0 V 38" />
                    </svg>
                </div>

                <div class="org-department-grid">
                    <svg class="org-department-branch-lines" viewBox="0 0 1080 46" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                        <path d="M 86 2 H 994 M 174.67 2 V 46 M 540 2 V 46 M 905.33 2 V 46" />
                    </svg>
                    @foreach($bidang as $index => $unit)
                        <article class="org-department-card" data-reveal style="transition-delay: {{ $index * 110 }}ms;">
                            <div class="org-card-header">
                                <h3>{{ $unit['jabatan'] ?? 'Jabatan' }}</h3>
                            </div>
                            <div class="org-card-body org-card-body-with-photo">
                                @if(!empty($unit['foto']) && is_file(public_path($unit['foto'])) && filesize(public_path($unit['foto'])) > 0)
                                    <div class="org-person-photo">
                                        <img
                                            src="{{ asset($unit['foto']) . '?v=20261123-staff-photos' }}"
                                            alt="Foto {{ $unit['nama'] ?? 'Pejabat Kelurahan' }}"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </div>
                                @endif
                                <div class="org-person-copy">
                                    <span class="org-person-label">Pejabat / Pelaksana Tugas</span>
                                    <h4>{{ $unit['nama'] ?? 'Nama belum diisi' }}</h4>
                                    @if(!empty($unit['nip']))
                                        <span class="org-nip">NIP {{ $unit['nip'] }}</span>
                                    @endif
                                </div>
                            </div>

                            @if(!empty($unit['staf']) && is_array($unit['staf']))
                                <div class="org-staff-subtree">
                                    <div class="org-staff-subtree-title">Staf</div>
                                    @foreach($unit['staf'] as $staf)
                                        <div class="org-staff-person">
                                            <span class="org-staff-name">{{ $staf['nama'] ?? 'Staf' }}</span>
                                            @if(!empty($staf['nip']))
                                                <span class="org-nip">NIP {{ $staf['nip'] }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="org-chart-caption">
                <i class="bi bi-info-circle"></i>
                <span>Bagan disusun berdasarkan susunan jabatan dan nama yang diberikan untuk Kelurahan Karang Timur.</span>
            </div>
        </div>
    </div>
</section>

@endsection
