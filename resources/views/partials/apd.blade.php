<section id="apd" class="mx-auto max-w-[90rem] px-4 py-16 sm:px-6 lg:px-12">
    <div class="reveal mb-10 max-w-3xl">
        <span class="text-xs font-bold tracking-widest text-accent-deep uppercase">Deteksi</span>
        <h2 class="mt-2 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">5 Kategori APD yang Dideteksi</h2>
        <span class="mt-4 block h-1 w-14 rounded-full bg-accent" aria-hidden="true"></span>
        <p class="mt-3 text-muted">
            Model Computer Vision mengenali kelima perlengkapan keselamatan wajib secara bersamaan sebelum mahasiswa memasuki lingkungan praktik
        </p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($app['apd'] as $i => $item)
            <article class="reveal group relative flex flex-col gap-3 rounded-2xl border border-line bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-navy/30 hover:shadow-lg"
                     style="transition-delay: {{ $i * 60 }}ms">
                <span class="flex size-12 items-center justify-center rounded-xl bg-navy text-accent transition group-hover:bg-accent group-hover:text-navy">
                    <span class="material-symbols-outlined text-[26px]">{{ $item['icon'] }}</span>
                </span>
                <h3 class="font-display text-lg font-bold">{{ $item['title'] }}</h3>
                <p class="text-sm leading-relaxed text-muted">{{ $item['desc'] }}</p>
            </article>
        @endforeach
    </div>
</section>
