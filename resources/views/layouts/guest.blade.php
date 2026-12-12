@php
    $activeTheme = method_exists($sekolah, 'activeTheme') ? $sekolah->activeTheme() : \App\Models\Pengaturan::themes()['sakura_pink'];
    $isDark = method_exists($sekolah, 'isDark') ? $sekolah->isDark() : false;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ $isDark ? 'dark' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $sekolah->nama_sekolah ?? config('app.name', 'Sistem Kehadiran Siswa') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            @foreach($activeTheme['vars'] as $cssVar => $cssVal)
                {{ $cssVar }}: {{ $cssVal }};
            @endforeach
        }
    </style>
</head>
<body class="theme-page-bg text-slate-900 antialiased">
    <div x-data="{ dark: {{ $isDark ? 'true' : 'false' }}, toggle() { this.dark = !this.dark; document.documentElement.classList.toggle('dark', this.dark); } }"
         class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-10 theme-page-bg relative">

        {{-- Tombol Gelap / Terang di Pojok Kanan Atas --}}
        <button @click="toggle()" type="button"
                class="fixed top-4 right-4 z-20 inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border theme-card-border shadow-md text-xs font-bold text-slate-700 hover:scale-105 transition">
            <template x-if="dark">
                <span class="inline-flex items-center gap-1.5 text-amber-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="text-slate-700">Mode Terang</span>
                </span>
            </template>
            <template x-if="!dark">
                <span class="inline-flex items-center gap-1.5 text-indigo-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <span class="text-slate-700">Mode Gelap</span>
                </span>
            </template>
        </button>

        <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl shadow-slate-900/10 border theme-card-border overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            {{-- Panel Visual Sekolah Dinamis --}}
            <div class="lg:col-span-6 relative theme-gradient p-8 sm:p-10 text-white flex flex-col justify-between overflow-hidden">
                <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-white/15 blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-black/15 blur-3xl"></div>

                <div class="relative z-10">
                    <div class="flex items-center gap-3.5 mb-8">
                        @if(!empty($sekolah->logo))
                            <img src="{{ asset('storage/' . $sekolah->logo) }}" alt="Logo"
                                 class="w-12 h-12 rounded-2xl object-cover bg-white p-1 shadow-lg">
                        @else
                            <x-application-logo class="w-12 h-12 shadow-lg ring-2 ring-white/25 rounded-2xl" />
                        @endif
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-white/80">Sistem Informasi Sekolah</p>
                            <h2 class="text-lg font-extrabold text-white">{{ $sekolah->nama_sekolah ?? 'SMKN 1 Tilatang Kamang' }}</h2>
                        </div>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight mb-4">
                        Monitoring Kehadiran Siswa Lebih Cepat &amp; Menarik
                    </h1>
                    <p class="text-sm text-white/90 leading-relaxed mb-8">
                        Platform terintegrasi untuk pencatatan absensi harian, pemindaian QR Code kartu pelajar, rekapitulasi real-time, serta laporan siap cetak PDF.
                    </p>

                    <div class="space-y-3.5">
                        <div class="flex items-center gap-3 text-sm text-white/95">
                            <span class="w-8 h-8 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span>Scan QR Code &amp; Deteksi Keterlambatan Otomatis</span>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-white/95">
                            <span class="w-8 h-8 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </span>
                            <span>Tema Warna Kustom &amp; Mode Gelap / Terang</span>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-white/95">
                            <span class="w-8 h-8 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <span>Cetak Kartu Pelajar QR &amp; Ekspor Laporan PDF / CSV</span>
                        </div>
                    </div>
                </div>

                <p class="relative z-10 mt-8 pt-6 border-t border-white/20 text-xs text-white/80">
                    {{ $sekolah->alamat_sekolah ?? 'Tilatang Kamang, Kab. Agam, Sumatera Barat' }}
                </p>
            </div>

            {{-- Form Panel --}}
            <div class="lg:col-span-6 p-8 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
