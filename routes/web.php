<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');


Route::get('/profil', function () {
    return view('pages.profil');
})->name('profil');


Route::get('/struktur-organisasi', function () {
    return view('pages.organisasi');
})->name('organisasi');


Route::get('/layanan', function () {
    return view('pages.layanan.index');
})->name('layanan');


Route::get('/layanan/{slug}', function ($slug) {

    $service = config("kelurahan.services.{$slug}");

    abort_if(!$service, 404);

    return view('pages.layanan.detail', compact('service'));

})->name('layanan.detail');


Route::get('/infografis', function () {
    return view('pages.infografis');
})->name('infografis');


Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');