# CekAPD — Landing Page (Laravel 12 + Tailwind 4 + Vite)

## Cara pasang
1. Buat project baru:
   composer create-project laravel/laravel cekapd
   cd cekapd
2. Salin isi folder ini ke project (timpa file yang sama):
   routes/web.php, app/Http/Controllers/LandingController.php, config/cekapd.php,
   resources/css/app.css, resources/js/app.js, resources/views/**
3. Taruh file APK di: storage/app/private/apk/CekAPD-v2.4.0.apk
   Taruh gambar hero di: public/images/hero-apd.jpg
4. (Opsional) .env:
   CEKAPD_VERSION=2.4.0
   CEKAPD_SIZE="28.4 MB"
   CEKAPD_APK=apk/CekAPD-v2.4.0.apk
5. Jalankan:
   npm install
   npm run dev        # terminal 1
   php artisan serve  # terminal 2
6. Produksi: npm run build

Teks, daftar APD, langkah kerja & instalasi bisa diubah di config/cekapd.php.
