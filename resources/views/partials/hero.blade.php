@php $hasImage = file_exists(public_path($app['hero_image'])); @endphp

<section class="relative overflow-hidden">
    {{-- Dekorasi latar --}}
    <div class="bg-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -top-32 -right-24 size-[28rem] rounded-full bg-accent/30 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute top-1/2 -left-40 size-[26rem] rounded-full bg-navy/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto grid max-w-[90rem] items-center gap-12 px-4 pt-12 pb-12 sm:px-6 sm:pb-16 lg:grid-cols-12 lg:gap-16 lg:px-12 lg:pt-20 lg:pb-20">
        <div class="reveal flex flex-col items-start gap-7 lg:col-span-7">
            <span class="inline-flex items-center gap-2 rounded-full border border-line bg-white px-4 py-1.5 text-xs font-semibold text-navy shadow-sm">
                <span class="relative flex size-2">
                    <span class="absolute inline-flex size-full animate-ping rounded-full bg-success opacity-60"></span>
                    <span class="relative inline-flex size-2 rounded-full bg-success"></span>
                </span>
                Sistem Deteksi APD • {{ $app['campus'] }}
            </span>

            {{-- Judul + subjudul (subjudul dipisah dari h1 agar ukurannya independen) --}}
            <div class="flex flex-col gap-5">
                <h1 class="font-display text-[2.5rem] leading-[1.1] font-extrabold tracking-tight text-ink sm:text-5xl lg:text-[3.4rem] xl:text-[4rem]">
                    <span class="block">Deteksi Kelengkapan</span>
                    <span class="relative mt-1 inline-block text-navy">
                        APD Otomatis
                        <svg class="absolute -bottom-3 left-0 h-3 w-full text-accent" viewBox="0 0 200 9" fill="none" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M2 6.5C50 2 120 2 198 6.5" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </span>
                </h1>

                <p class="font-display mt-2 text-xl font-bold tracking-tight text-muted sm:text-2xl lg:text-[1.75rem]">
                    Sebelum Masuk Lingkungan Praktik
                </p>
            </div>

            <p class="max-w-2xl text-base leading-relaxed text-pretty text-muted sm:text-lg">
                Deteksi Alat Pelindung Diri (APD) menghubungkan kamera webcam di pintu masuk lingkungan praktik berbasis Computer Vision
                (OpenCV &amp; YOLO) dengan aplikasi Android untuk memantau kelengkapan
                <strong class="font-semibold text-ink">5 item APD wajib</strong> mahasiswa dan pekerja secara real-time.
            </p>

            <div class="flex flex-wrap items-center gap-3">
                <a href="#unduh" class="inline-flex items-center gap-2 rounded-full bg-accent px-7 py-4 text-sm font-bold text-on-accent shadow-lg shadow-accent/40 transition duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-accent/50 active:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy">
                    <span class="material-symbols-outlined" aria-hidden="true">download</span>
                    Unduh APK v{{ $app['version'] }}
                    <span class="rounded-full bg-on-accent/10 px-2 py-0.5 text-xs font-semibold">{{ $app['size'] }}</span>
                </a>
                <a href="#pratinjau" class="group inline-flex items-center gap-2 rounded-full border border-line bg-white px-7 py-4 text-sm font-semibold text-ink transition duration-300 hover:-translate-y-0.5 hover:border-navy/40 hover:bg-sand hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy">
                    Lihat Tampilan Aplikasi
                    <span class="material-symbols-outlined text-[20px] transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <dl class="mt-3 grid w-full max-w-2xl grid-cols-3 divide-x divide-line rounded-2xl border border-line bg-white/80 py-4 shadow-sm backdrop-blur sm:py-5">
                @foreach ([['5 Item', 'APD Wajib'], ['Real-Time', 'OpenCV & YOLO'], ['Android 8+', 'Flutter Mobile']] as [$value, $label])
                    <div class="px-2 text-center sm:px-4">
                        <dt class="font-display text-base font-extrabold text-navy sm:text-xl">{{ $value }}</dt>
                        <dd class="mt-0.5 text-[11px] text-muted sm:text-xs">{{ $label }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- Mockup ponsel --}}
        <div class="reveal flex justify-center [transition-delay:.15s] lg:col-span-5">
            <div class="relative">
                <div class="absolute -inset-8 rounded-[3.5rem] bg-gradient-to-br from-accent/50 via-accent/10 to-navy/20 blur-2xl" aria-hidden="true"></div>

                {{-- Chip melayang --}}
                <div class="absolute top-24 z-10 hidden animate-float items-center gap-2 rounded-2xl border border-line bg-white px-3 py-2 shadow-xl sm:-left-6 sm:flex lg:-left-10" aria-hidden="true">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-success-soft text-success">
                        <span class="material-symbols-outlined icon-fill text-[20px]">verified</span>
                    </span>
                    <div class="leading-tight">
                        <div class="text-xs font-bold">5/5 APD</div>
                        <div class="text-[10px] text-muted">Terdeteksi lengkap</div>
                    </div>
                </div>
                <div class="absolute bottom-28 z-10 hidden animate-float items-center gap-2 rounded-2xl border border-line bg-white px-3 py-2 shadow-xl [animation-delay:1.5s] sm:-right-4 sm:flex lg:-right-8" aria-hidden="true">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-accent/30 text-accent-deep">
                        <span class="material-symbols-outlined icon-fill text-[20px]">bolt</span>
                    </span>
                    <div class="leading-tight">
                        <div class="text-xs font-bold">Real-Time</div>
                        <div class="text-[10px] text-muted">OpenCV &amp; YOLO</div>
                    </div>
                </div>

                {{-- Ponsel: sedikit miring di desktop, lurus saat di-hover --}}
                <div class="relative w-[19.5rem] rounded-[2.75rem] border-[7px] border-navy-deep bg-navy p-4 text-white shadow-2xl shadow-navy/40 transition-transform duration-500 ease-out xl:w-[21rem] lg:rotate-[2deg] lg:hover:rotate-0">
                    <div class="mx-auto mb-4 h-1.5 w-20 rounded-full bg-navy-deep" aria-hidden="true"></div>

                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-blue-100/80">Pintu masuk lingkungan praktik</span>
                        <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-success px-2.5 py-1 text-[11px] font-semibold">
                            <span class="size-1.5 animate-pulse rounded-full bg-white"></span>kamera aktif
                        </span>
                    </div>

                    {{-- Jika ada gambar: area berrasio 4:5 (sama dengan foto) agar kotak deteksi selalu pas.
                         Jika belum ada: tinggi tetap untuk placeholder. --}}
                    <div class="relative overflow-hidden rounded-2xl bg-navy-light ring-1 ring-white/10 {{ $hasImage ? 'aspect-[4/5]' : 'h-80 xl:h-[22rem]' }}">
                        @if ($hasImage)
                            <img src="{{ asset($app['hero_image']) }}" alt="Contoh deteksi 5 APD lengkap dengan bounding box" class="size-full object-cover" loading="eager">

                            <div class="absolute inset-x-0 h-0.5 animate-scan bg-gradient-to-r from-transparent via-accent to-transparent shadow-[0_0_12px_2px_rgb(250_188_51/.7)]" aria-hidden="true"></div>

                            {{-- Posisi dalam persen terhadap foto. Tiap baris: [label, kotak, posisi label] --}}
                            @foreach ([
                                ['Helm 99%',     'left:43%;top:1.8%;width:13.6%;height:8.2%',     'top:0;left:100%;margin-left:6px'],
                                ['Kacamata 96%', 'left:44%;top:8.4%;width:11.8%;height:4.4%',     'top:0;left:100%;margin-left:6px'],
                                ['Apron 97%',    'left:36.4%;top:18.4%;width:27.4%;height:46.4%', 'top:4px;left:4px'],
                                ['Sarung 96%',   'left:33.3%;top:44.9%;width:6.2%;height:11.6%',  'top:0;right:100%;margin-right:6px'],
                                ['Sarung 94%',   'left:61%;top:44.9%;width:6%;height:11.6%',      'top:0;left:100%;margin-left:6px'],
                                ['Sepatu 95%',   'left:38.3%;top:87.6%;width:24.2%;height:10.6%', 'top:0;left:100%;margin-left:6px'],
                            ] as [$label, $box, $tag])
                                <div class="absolute rounded-sm border-2 border-success" style="{{ $box }}">
                                    <span class="absolute rounded-sm bg-success px-1.5 text-[11px] font-semibold whitespace-nowrap" style="{{ $tag }}">{{ $label }}</span>
                                </div>
                            @endforeach
                        @else
                            {{-- Placeholder: letakkan gambar di public/{{ $app['hero_image'] }} --}}
                            <div class="flex size-full flex-col items-center justify-center gap-3 border-2 border-dashed border-white/20 text-blue-100/60">
                                <span class="material-symbols-outlined text-6xl">photo_camera</span>
                                <span class="text-xs">Gambar deteksi APD</span>
                            </div>
                        @endif
                    </div>

                    <div class="mt-3 flex items-center gap-3 rounded-2xl bg-success-soft p-3.5 text-[#0f4d1c]">
                        <span class="material-symbols-outlined icon-fill text-3xl text-success">check_circle</span>
                        <div class="flex flex-col leading-tight">
                            <span class="text-sm font-bold">APD Lengkap (5/5)</span>
                            <span class="text-xs">Diizinkan masuk area praktik</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>