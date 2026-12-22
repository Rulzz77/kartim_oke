# KARTIM OKE

Portal informasi publik Kelurahan Karang Timur, Kecamatan Karang Tengah, Kota Tangerang.

## Teknologi

- Laravel 13
- PHP 8.3 atau lebih baru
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

   PowerShell: `Copy-Item .env.example .env`

   macOS/Linux: `cp .env.example .env`

3. Buat application key:

   `php artisan key:generate`

4. Jalankan server lokal:

   `php artisan serve`

Tidak diperlukan database untuk menampilkan halaman informasi publik saat ini. Konfigurasi layanan dan data kelurahan disimpan dalam `config/kelurahan.php`. Endpoint API `/api/user` tetap dilindungi oleh autentikasi Sanctum.

## Pengujian dan kualitas

Jalankan pemeriksaan berikut sebelum membuat Pull Request:

```bash
composer validate --strict
composer check-platform-reqs
vendor/bin/pint --test
php artisan test
composer audit
```

GitHub Actions menjalankan pemeriksaan Composer, platform, Pint, PHPUnit, dan Composer Audit pada push serta Pull Request ke `main`.

## Aset tampilan

Aset yang dipakai secara langsung oleh halaman:

- `public/css/style.css`
- `public/js/app.js`
- `public/favicon.svg`
- `public/images/infografis-dashboard.svg`
- `public/images/infografis-dashboard-mobile.svg`

Vite masih tersedia sebagai konfigurasi bawaan proyek, tetapi halaman publik saat ini memuat aset CSS dan JavaScript langsung dari folder `public/`.

## Keamanan dan konfigurasi lintas origin

- `APP_URL` harus berisi origin publik yang benar, termasuk skema HTTPS saat produksi.
- `TrustHosts` hanya mempercayai hostname yang berasal dari `APP_URL`; localhost dan loopback juga diizinkan pada lingkungan local/testing.
- `CORS_ALLOWED_ORIGINS` menerima daftar origin yang dipisahkan koma. Secara default nilainya mengikuti `APP_URL`.
- CORS saat ini tidak mengizinkan credential lintas origin. Jika kelak frontend SPA dipisah dari domain portal, tinjau ulang Sanctum stateful domains, CORS credentials, dan CSRF sebelum mengaktifkannya.
- TrustProxies menggunakan wildcard karena EthioDeploy mendokumentasikan pola tersebut untuk reverse proxy dengan alamat IP yang tidak tetap. Jika pindah ke penyedia hosting lain, ikuti daftar trusted proxy dari penyedia baru dan jangan menyalin konfigurasi ini tanpa pemeriksaan.

## Memperbarui data

Perbarui informasi kelurahan, daftar layanan, atau statistik melalui `config/kelurahan.php`. Pastikan data yang dipublikasikan telah diverifikasi oleh pihak Kelurahan Karang Timur.

## Deployment

Gunakan konfigurasi produksi berikut di panel hosting:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://domain-publik-anda`
- `APP_KEY` yang dibuat secara aman
- `SESSION_SECURE_COOKIE=true` saat situs dilayani melalui HTTPS
- `CORS_ALLOWED_ORIGINS` berisi origin frontend yang memang diizinkan

Document root web server harus mengarah ke folder `public/`, bukan root repository. Jangan pernah memasukkan file `.env` produksi atau rahasia ke Git.

Session sekarang menggunakan serialisasi JSON. Saat konfigurasi ini diterapkan pada deployment, session lama tidak kompatibel dan pengguna yang memiliki session aktif mungkin harus login kembali.

File `public/robots.txt` dan `public/sitemap.xml` saat ini menunjuk ke hostname EthioDeploy `kartim-oke.ethiodeploy.app`. Perbarui keduanya jika domain publik berubah.
