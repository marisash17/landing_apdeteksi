<section id="pratinjau" class="bg-sand/70 py-16">
    <div class="mx-auto max-w-[90rem] px-4 sm:px-6 lg:px-12">
        <div class="reveal mb-10 max-w-3xl">
            <span class="text-xs font-bold tracking-widest text-accent-deep uppercase">Pratinjau</span>
            <h2 class="mt-2 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">Fitur di Dalam APK</h2>
        <span class="mt-4 block h-1 w-14 rounded-full bg-accent" aria-hidden="true"></span>
            <p class="mt-3 text-muted">Dirancang dengan antarmuka bersih untuk mendeteksi APD sebelum memasuki lingkungan praktik.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            {{-- 1: Dashboard --}}
            <article class="reveal flex flex-col gap-5 rounded-3xl border border-line bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="rounded-2xl bg-navy p-4 text-white">
                    <span class="text-xs text-blue-100/80">Kelengkapan APD Hari Ini</span>
                    <div class="mt-1 font-display text-4xl font-extrabold tabular-nums">86%</div>
                    <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-navy-light">
                        <div class="h-full w-[86%] rounded-full bg-accent"></div>
                    </div>
                    <div class="mt-3 flex justify-between text-[11px] text-blue-100/80">
                        <span>Lengkap 241</span><span>Kurang 40</span>
                    </div>
                </div>
                <div>
                    <h3 class="font-display text-lg font-bold">Dashboard Ringkasan</h3>
                    <p class="mt-1 text-sm leading-relaxed text-muted">Menampilkan persentase kepatuhan harian, jumlah APD lengkap vs kurang, dan pemeriksaan terakhir.</p>
                </div>
            </article>

            {{-- 2: Riwayat & Statistik --}}
            <article class="reveal flex flex-col gap-5 rounded-3xl border border-line bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg" style="transition-delay:80ms">
                <div class="rounded-2xl border border-line bg-sand p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-muted">Skor Mingguan</span>
                        <span class="font-mono text-xs font-medium text-success tabular-nums">83%</span>
                    </div>
                    <div class="mt-3 flex h-20 items-end gap-1.5">
                        @foreach ([['h-8','Sn','bg-success'],['h-10','Sl','bg-success'],['h-14','Rb','bg-success'],['h-6','Km','bg-accent'],['h-9','Jm','bg-success'],['h-14','Sb','bg-success'],['h-12','Mg','bg-navy']] as [$h, $day, $color])
                            <div class="flex flex-1 flex-col items-center gap-1">
                                <div class="w-full rounded-md {{ $h }} {{ $color }}"></div>
                                <span class="text-[9px] text-muted">{{ $day }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h3 class="font-display text-lg font-bold">Riwayat &amp; Statistik</h3>
                    <p class="mt-1 text-sm leading-relaxed text-muted">Riwayat otomatis dari backend REST API lengkap dengan grafik kepatuhan dan item yang sering terlewat.</p>
                </div>
            </article>

            {{-- 3: Laporan --}}
            <article class="reveal flex flex-col gap-5 rounded-3xl border border-line bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg" style="transition-delay:160ms">
                <div class="rounded-2xl border border-line bg-sand p-4">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold tabular-nums">281 Pemeriksaan</span>
                        <span class="rounded-full bg-navy px-2.5 py-0.5 text-[11px] font-semibold text-white">7 Hari</span>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <span class="flex items-center justify-center gap-1 rounded-lg border border-line bg-white py-2 text-xs font-semibold">
                            <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span> PDF
                        </span>
                        <span class="flex items-center justify-center gap-1 rounded-lg bg-navy py-2 text-xs font-semibold text-white">
                            <span class="material-symbols-outlined text-[16px]">table_view</span> CSV
                        </span>
                    </div>
                </div>
                <div>
                    <h3 class="font-display text-lg font-bold">Rekap &amp; Ekspor Laporan</h3>
                    <p class="mt-1 text-sm leading-relaxed text-muted">Rekapitulasi pemeriksaan harian, mingguan, dan bulanan siap ekspor ke dokumen PDF maupun CSV.</p>
                </div>
            </article>
        </div>
    </div>
</section>
