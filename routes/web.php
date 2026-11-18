<?php

use App\Http\Controllers\PortalPageController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::view('/profil', 'pages.profil')->name('profil');

Route::view('/struktur-organisasi', 'pages.organisasi')->name('organisasi');

Route::view('/layanan', 'pages.layanan.index')->name('layanan');

Route::get('/layanan/{slug}', [PortalPageController::class, 'serviceDetail'])
    ->where('slug', '[a-z0-9-]+')
    ->name('layanan.detail');

Route::view('/infografis', 'pages.infografis')->name('infografis');

Route::view('/kontak', 'pages.kontak')->name('kontak');
