<?php

return [

    'nama' => 'Kelurahan Karang Timur',

    'slogan' => 'Melayani dengan Sepenuh Hati',

    'deskripsi' => 'Portal informasi resmi Kelurahan Karang Timur sebagai media informasi profil, pelayanan administrasi, dan kegiatan masyarakat.',

    'alamat' => 'RT.002/RW.014, Karang Timur, Kec. Karang Tengah, Kota Tangerang, Banten 15157',

    'telepon' => '089525831945',

    'email' => 'Karangtimur.oke@gmail.com',

    'jam_pelayanan' => 'Senin - Jumat, 08.00 - 16.00 WIB',

    'sejarah' => 'Informasi sejarah Kelurahan Karang Timur sedang disiapkan dan akan diperbarui setelah memperoleh keterangan yang terverifikasi dari pihak kelurahan.',

    // Rumusan visi dan misi sementara; masih menunggu konfirmasi resmi dari pihak kelurahan.
    'visi' => 'Terwujudnya Kelurahan Karang Timur yang Maju, Mandiri, dan Sejahtera.',

    'misi' => [
        'Meningkatkan kualitas pelayanan publik kepada masyarakat.',
        'Mengembangkan potensi ekonomi lokal untuk meningkatkan kesejahteraan masyarakat.',
        'Membangun infrastruktur dasar yang memadai.',
        'Meningkatkan partisipasi masyarakat dalam pembangunan.',
        'Mewujudkan tata kelola pemerintahan yang baik (good governance).',
        'Melestarikan nilai-nilai budaya dan kearifan lokal.',
    ],

    // Statistik dengan tahun rujukan dan sumber yang dicantumkan secara terbuka.
    'statistik' => [
        'jumlah_penduduk' => 17966,
        'laki_laki' => 8995,
        'perempuan' => 8971,
        'tahun_penduduk' => 2022,
        'luas_km2' => 1.305,
        'jumlah_rw' => 14,
        'jumlah_rt' => 44,
        'tahun_wilayah' => 2025,
        'sumber_penduduk' => 'BPS Kota Tangerang, Kecamatan Karang Tengah Dalam Angka 2023 (data rujukan 2022)',
        'tautan_penduduk' => 'https://tangerangkota.bps.go.id/id/publication/2023/09/26/38d825864e79aed2746c2ac9/kecamatan-karang-tengah-dalam-angka-2023.html',
        'tautan_tabel_penduduk' => 'https://satudata.tangerangkota.go.id/public/user-content/93b685da677c78c7e51c5ab10d905472.pdf',
        'sumber_wilayah' => 'Tangerang Satu Data, Profil Daerah Kota Tangerang 2025 (data wilayah 2024)',
        'tautan_luas' => 'https://satudata.tangerangkota.go.id/public/user-content/eddc3b02c03bcd7cd1b8b522362282a8.pdf',
        'tautan_rw' => 'https://satudata.tangerangkota.go.id/dataset/WHhZYUl5b0xBdGdXdDhLRnllay96dz09/jumlah-rukun-warga-rw',
        'tautan_rt' => 'https://satudata.tangerangkota.go.id/dataset/UjJCWjdhK3JhUURUdncwdGQzTHFZdz09/jumlah-rukun-tetangga-rt',
    ],

    /*
    |--------------------------------------------------------------------------
    | DATA PEJABAT KELURAHAN
    |--------------------------------------------------------------------------
    */

    'pejabat' => [

        [
            'jabatan' => 'Lurah',
            'nama' => 'RAFA RAMADHAN ILHAM, S.KOM, S TEH',
            'foto' => 'images/pejabat/lurah.jpg',
        ],

        [
            'jabatan' => 'Sekretaris Kelurahan',
            'nama' => 'Nama Sekretaris',
            'foto' => 'images/pejabat/sekretaris.jpg',
        ],

        [
            'jabatan' => 'Kasi Pemerintahan',
            'nama' => 'Nama Pejabat',
            'foto' => 'images/pejabat/kasi-pemerintahan.jpg',
        ],

        [
            'jabatan' => 'Kasi Pelayanan',
            'nama' => 'Nama Pejabat',
            'foto' => 'images/pejabat/kasi-pelayanan.jpg',
        ],

        [
            'jabatan' => 'Kasi Pemberdayaan',
            'nama' => 'Nama Pejabat',
            'foto' => 'images/pejabat/kasi-pemberdayaan.jpg',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | DATA LAYANAN KELURAHAN
    |--------------------------------------------------------------------------
    */

    'services' => [

        'pengantar-pindah-pergi' => [
            'judul' => 'Pengantar Pindah Pergi',
            'kategori' => 'Administrasi Kependudukan',
            'icon' => 'bi-truck',
            'deskripsi' => 'Persyaratan administrasi pengantar pindah pergi penduduk.',
            'persyaratan' => [
                'Pengantar RT/RW',
                'KTP',
                'KK',
                'Akte lahir anak usia belum 17 tahun',
            ],
        ],

        'pengantar-datang' => [
            'judul' => 'Pengantar Datang',
            'kategori' => 'Administrasi Kependudukan',
            'icon' => 'bi-house-add',
            'deskripsi' => 'Persyaratan administrasi penduduk yang datang dari tempat asal.',
            'persyaratan' => [
                'Pengantar RT/RW',
                'KK lama',
                'KTP lama',
                'Surat datang dari tempat asal',
            ],
        ],

        'pengantar-nikah' => [
            'judul' => 'Pengantar Nikah',
            'kategori' => 'Administrasi Pernikahan',
            'icon' => 'bi-heart',
            'deskripsi' => 'Persyaratan administrasi untuk pengantar nikah.',
            'persyaratan' => [
                'Pengantar RT/RW',
                'Surat pernyataan belum menikah bermaterai Rp10.000',
                'KK dan KTP orang tua',
                'KTP dan KK calon mempelai laki-laki dan perempuan',
            ],
        ],

        'pengantar-keterangan-umum' => [
            'judul' => 'Pengantar Keterangan Umum',
            'kategori' => 'Surat Keterangan',
            'icon' => 'bi-file-earmark-text',
            'deskripsi' => 'Persyaratan pengantar pembuatan surat keterangan umum.',
            'persyaratan' => [
                'Pengantar RT/RW',
                'KK dan KTP',
                'Surat pernyataan bermaterai Rp10.000',
            ],
        ],

        'pembuatan-kk' => [
            'judul' => 'Pembuatan KK',
            'kategori' => 'Administrasi Kependudukan',
            'icon' => 'bi-people',
            'deskripsi' => 'Persyaratan untuk pembuatan Kartu Keluarga.',
            'persyaratan' => [
                'KK asli',
                'Foto kopi KTP suami dan istri',
                'Foto kopi buku nikah',
                'Foto kopi akte lahir anak usia belum 17 tahun',
            ],
        ],

        'pembuatan-ktp' => [
            'judul' => 'Pembuatan KTP Baru / Usia 17 Tahun',
            'kategori' => 'Administrasi Kependudukan',
            'icon' => 'bi-person-vcard',
            'deskripsi' => 'Persyaratan pembuatan KTP baru atau penduduk yang telah berusia 17 tahun.',
            'persyaratan' => [
                'Foto kopi KTP dan KK orang tua',
                'Foto kopi akte lahir',
                'Pengantar RT/RW',
            ],
        ],

        'pemekaran' => [
            'judul' => 'Pemekaran',
            'kategori' => 'Administrasi Wilayah',
            'icon' => 'bi-diagram-3',
            'deskripsi' => 'Persyaratan administrasi pemekaran.',
            'persyaratan' => [
                'Pengantar RT/RW',
                'KK dan KTP',
                'PBB',
                'Foto kopi sertipikat',
            ],
        ],

        'pengantar-kelahiran' => [
            'judul' => 'Pengantar Kelahiran',
            'kategori' => 'Administrasi Kelahiran',
            'icon' => 'bi-balloon-heart',
            'deskripsi' => 'Persyaratan administrasi pengantar kelahiran.',
            'persyaratan' => [
                'KK dan KTP asli',
                'Buku nikah asli',
                'KTP saksi asli',
                'Surat keterangan lahir dari rumah sakit (asli)',
            ],
        ],

        'pengantar-kematian' => [
            'judul' => 'Pengantar Kematian',
            'kategori' => 'Administrasi Kematian',
            'icon' => 'bi-file-earmark-medical',
            'deskripsi' => 'Persyaratan administrasi pengantar kematian.',
            'persyaratan' => [
                'KTP dan KK asli',
                'Surat keterangan kematian dari rumah sakit asli',
                'KTP pemohon/pelapor asli',
                'KTP saksi asli',
            ],
        ],

    ],

];
