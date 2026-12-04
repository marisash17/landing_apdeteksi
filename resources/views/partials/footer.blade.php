<footer class="bg-navy-deep text-blue-100/80">
    <div class="mx-auto max-w-[90rem] px-4 py-12 sm:px-6 lg:px-12">
        <div class="flex flex-col items-start justify-between gap-8 md:flex-row">
            <div class="max-w-sm">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-white">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-accent text-navy">
                        <span class="material-symbols-outlined icon-fill">verified_user</span>
                    </span>
                    <span class="font-display text-xl font-extrabold">{{ $app['name'] }}</span>
                </a>
                <p class="mt-4 text-sm leading-relaxed">
                    Sistem deteksi kelengkapan APD otomatis berbasis Computer Vision untuk keselamatan dan kesehatan kerja (K3) di lingkungan praktik.
                </p>
            </div>

            <nav aria-label="Tautan footer" class="grid grid-cols-2 gap-x-12 gap-y-2 text-sm">
                <a href="#apd" class="transition hover:text-accent">APD Terdeteksi</a>
                <a href="#cara-kerja" class="transition hover:text-accent">Cara Kerja</a>
                <a href="#pratinjau" class="transition hover:text-accent">Pratinjau APK</a>
                <a href="#unduh" class="transition hover:text-accent">Unduh APK</a>
            </nav>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-white/10 pt-6 text-xs sm:flex-row sm:justify-between">
            <span>Program Studi Rekayasa Perangkat Lunak, {{ $app['campus'] }}</span>
            <span>Disusun oleh {{ implode(' & ', $app['authors']) }}</span>
        </div>
    </div>
</footer>
