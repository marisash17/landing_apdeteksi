@php
    $links = [
        ['#apd', 'APD Terdeteksi'],
        ['#pratinjau', 'Pratinjau APK'],
        ['#cara-kerja', 'Cara Kerja'],
        ['#unduh', 'Unduh APK'],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-line/70 bg-cream/80 backdrop-blur-lg">
    <div class="mx-auto flex max-w-[90rem] items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-12">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="flex size-10 items-center justify-center rounded-xl bg-navy text-accent shadow-sm">
                <span class="material-symbols-outlined icon-fill">verified_user</span>
            </span>
            <span class="font-display text-xl font-extrabold tracking-tight">{{ $app['name'] ?? 'CekAPD' }}</span>
        </a>

        <nav aria-label="Navigasi halaman" class="hidden items-center gap-8 md:flex">
            @foreach ($links as [$href, $label])
                <a href="{{ $href }}" data-nav class="nav-link text-sm font-semibold text-muted transition-colors hover:text-navy">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="#unduh" class="inline-flex items-center gap-1.5 rounded-full bg-navy px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-navy-light">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">android</span>
                <span class="hidden sm:inline">Unduh APK</span>
                <span class="sm:hidden">Unduh</span>
            </a>
            <button id="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu"
                    class="flex size-10 items-center justify-center rounded-full border border-line bg-white md:hidden">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>

    <nav id="mobile-menu" class="hidden border-t border-line bg-cream md:hidden" aria-label="Navigasi mobile">
        <div class="mx-auto flex max-w-[90rem] flex-col px-4 py-2 sm:px-6 lg:px-12">
            @foreach ($links as [$href, $label])
                <a href="{{ $href }}" data-nav class="mobile-link rounded-lg px-3 py-3 text-sm font-semibold text-muted hover:bg-sand hover:text-navy">{{ $label }}</a>
            @endforeach
        </div>
    </nav>
</header>
