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

    // Statistik publik dengan sumber dan periode data yang dicantumkan secara terbuka.
    'statistik' => [
        // Data resmi BPS Kota Tangerang Tahun Anggaran 2024.
        'jumlah_penduduk' => 17966,
        'laki_laki' => 8995,
        'perempuan' => 8971,
        'jumlah_rw' => 14,
        'jumlah_rt' => 44,
        'tahun_data' => 2024,
        'sumber' => 'BPS Kota Tangerang, Analisis Data Statistik Sektoral Kota Tangerang Tahun Anggaran 2024, Tabel 7.11 dan Tabel 7.12',
        'tautan_sumber' => 'https://satudata.tangerangkota.go.id/public/user-content/93b685da677c78c7e51c5ab10d905472.pdf',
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
