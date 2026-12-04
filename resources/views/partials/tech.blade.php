<section class="border-y border-line bg-white/60" aria-label="Teknologi yang digunakan">
    <div class="mx-auto flex max-w-[90rem] flex-wrap items-center justify-center gap-x-3 gap-y-3 px-4 py-5 sm:px-6 lg:px-12">
        <span class="mr-2 text-xs font-bold tracking-widest text-muted uppercase">Dibangun dengan</span>
        @foreach (['Flutter', 'Riverpod', 'Clean Architecture', 'OpenCV', 'YOLO', 'REST API', 'Laravel'] as $tech)
            <span class="rounded-full border border-line bg-cream px-3.5 py-1.5 font-mono text-xs text-navy">{{ $tech }}</span>
        @endforeach
    </div>
</section>
