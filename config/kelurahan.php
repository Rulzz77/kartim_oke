<?php

return [

    'nama' => 'Kelurahan Karang Timur',

    'slogan' => 'Melayani dengan Sepenuh Hati',

    'deskripsi' => 'Portal informasi resmi Kelurahan Karang Timur sebagai media informasi profil, pelayanan administrasi, dan kegiatan masyarakat.',

    'alamat' => 'RT.002/RW.014, Karang Timur, Kec. Karang Tengah, Kota Tangerang, Banten 15157',

    'kecamatan' => 'Karang Tengah',
    'kota' => 'Kota Tangerang',
    'provinsi' => 'Banten',
    'kode_pos' => '15157',

    // Batas administrasi resmi berdasarkan Perwal Kota Tangerang Nomor 110 Tahun 2022.
    'batas_wilayah' => [
        'utara' => ['Kelurahan Karang Mulya'],
        'timur' => ['Provinsi DKI Jakarta', 'Kelurahan Larangan Utara'],
        'selatan' => ['Kelurahan Sudimara Timur', 'Kelurahan Sudimara Jaya'],
        'barat' => ['Kelurahan Karang Tengah'],
    ],
    'sumber_batas_wilayah' => 'Peraturan Wali Kota Tangerang Nomor 110 Tahun 2022 tentang Peta Batas Kelurahan',
    'sumber_batas_wilayah_url' => 'https://jdih.tangerangkota.go.id/assets/files/produk/Perwal_No__110_Tahun_2022_%281%29.pdf',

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
        // Data kependudukan tahun 2026 sesuai infografis terbaru yang diberikan.
        'jumlah_penduduk' => 19672,
        'laki_laki' => 9849,
        'perempuan' => 9823,
        'jumlah_keluarga' => 6463,
        'luas_wilayah' => '152.620',
        'jumlah_rw' => 14,
        'jumlah_rt' => 44,
        'tahun_data' => 2026,
        'jarak_kecamatan' => '2,1 Km',
        'jarak_pusat_kota' => '21 Km',
        'jarak_kota_kabupaten' => '21 Km',
        'jarak_ibukota_provinsi' => '70 Km',
        'sumber' => 'Infografis data kependudukan Kelurahan Karang Timur Tahun 2026',
        'catatan' => 'Jumlah RT dan RW pada materi tahun 2026 adalah 44 RT dan 14 RW.',
    ],

    /*
    |--------------------------------------------------------------------------
    | DATA PEJABAT KELURAHAN
    |--------------------------------------------------------------------------
    */

    'pejabat' => [
        [
            'jabatan' => 'Lurah',
            'nama' => 'BOBY HERTANTO, S.E.',
            'nip' => '197704122008011008',
            'foto' => 'images/pejabat/lurah-boby.webp',
        ],
        [
            'jabatan' => 'PLT Sekretaris',
            'nama' => 'H. MUCHLIS LAHUDIN, S.IP., M.IP.',
            'nip' => '197803152003121002',
        ],
        [
            'jabatan' => 'Kasi Tata',
            'nama' => 'RIRIN WAHYU, S.ST.',
            'nip' => '198307022009012002',
        ],
        [
            'jabatan' => 'Kasi Kesejahteraan Masyarakat',
            'nama' => 'H. MUCHLIS LAHUDIN, S.IP., M.IP.',
            'nip' => '197803152003121002',
        ],
        [
            'jabatan' => 'PLT Kasi Ekonomi dan Pembangunan',
            'nama' => 'RIRIN WAHYU, S.ST.',
            'nip' => '198307022009012002',
        ],
    ],

    // Susunan bagan organisasi mengikuti struktur yang diberikan pihak kelurahan.
    'struktur_organisasi' => [
        'lurah' => [
            'jabatan' => 'Lurah',
            'nama' => 'BOBY HERTANTO, S.E.',
            'nip' => '197704122008011008',
            'foto' => 'images/pejabat/lurah-boby.webp',
        ],
        'sekretariat' => [
            'jabatan' => 'PLT Sekretaris',
            'nama' => 'H. MUCHLIS LAHUDIN, S.IP., M.IP.',
            'nip' => '197803152003121002',
            'foto' => 'images/pejabat/muchlis-lahudin.webp',
            'staf' => [
                ['nama' => 'Tuti', 'nip' => '197304062007012016'],
                ['nama' => 'Maswiyah', 'nip' => '197112252025212003'],
                ['nama' => 'Bhayu Setiaji, S.E.', 'nip' => '199311242025211059'],
                ['nama' => 'Rizky Mubarak'],
                ['nama' => 'Echa Firmansyah'],
            ],
        ],
        'bidang' => [
            [
                'jabatan' => 'Kasi Tata',
                'nama' => 'RIRIN WAHYU, S.ST.',
                'nip' => '198307022009012002',
                'foto' => 'images/pejabat/ririn-wahyu.webp',
                'staf' => [
                    ['nama' => 'Marsan', 'nip' => '197504052009011005'],
                ],
            ],
            [
                'jabatan' => 'Kasi Kesejahteraan Masyarakat',
                'nama' => 'H. MUCHLIS LAHUDIN, S.IP., M.IP.',
                'nip' => '197803152003121002',
                'foto' => 'images/pejabat/muchlis-lahudin.webp',
            ],
            [
                'jabatan' => 'PLT Kasi Ekonomi dan Pembangunan',
                'nama' => 'RIRIN WAHYU, S.ST.',
                'nip' => '198307022009012002',
                'foto' => 'images/pejabat/ririn-wahyu.webp',
            ],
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
