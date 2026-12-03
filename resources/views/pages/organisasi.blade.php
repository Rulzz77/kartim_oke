@extends('layouts.app')

@section('title', 'Struktur Organisasi | Kelurahan Karang Timur')

@section('content')
@php
    $struktur = (array) config('kelurahan.struktur_organisasi', []);
    $lurah = (array) ($struktur['lurah'] ?? []);
    $sekretariat = (array) ($struktur['sekretariat'] ?? []);
    $bidang = (array) ($struktur['bidang'] ?? []);
@endphp

<section class="kt-page-intro kt-page-intro-sand">
    <div class="kt-container">
        <div class="kt-breadcrumb"><a href="{{ route('home') }}">Beranda</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>Struktur Organisasi</span></div>
        <div class="kt-page-heading-row">
            <div><span class="kt-overline">PEMERINTAHAN / 03</span><h1>Orang-orang di<br><em>balik pelayanan.</em></h1></div>
            <p>Kenali susunan pimpinan, sekretariat, bidang, dan staf yang tercantum dalam struktur organisasi Kelurahan Karang Timur.</p>
        </div>
    </div>
</section>

<section class="kt-organization-section">
    <div class="kt-container">
        <div class="kt-org-intro" data-reveal><span class="kt-overline">SUSUNAN ORGANISASI</span><h2>Struktur Kelurahan<br><em>Karang Timur.</em></h2><p>Susunan jabatan dan nama pejabat sesuai data struktur yang tersedia.</p></div>

        <div class="kt-org-tree">
            <article class="kt-org-leader" data-reveal>
                <span class="kt-org-level">PIMPINAN KELURAHAN</span>
                <div class="kt-org-person">
                    <div class="kt-org-photo">
                        @if(!empty($lurah['foto']) && is_file(public_path($lurah['foto'])) && filesize(public_path($lurah['foto'])) > 0)
                            <img src="{{ asset($lurah['foto']) . '?v=20261123-lurah-transparent' }}" alt="Foto {{ $lurah['nama'] ?? 'Lurah Karang Timur' }}" loading="lazy" decoding="async">
                        @else
                            <i class="bi bi-person-badge" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div><span>{{ $lurah['jabatan'] ?? 'Lurah' }}</span><h3>{{ $lurah['nama'] ?? 'Nama belum diisi' }}</h3>@if(!empty($lurah['nip']))<small>NIP {{ $lurah['nip'] }}</small>@endif</div>
                </div>
            </article>

            <div class="kt-org-connector" aria-hidden="true"><span></span><i class="bi bi-arrow-down"></i><span></span></div>

            <article class="kt-org-secretariat" data-reveal>
                <div class="kt-org-card-heading"><span class="kt-org-level">SEKRETARIAT</span><span class="kt-org-count">{{ count((array) ($sekretariat['staf'] ?? [])) }} staf</span></div>
                <div class="kt-org-person">
                    <div class="kt-org-photo">
                        @if(!empty($sekretariat['foto']) && is_file(public_path($sekretariat['foto'])) && filesize(public_path($sekretariat['foto'])) > 0)
                            <img src="{{ asset($sekretariat['foto']) . '?v=20261123-staff-photos' }}" alt="Foto {{ $sekretariat['nama'] ?? 'PLT Sekretaris' }}" loading="lazy" decoding="async">
                        @else
                            <i class="bi bi-person-badge" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div><span>{{ $sekretariat['jabatan'] ?? 'PLT Sekretaris' }}</span><h3>{{ $sekretariat['nama'] ?? 'Nama belum diisi' }}</h3>@if(!empty($sekretariat['nip']))<small>NIP {{ $sekretariat['nip'] }}</small>@endif</div>
                </div>
                <div class="kt-org-staff-list">
                    <h4>Staf sekretariat</h4>
                    @foreach((array) ($sekretariat['staf'] ?? []) as $staf)
                        <div><span>{{ $staf['nama'] ?? 'Staf' }}</span>@if(!empty($staf['nip']))<small>NIP {{ $staf['nip'] }}</small>@endif</div>
                    @endforeach
                </div>
            </article>

            <div class="kt-org-connector kt-org-connector-short" aria-hidden="true"><span></span><i class="bi bi-arrow-down"></i><span></span></div>

            <div class="kt-org-departments">
                @foreach($bidang as $index => $unit)
                    <article class="kt-org-department" data-reveal>
                        <div class="kt-org-card-heading"><span class="kt-org-level">BIDANG / {{ sprintf('%02d', $index + 1) }}</span><i class="bi bi-diagram-3" aria-hidden="true"></i></div>
                        <div class="kt-org-person kt-org-person-compact">
                            <div class="kt-org-photo">
                                @if(!empty($unit['foto']) && is_file(public_path($unit['foto'])) && filesize(public_path($unit['foto'])) > 0)
                                    <img src="{{ asset($unit['foto']) . '?v=20261123-staff-photos' }}" alt="Foto {{ $unit['nama'] ?? 'Pejabat Kelurahan' }}" loading="lazy" decoding="async">
                                @else
                                    <i class="bi bi-person-badge" aria-hidden="true"></i>
                                @endif
                            </div>
                            <div><span>{{ $unit['jabatan'] ?? 'Jabatan' }}</span><h3>{{ $unit['nama'] ?? 'Nama belum diisi' }}</h3>@if(!empty($unit['nip']))<small>NIP {{ $unit['nip'] }}</small>@endif</div>
                        </div>
                        @if(!empty($unit['staf']) && is_array($unit['staf']))
                            <div class="kt-org-staff-list"><h4>Staf</h4>@foreach($unit['staf'] as $staf)<div><span>{{ $staf['nama'] ?? 'Staf' }}</span>@if(!empty($staf['nip']))<small>NIP {{ $staf['nip'] }}</small>@endif</div>@endforeach</div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>

        <div class="kt-org-footnote" data-reveal><i class="bi bi-info-circle" aria-hidden="true"></i><span>Bagan ini disusun berdasarkan data susunan jabatan, nama, dan staf yang tersedia untuk Kelurahan Karang Timur.</span></div>
    </div>
</section>
@endsection