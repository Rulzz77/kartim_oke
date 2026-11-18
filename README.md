# KARTIM OKE

Portal informasi publik Kelurahan Karang Timur, Kecamatan Karang Tengah, Kota Tangerang.

## Teknologi

- Laravel 10
- PHP 8.1 atau lebih baru
- Blade untuk halaman publik
- CSS dan JavaScript ringan pada folder `public/`
- Bootstrap Icons melalui CDN

## Halaman publik

- Beranda
- Profil Kelurahan
- Struktur Organisasi
- Informasi Layanan dan detail persyaratan
- Infografis
- Kontak

Portal ini merupakan situs informasi publik. Tidak ada halaman administrator yang disediakan pada versi ini.

## Menjalankan di lokal

1. Pasang dependensi PHP:

   `composer install`

2. Salin konfigurasi lingkungan:

   `cp .env.example .env`

3. Buat application key:

   `php artisan key:generate`

4. Jalankan server lokal:

   `php artisan serve`

Tidak diperlukan database untuk menampilkan halaman informasi yang ada saat ini. Konfigurasi layanan dan data kelurahan disimpan dalam `config/kelurahan.php`.

## Pengujian

Jalankan:

`php artisan test`

Pengujian fitur mencakup respons halaman publik, halaman detail layanan, validasi slug, checklist dokumen, dan konsistensi angka statistik.

## Aset tampilan

Aset yang dipakai secara langsung oleh halaman:

- `public/css/style.css`
- `public/js/app.js`
- `public/images/infografis-dashboard.svg`
- `public/images/infografis-dashboard-mobile.svg`

Vite masih tersedia sebagai konfigurasi bawaan proyek, tetapi halaman publik saat ini memuat aset CSS dan JavaScript langsung dari folder `public/`.

## Memperbarui data

Perbarui informasi kelurahan, daftar layanan, atau statistik melalui `config/kelurahan.php`. Pastikan data yang dipublikasikan telah diverifikasi oleh pihak Kelurahan Karang Timur.

## Deployment

Situs ditujukan untuk hosting yang mendukung Laravel 10. Atur variabel produksi di panel hosting, termasuk `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan `APP_KEY`. Jangan pernah memasukkan file `.env` produksi atau rahasia ke Git.
