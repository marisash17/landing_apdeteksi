<?php

return [
    'name'        => 'CekAPD',
    'version'     => env('CEKAPD_VERSION', '2.4.0'),
    'size'        => env('CEKAPD_SIZE', '28.4 MB'),
    'min_android' => env('CEKAPD_MIN_ANDROID', '8.0'),

    // Lokasi APK di storage/app/private (disk "local")
    'apk_file'    => env('CEKAPD_APK', 'apk/CekAPD-v2.4.0.apk'),

    // Gambar contoh deteksi di mockup ponsel (path relatif terhadap folder public/)
    // Taruh file Anda di: public/images/hero-apd.jpg
    'hero_image'  => env('CEKAPD_HERO_IMAGE', 'images/Potret Pekerja Keselamatan Lengkap.png'),

    'campus'      => 'Politeknik Negeri Indramayu',
    'authors'     => ['fasaa - 2026'],

    'apd' => [
        ['icon' => 'checkroom',   'title' => 'Apron',              'desc' => 'Pelindung badan dari percikan kerja dan kotoran.'],
        ['icon' => 'front_hand',  'title' => 'Sarung Tangan',      'desc' => 'Melindungi tangan saat memegang alat dan bahan.'],
        ['icon' => 'visibility',  'title' => 'Kacamata Pelindung', 'desc' => 'Mencegah debu dan partikel mengenai mata.'],
        ['icon' => 'steps',       'title' => 'Sepatu Keselamatan', 'desc' => 'Melindungi kaki dari benturan dan benda tajam.'],
        ['icon' => 'engineering', 'title' => 'Helm Pelindung',     'desc' => 'Melindungi kepala di area praktik dan mesin.'],
    ],

    'workflow' => [
        ['title' => 'Kamera Pintu Masuk',          'desc' => 'Webcam tetap memantau setiap orang yang masuk ke area praktik secara otomatis.'],
        ['title' => 'Deteksi Computer Vision',     'desc' => 'OpenCV dan YOLO mengenali 5 item APD dan menentukan status Lengkap atau Tidak Lengkap.'],
        ['title' => 'Sinkron ke Aplikasi Android', 'desc' => 'Hasil tersimpan ke backend REST API dan langsung tampil di ponsel pengawas.'],
    ],

    'install' => [
        ['icon' => 'download',     'title' => 'Unduh Berkas CekAPD.apk',     'desc' => 'Tekan tombol unduh dan tunggu hingga berkas selesai tersimpan di ponsel.'],
        ['icon' => 'security',     'title' => 'Izinkan Sumber Tidak Dikenal', 'desc' => 'Aktifkan izin pemasangan aplikasi dari browser saat diminta oleh sistem Android.'],
        ['icon' => 'check_circle', 'title' => 'Buka & Pantau Kamera',         'desc' => 'Buka CekAPD, pastikan terhubung ke jaringan, lalu mulai pemantauan.'],
    ],
];
