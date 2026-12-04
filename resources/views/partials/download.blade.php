<section id="unduh" class="mx-auto max-w-[90rem] px-4 pb-20 sm:px-6 lg:px-12">
    <div class="reveal relative overflow-hidden rounded-[2rem] bg-navy p-8 text-white shadow-2xl shadow-navy/30 sm:p-12">
        <div class="pointer-events-none absolute -top-20 -right-20 size-72 rounded-full bg-accent/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-10 size-72 rounded-full bg-white/5 blur-3xl" aria-hidden="true"></div>

        <span class="material-symbols-outlined icon-fill pointer-events-none absolute -right-6 -bottom-10 text-[14rem] text-white/5" aria-hidden="true">android</span>

        <div class="relative grid items-center gap-10 lg:grid-cols-12">
            <div class="flex flex-col gap-4 lg:col-span-8">
                <span class="text-xs font-bold tracking-widest text-accent uppercase">Rilis Terbaru • CekAPD Android</span>
                <h2 class="font-display text-3xl font-extrabold tracking-tight sm:text-4xl">Unduh Aplikasi CekAPD Sekarang</h2>
                <p class="max-w-prose text-blue-100/90">
                    Versi rilis untuk pemantauan kelengkapan APD mahasiswa di lingkungan praktik menggunakan
                    Flutter, Riverpod, Clean Architecture, dan layanan Computer Vision.
                </p>
                <div class="mt-2 flex flex-wrap gap-2 font-mono text-xs">
                    <span class="rounded-full bg-white/10 px-3 py-1.5">Versi: v{{ $app['version'] }}</span>
                    <span class="rounded-full bg-white/10 px-3 py-1.5">Ukuran: {{ $app['size'] }}</span>
                    <span class="rounded-full bg-white/10 px-3 py-1.5">Min. Android {{ $app['min_android'] }}</span>
                </div>
            </div>

            <div class="flex flex-col gap-3 lg:col-span-4">
                @if (session('error'))
                    <div role="alert" class="rounded-xl border border-red-300/40 bg-red-500/20 px-4 py-3 text-sm text-red-50">
                        {{ session('error') }}
                    </div>
                @endif

                <a id="btn-download-apk" href="{{ route('download') }}"
                   data-filename="CekAPD-v{{ $app['version'] }}.apk" data-size="{{ $app['size'] }}"
                   class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-accent px-6 py-4 text-sm font-bold text-on-accent shadow-lg shadow-black/20 transition hover:-translate-y-0.5 hover:bg-[#fdc958]">
                    <span class="material-symbols-outlined" aria-hidden="true">download</span>
                    Unduh CekAPD-v{{ $app['version'] }}.apk
                </a>
                <p id="download-status" class="text-center text-xs text-blue-100/80" aria-live="polite">
                    Gratis • Tanpa iklan • Khusus area praktik
                </p>
            </div>
        </div>
    </div>
</section>
