<section id="cara-kerja" class="mx-auto grid max-w-[90rem] items-start gap-12 px-4 py-16 sm:px-6 lg:px-12 lg:grid-cols-2">
    {{-- Cara kerja --}}
    <div class="reveal">
        <h2 class="font-display text-3xl font-extrabold tracking-tight">Cara Kerja Sistem</h2>
        <span class="mt-4 block h-1 w-14 rounded-full bg-accent" aria-hidden="true"></span>
        <ol class="relative mt-8 flex flex-col gap-4">
            <span class="absolute top-6 bottom-6 left-[1.9rem] w-px bg-line" aria-hidden="true"></span>
            @foreach ($app['workflow'] as $i => $step)
                <li class="relative flex items-start gap-4 rounded-2xl border border-line bg-white p-4 shadow-sm">
                    <span class="z-10 flex size-11 shrink-0 items-center justify-center rounded-xl bg-navy font-mono text-sm font-medium text-accent">
                        {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <div>
                        <h3 class="font-display text-base font-bold">{{ $step['title'] }}</h3>
                        <p class="mt-0.5 text-sm leading-relaxed text-muted">{{ $step['desc'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>

    {{-- Panduan instalasi --}}
    <div class="reveal">
        <h2 class="font-display text-3xl font-extrabold tracking-tight">Cara Memasang APK</h2>
        <span class="mt-4 block h-1 w-14 rounded-full bg-accent" aria-hidden="true"></span>
        <ol class="mt-8 flex flex-col gap-4">
            @foreach ($app['install'] as $i => $step)
                <li class="flex items-start gap-4 rounded-2xl border border-line bg-white p-4 shadow-sm">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-accent/25 text-navy">
                        <span class="material-symbols-outlined">{{ $step['icon'] }}</span>
                    </span>
                    <div>
                        <h3 class="font-display text-base font-bold">{{ $i + 1 }}. {{ $step['title'] }}</h3>
                        <p class="mt-0.5 text-sm leading-relaxed text-muted">{{ $step['desc'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
