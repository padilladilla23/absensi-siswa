@php
    $hour = (int) now()->format('H');
    $sapaan = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
    $maxChart = max(1, collect($chartHadir)->zip($chartTidakHadir)->map(fn($pair) => $pair[0] + $pair[1])->max() ?? 1);
    $ringCircumference = 2 * 3.14159 * 42;
    $ringOffset = $ringCircumference - (($persenHadirHariIni / 100) * $ringCircumference);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-extrabold text-slate-900">Dashboard Utama</h1>
            <span class="hidden sm:inline-flex px-2.5 py-0.5 rounded-full theme-soft-badge text-[11px] font-bold">
                Live Monitoring
            </span>
            @if($sekolah->mode_pengembang ?? true)
                <a href="{{ route('developer.index') }}"
                   class="hidden md:inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-slate-900 text-white text-[10px] font-extrabold tracking-wider hover:opacity-90 transition">
                    <span>DEV MODE</span>
                </a>
            @endif
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Catatan Pengembang (bila diisi) --}}
        @if(!empty($sekolah->catatan_pengembang))
            <div x-data="{ open: true }" x-show="open"
                 class="rounded-2xl bg-white border theme-card-border px-5 py-3.5 shadow-sm flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 text-sm">
                    <span class="w-8 h-8 rounded-xl theme-gradient text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <div>
                        <span class="font-extrabold theme-accent-text text-xs uppercase tracking-wider">Info Pengembang:</span>
                        <span class="text-slate-700 font-medium ml-1">{{ $sekolah->catatan_pengembang }}</span>
                    </div>
                </div>
                <button @click="open = false" class="text-slate-400 hover:text-slate-700 p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        {{-- Hero Banner Dinamis --}}
        <div class="relative overflow-hidden rounded-3xl theme-gradient p-6 sm:p-8 lg:p-10 text-white shadow-xl">
            <div class="absolute -top-24 -right-16 w-80 h-80 rounded-full bg-white/15 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 left-1/3 w-72 h-72 rounded-full bg-black/15 blur-3xl pointer-events-none"></div>
            <div class="absolute top-6 right-1/4 w-24 h-24 rounded-full bg-white/10 blur-xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/25 text-xs font-bold tracking-wide text-white mb-4">
                        <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                        <span>{{ $sekolah->nama_sekolah ?? 'SMKN 1 Tilatang Kamang' }}</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white">
                        {{ $sapaan }}, {{ Auth::user()->name }}!
                    </h2>
                    <p class="mt-2.5 text-sm sm:text-base text-white/90 leading-relaxed">
                        Kelola kehadiran siswa dengan lebih mudah, pantau persentase absensi hari ini, lakukan scan QR Code, dan cetak laporan resmi dalam satu tampilan terpadu.
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="{{ route('kehadiran.scan') }}"
                           class="btn-hero-white inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white text-slate-900 hover:bg-slate-50 font-extrabold text-sm shadow-lg transition hover:-translate-y-0.5">
                            <svg class="w-5 h-5 theme-accent-text" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2M21 17v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10" />
                            </svg>
                            <span>Mulai Scan QR</span>
                        </a>
                        <a href="{{ route('kehadiran.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/15 hover:bg-white/25 border border-white/30 text-white font-bold text-sm backdrop-blur-sm transition hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            <span>Input Absensi Harian</span>
                        </a>
                    </div>
                </div>

                @if($sekolah->tampilkan_jam_realtime ?? true)
                    <div x-data="{ time: new Date().toLocaleTimeString('id-ID', { hour12: false }) }"
                         x-init="setInterval(() => { time = new Date().toLocaleTimeString('id-ID', { hour12: false }) }, 1000)"
                         class="bg-white/15 backdrop-blur-md border border-white/25 rounded-2xl p-5 min-w-[235px] text-left lg:text-right shrink-0 shadow-lg">
                        <p class="text-[11px] font-bold uppercase tracking-widest text-white/80">Waktu Lokal Sekolah</p>
                        <p x-text="time" class="mt-1 text-3xl font-extrabold tracking-tight tabular-nums text-white">--:--:--</p>
                        <p class="mt-1 text-xs text-white/85">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                        <div class="mt-3 pt-3 border-t border-white/20 flex lg:justify-end items-center gap-2 text-xs text-white/95">
                            <span>Batas Masuk:</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/20 font-extrabold text-white tabular-nums">
                                {{ substr($sekolah->jam_masuk_batas ?? '07:30:00', 0, 5) }} WIB
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- 4 Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <a href="{{ route('siswa.index') }}"
               class="group bg-white rounded-2xl p-5 border theme-card-border shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-200">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Siswa</p>
                        <p class="mt-2 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $totalSiswa }}</p>
                        <p class="mt-1.5 text-xs font-bold theme-accent-text group-hover:translate-x-0.5 transition">Kelola data siswa &rarr;</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl theme-gradient text-white flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('kelas.index') }}"
               class="group bg-white rounded-2xl p-5 border theme-card-border shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-200">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Kelas</p>
                        <p class="mt-2 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $totalKelas }}</p>
                        <p class="mt-1.5 text-xs font-bold text-fuchsia-600 group-hover:translate-x-0.5 transition">Rombongan belajar &rarr;</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-fuchsia-500 to-purple-600 text-white flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('kehadiran.index') }}"
               class="group bg-white rounded-2xl p-5 border theme-card-border shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-200">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Hadir Hari Ini</p>
                        <div class="mt-2 flex items-baseline gap-2">
                            <p class="text-3xl font-extrabold text-emerald-600 tabular-nums">{{ $hadirHariIni }}</p>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold tabular-nums">{{ $persenHadirHariIni }}%</span>
                        </div>
                        <p class="mt-1.5 text-xs font-medium text-slate-500">Dari {{ $totalSiswa }} siswa terdaftar</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('kehadiran.rekap') }}"
               class="group bg-white rounded-2xl p-5 border theme-card-border shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-200">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Izin / Sakit / Alpa</p>
                        <p class="mt-2 text-3xl font-extrabold text-rose-600 tabular-nums">{{ $sakitHariIni + $izinHariIni + $alpaHariIni }}</p>
                        <p class="mt-1.5 text-xs font-medium text-slate-500">Belum absen: <strong class="text-slate-700">{{ $belumAbsenHariIni }} siswa</strong></p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-rose-500 text-white flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </a>
        </div>

        {{-- Grafik & Ringkasan Hari Ini --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Grafik 7 Hari Terakhir --}}
            <div class="lg:col-span-8 bg-white rounded-2xl p-6 border theme-card-border shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Tren Kehadiran 7 Hari Terakhir</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Visualisasi jumlah siswa hadir dibandingkan tidak hadir setiap hari</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-semibold">
                        <span class="flex items-center gap-1.5 text-slate-700">
                            <span class="w-3 h-3 rounded theme-gradient-bar"></span> Hadir
                        </span>
                        <span class="flex items-center gap-1.5 text-slate-700">
                            <span class="w-3 h-3 rounded bg-amber-300"></span> Sakit / Izin / Alpa
                        </span>
                    </div>
                </div>

                <div class="relative h-56 flex items-end justify-between gap-2 sm:gap-4 pt-6 border-b theme-card-border pb-3">
                    @foreach($chartLabels as $idx => $label)
                        @php
                            $hVal = $chartHadir[$idx];
                            $tVal = $chartTidakHadir[$idx];
                            $hPct = $maxChart > 0 ? round(($hVal / $maxChart) * 100) : 0;
                            $tPct = $maxChart > 0 ? round(($tVal / $maxChart) * 100) : 0;
                        @endphp
                        <div class="flex-1 flex flex-col items-center h-full justify-end group">
                            <div class="w-full flex items-end justify-center gap-1.5 h-full">
                                <div class="relative w-4 sm:w-7 rounded-t-xl theme-gradient-bar shadow-sm transition-all duration-300 group-hover:scale-y-105 origin-bottom"
                                     style="height: {{ max($hPct, $hVal > 0 ? 14 : 5) }}%">
                                    <span class="opacity-0 group-hover:opacity-100 absolute -top-7 left-1/2 -translate-x-1/2 px-2 py-0.5 rounded-lg bg-slate-900 text-white text-[10px] font-bold whitespace-nowrap transition shadow">
                                        {{ $hVal }} Hadir
                                    </span>
                                </div>
                                <div class="relative w-4 sm:w-7 rounded-t-xl bg-gradient-to-t from-amber-400 to-amber-300 transition-all duration-300 group-hover:scale-y-105 origin-bottom"
                                     style="height: {{ max($tPct, $tVal > 0 ? 14 : 5) }}%">
                                    <span class="opacity-0 group-hover:opacity-100 absolute -top-7 left-1/2 -translate-x-1/2 px-2 py-0.5 rounded-lg bg-slate-800 text-white text-[10px] font-bold whitespace-nowrap transition shadow">
                                        {{ $tVal }} Absen
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between gap-2 sm:gap-4 pt-3 text-center">
                    @foreach($chartLabels as $label)
                        <span class="flex-1 text-[11px] font-bold text-slate-500 truncate">{{ $label }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Ringkasan Hari Ini + Progress Ring --}}
            <div class="lg:col-span-4 bg-white rounded-2xl p-6 border theme-card-border shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Ringkasan Hari Ini</h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ \Carbon\Carbon::today()->locale('id')->translatedFormat('d M Y') }}</p>
                        </div>

                        {{-- Circular Attendance Ring --}}
                        <div class="relative w-20 h-20 shrink-0 flex items-center justify-center">
                            <svg class="w-20 h-20 -rotate-90" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="42" fill="none" stroke="var(--t-ring-track, #FCE7F3)" stroke-width="10" />
                                <circle cx="50" cy="50" r="42" fill="none" stroke="url(#ringThemeGrad)" stroke-width="10"
                                        stroke-linecap="round"
                                        stroke-dasharray="{{ $ringCircumference }}"
                                        stroke-dashoffset="{{ $ringOffset }}" />
                                <defs>
                                    <linearGradient id="ringThemeGrad" x1="0" y1="0" x2="100" y2="100" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="var(--t-primary-from, #EC4899)" />
                                        <stop offset="1" stop-color="var(--t-primary-to, #C026D3)" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-sm font-extrabold theme-accent-text tabular-nums">{{ $persenHadirHariIni }}%</span>
                                <span class="text-[9px] font-bold uppercase text-slate-400">Hadir</span>
                            </div>
                        </div>
                    </div>

                    @php
                        $denom = max(1, $totalSiswa);
                        $distItems = [
                            ['label' => 'Hadir', 'val' => $hadirHariIni, 'bar' => 'theme-gradient-bar', 'pill' => 'theme-soft-badge'],
                            ['label' => 'Sakit', 'val' => $sakitHariIni, 'bar' => 'bg-sky-500', 'pill' => 'bg-sky-50 text-sky-700'],
                            ['label' => 'Izin', 'val' => $izinHariIni, 'bar' => 'bg-amber-400', 'pill' => 'bg-amber-50 text-amber-700'],
                            ['label' => 'Alpa', 'val' => $alpaHariIni, 'bar' => 'bg-rose-500', 'pill' => 'bg-rose-50 text-rose-700'],
                            ['label' => 'Belum Absen', 'val' => $belumAbsenHariIni, 'bar' => 'bg-slate-300', 'pill' => 'bg-slate-100 text-slate-600'],
                        ];
                    @endphp

                    <div class="mt-4 space-y-3">
                        @foreach($distItems as $d)
                            @php $pct = round(($d['val'] / $denom) * 100); @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs font-semibold mb-1">
                                    <span class="text-slate-700">{{ $d['label'] }}</span>
                                    <span class="px-2 py-0.5 rounded-full {{ $d['pill'] }} tabular-nums">{{ $d['val'] }} siswa ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $d['bar'] }}" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('kehadiran.laporan') }}"
                   class="mt-5 w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl theme-gradient hover:opacity-95 text-white text-xs font-bold shadow-md transition">
                    <span>Lihat Laporan Resmi</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        {{-- Pintasan Absensi Per Kelas --}}
        @if($kelasRingkasan->isNotEmpty())
            <div class="bg-white rounded-2xl p-6 border theme-card-border shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Absensi Cepat per Kelas</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Klik salah satu kelas untuk langsung mengisi absensi hari ini</p>
                    </div>
                    <a href="{{ route('kelas.index') }}" class="text-xs font-bold theme-accent-text hover:underline">Kelola Kelas &rarr;</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    @foreach($kelasRingkasan as $k)
                        <a href="{{ route('kehadiran.index', ['kelas_id' => $k->id]) }}"
                           class="group flex items-center justify-between p-4 rounded-2xl bg-slate-50/70 border theme-card-border hover:bg-white hover:shadow-md transition">
                            <div class="min-w-0">
                                <p class="text-sm font-extrabold text-slate-900 truncate group-hover:opacity-80 transition">{{ $k->nama_kelas }}</p>
                                <p class="text-xs text-slate-500 truncate mt-0.5">{{ $k->wali_kelas ?? 'Wali belum diatur' }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-xl theme-soft-badge text-xs font-extrabold shrink-0 tabular-nums">
                                {{ $k->siswa_count }} Siswa
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Menu Cepat --}}
        <div class="bg-white rounded-2xl p-6 border theme-card-border shadow-sm">
            <div class="mb-5">
                <h3 class="text-base font-extrabold text-slate-900">Menu Utama Aplikasi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Akses seluruh fitur sistem informasi sekolah dalam satu klik.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <a href="{{ route('kehadiran.scan') }}" class="group p-5 rounded-2xl border theme-card-border bg-white hover:shadow-lg hover:-translate-y-0.5 transition">
                    <div class="w-11 h-11 rounded-xl theme-gradient text-white flex items-center justify-center shadow-md mb-3.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2M21 17v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-extrabold text-slate-900">Absensi QR Code</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Pemindaian kamera atau input NIS cepat dengan deteksi keterlambatan otomatis.</p>
                    <span class="inline-block mt-3 text-xs font-bold theme-accent-text group-hover:translate-x-1 transition">Buka Scanner &rarr;</span>
                </a>

                <a href="{{ route('kehadiran.index') }}" class="group p-5 rounded-2xl border theme-card-border bg-white hover:shadow-lg hover:-translate-y-0.5 transition">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-fuchsia-500 to-purple-600 text-white flex items-center justify-center shadow-md mb-3.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-extrabold text-slate-900">Absensi Harian Kelas</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Catat status Hadir, Sakit, Izin, atau Alpa secara massal per kelas dalam satu klik.</p>
                    <span class="inline-block mt-3 text-xs font-bold text-fuchsia-700 group-hover:translate-x-1 transition">Isi Absensi &rarr;</span>
                </a>

                <a href="{{ route('kehadiran.rekap') }}" class="group p-5 rounded-2xl border theme-card-border bg-white hover:shadow-lg hover:-translate-y-0.5 transition">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-500 to-orange-500 text-white flex items-center justify-center shadow-md mb-3.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-extrabold text-slate-900">Rekapitulasi &amp; CSV</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Filter riwayat kehadiran per periode &amp; kelas, hitung persentase, dan ekspor Excel/CSV.</p>
                    <span class="inline-block mt-3 text-xs font-bold text-rose-700 group-hover:translate-x-1 transition">Buka Rekapitulasi &rarr;</span>
                </a>

                <a href="{{ route('kehadiran.laporan') }}" class="group p-5 rounded-2xl border theme-card-border bg-white hover:shadow-lg hover:-translate-y-0.5 transition">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-600 to-pink-700 text-white flex items-center justify-center shadow-md mb-3.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-extrabold text-slate-900">Laporan Cetak PDF</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Format laporan resmi sekolah lengkap dengan kop surat dan kolom tanda tangan.</p>
                    <span class="inline-block mt-3 text-xs font-bold text-pink-700 group-hover:translate-x-1 transition">Cetak Laporan &rarr;</span>
                </a>

                <a href="{{ route('siswa.kartu-massal') }}" class="group p-5 rounded-2xl border theme-card-border bg-white hover:shadow-lg hover:-translate-y-0.5 transition">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-md mb-3.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-extrabold text-slate-900">Kartu Pelajar QR</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Generate dan cetak kartu identitas siswa beserta QR Code untuk absensi cepat.</p>
                    <span class="inline-block mt-3 text-xs font-bold text-emerald-700 group-hover:translate-x-1 transition">Lihat Kartu QR &rarr;</span>
                </a>

                <a href="{{ route('developer.index') }}" class="group p-5 rounded-2xl border theme-card-border bg-white hover:shadow-lg hover:-translate-y-0.5 transition">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-slate-800 to-slate-950 text-white flex items-center justify-center shadow-md mb-3.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-extrabold text-slate-900">Opsi Pengembang &amp; Tema</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Ganti tema warna, bersihkan cache, lihat log error, dan kelola data simulasi.</p>
                    <span class="inline-block mt-3 text-xs font-bold text-slate-700 group-hover:translate-x-1 transition">Buka Dev Tools &rarr;</span>
                </a>
            </div>
        </div>

        {{-- Aktivitas Hari Ini & Siswa Terbaru --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Aktivitas Absensi Hari Ini --}}
            <div class="lg:col-span-5 bg-white rounded-2xl p-6 border theme-card-border shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Aktivitas Absensi Hari Ini</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pencatatan kehadiran terbaru hari ini</p>
                    </div>
                    <a href="{{ route('kehadiran.rekap') }}" class="text-xs font-bold theme-accent-text hover:underline">Lihat Semua</a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($aktivitasTerbaru as $log)
                        @php
                            $badgeMap = [
                                'Hadir' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Sakit' => 'bg-sky-50 text-sky-700 border-sky-200',
                                'Izin' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'Alpa' => 'bg-rose-50 text-rose-700 border-rose-200',
                            ];
                        @endphp
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-full theme-soft-badge font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($log->siswa->nama_siswa ?? 'S', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-800 truncate">{{ $log->siswa->nama_siswa ?? '-' }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ $log->siswa->kelas->nama_kelas ?? '-' }} &bull; {{ $log->jam_masuk ? substr($log->jam_masuk, 0, 5) . ' WIB' : 'Manual' }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeMap[$log->status] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $log->status }}
                            </span>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <p class="text-sm font-semibold text-slate-500">Belum ada absensi tercatat hari ini.</p>
                            <a href="{{ route('kehadiran.scan') }}" class="inline-block mt-2 text-xs font-bold theme-accent-text hover:underline">
                                Mulai catat kehadiran sekarang &rarr;
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Data Siswa Terbaru --}}
            <div class="lg:col-span-7 bg-white rounded-2xl p-6 border theme-card-border shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Data Siswa Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Lima data siswa terakhir yang ditambahkan</p>
                    </div>
                    <a href="{{ route('siswa.index') }}" class="text-xs font-bold theme-accent-text hover:underline">Lihat Semua &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-3 pr-3">Siswa</th>
                                <th class="py-3 px-3">NIS</th>
                                <th class="py-3 px-3">Jenis Kelamin</th>
                                <th class="py-3 pl-3 text-right">Kelas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($siswaTerbaru as $item)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3 pr-3">
                                        <a href="{{ route('siswa.show', $item->id) }}" class="flex items-center gap-3 group">
                                            @if($item->foto)
                                                <img src="{{ asset('storage/' . $item->foto) }}" alt="" class="w-8 h-8 rounded-full object-cover border theme-card-border">
                                            @else
                                                <span class="w-8 h-8 rounded-full theme-gradient text-white font-bold text-xs flex items-center justify-center shadow-sm">
                                                    {{ strtoupper(substr($item->nama_siswa, 0, 1)) }}
                                                </span>
                                            @endif
                                            <span class="font-bold text-slate-800 group-hover:opacity-80 transition">{{ $item->nama_siswa }}</span>
                                        </a>
                                    </td>
                                    <td class="py-3 px-3 font-mono text-xs text-slate-600 tabular-nums">{{ $item->nis }}</td>
                                    <td class="py-3 px-3 text-xs text-slate-600">{{ $item->jenis_kelamin }}</td>
                                    <td class="py-3 pl-3 text-right">
                                        <span class="inline-block px-2.5 py-1 rounded-full theme-soft-badge text-xs font-bold">
                                            {{ $item->kelas->nama_kelas ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-sm text-slate-400">Belum ada data siswa.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
