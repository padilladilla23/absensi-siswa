@php
    $activeTheme = method_exists($sekolah, 'activeTheme') ? $sekolah->activeTheme() : \App\Models\Pengaturan::themes()['sakura_pink'];
    $allThemes = \App\Models\Pengaturan::themes();
    $isDark = method_exists($sekolah, 'isDark') ? $sekolah->isDark() : false;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ $isDark ? 'dark' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — ' : '' }}{{ $sekolah->nama_sekolah ?? 'Sistem Kehadiran Siswa' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Dynamic Theme Variables --}}
    <style>
        :root {
            @foreach($activeTheme['vars'] as $cssVar => $cssVal)
                {{ $cssVar }}: {{ $cssVal }};
            @endforeach
        }
    </style>
</head>
<body class="text-slate-800 antialiased selection:bg-pink-200 selection:text-rose-900">
    <div x-data="{
            sidebarOpen: false,
            darkMode: {{ $isDark ? 'true' : 'false' }},
            toggleDarkMode() {
                this.darkMode = !this.darkMode;
                document.documentElement.classList.toggle('dark', this.darkMode);
                fetch(@json(route('developer.toggle-mode')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content')
                    },
                    body: JSON.stringify({ mode_tampilan: this.darkMode ? 'dark' : 'light' })
                }).catch(() => {});
            }
         }"
         class="min-h-screen flex theme-page-bg">
        {{-- Sidebar + Mobile Drawer --}}
        @include('layouts.navigation')

        {{-- Main Wrapper --}}
        <div class="flex-1 flex flex-col min-w-0 lg:pl-72">
            {{-- Topbar --}}
            <header class="no-print sticky top-0 z-30 h-16 bg-white/80 backdrop-blur-xl border-b theme-card-border px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 shadow-sm shadow-slate-900/[0.03]">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        @click="sidebarOpen = true"
                        type="button"
                        class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl text-slate-700 hover:bg-slate-100 focus:outline-none transition"
                        aria-label="Buka menu navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="min-w-0 truncate">
                        @if (isset($header))
                            {{ $header }}
                        @else
                            <h1 class="text-lg font-extrabold text-slate-900 truncate">Dashboard</h1>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    {{-- Live Date Pill --}}
                    <div class="hidden xl:flex items-center gap-2 px-3.5 py-1.5 rounded-full theme-soft-badge text-xs font-bold">
                        <span class="w-2 h-2 rounded-full theme-gradient animate-pulse"></span>
                        <span>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                    </div>

                    {{-- Tombol Toggle Tema Gelap / Terang --}}
                    <button @click="toggleDarkMode()" type="button"
                            :title="darkMode ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border theme-card-border bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition focus:outline-none">
                        <template x-if="darkMode">
                            <span class="inline-flex items-center gap-1.5 text-amber-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span class="hidden md:inline text-slate-700">Terang</span>
                            </span>
                        </template>
                        <template x-if="!darkMode">
                            <span class="inline-flex items-center gap-1.5 text-indigo-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                </svg>
                                <span class="hidden md:inline text-slate-700">Gelap</span>
                            </span>
                        </template>
                    </button>

                    {{-- Quick Theme Color Switcher Dropdown --}}
                    <x-dropdown align="right" width="64">
                        <x-slot name="trigger">
                            <button type="button" title="Pilih Tema Warna"
                                    class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border theme-card-border bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition focus:outline-none">
                                <span class="flex -space-x-1">
                                    @foreach($activeTheme['swatch'] as $hex)
                                        <span class="w-3 h-3 rounded-full ring-2 ring-white" style="background: {{ $hex }}"></span>
                                    @endforeach
                                </span>
                                <span class="hidden md:inline">Tema</span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-2.5 border-b border-slate-100">
                                <p class="text-xs font-extrabold text-slate-800">Pilih Tema Warna</p>
                                <p class="text-[11px] text-slate-400">Ubah palet warna website seketika</p>
                            </div>
                            <div class="p-1.5 space-y-0.5 max-h-72 overflow-y-auto">
                                @foreach($allThemes as $key => $t)
                                    <form action="{{ route('developer.switch-theme') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="tema_warna" value="{{ $key }}">
                                        <button type="submit"
                                                class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-left text-xs transition {{ ($sekolah->tema_warna ?? 'sakura_pink') === $key ? 'bg-slate-100 font-extrabold text-slate-900' : 'hover:bg-slate-50 text-slate-700 font-medium' }}">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <span class="flex -space-x-1 shrink-0">
                                                    @foreach($t['swatch'] as $hex)
                                                        <span class="w-3.5 h-3.5 rounded-full ring-1 ring-white" style="background: {{ $hex }}"></span>
                                                    @endforeach
                                                </span>
                                                <span class="truncate">{{ $t['name'] }}</span>
                                            </div>
                                            @if(($sekolah->tema_warna ?? 'sakura_pink') === $key)
                                                <span class="text-[10px] font-bold theme-accent-text">Aktif</span>
                                            @endif
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                            <div class="border-t border-slate-100 p-1.5 flex flex-col gap-1">
                                <a href="{{ route('developer.tema') }}" class="block px-3 py-1.5 rounded-lg text-[11px] font-bold theme-accent-text hover:bg-slate-50 text-center">
                                    Buka Studio Tema &amp; Warna Kustom &rarr;
                                </a>
                            </div>
                        </x-slot>
                    </x-dropdown>

                    {{-- Quick Scan QR Button --}}
                    <a href="{{ route('kehadiran.scan') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl theme-gradient hover:opacity-95 text-white text-xs font-bold shadow-md transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2M21 17v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10" />
                        </svg>
                        <span>Scan QR</span>
                    </a>

                    {{-- User Dropdown --}}
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl border theme-card-border bg-white hover:bg-slate-50 text-sm font-semibold text-slate-700 transition focus:outline-none">
                                <span class="w-8 h-8 rounded-lg theme-gradient text-white font-bold flex items-center justify-center text-xs shadow-sm">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden sm:inline max-w-[130px] truncate">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-slate-100">
                                <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                            </div>

                            <x-dropdown-link :href="route('profile.edit')">
                                Profil Pengguna
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('developer.tema')">
                                Tema &amp; Warna
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('pengaturan.edit')">
                                Pengaturan Sekolah
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('developer.index')">
                                Opsi Pengembang
                            </x-dropdown-link>

                            <div class="border-t border-slate-100 my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link
                                    :href="route('logout')"
                                    class="text-rose-600 hover:bg-rose-50"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Keluar
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="no-print mb-6 flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm">
                        <div class="flex items-center gap-3 text-sm font-semibold">
                            <span class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" class="text-emerald-600 hover:text-emerald-900 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="no-print mb-6 flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                        <div class="flex items-center gap-3 text-sm font-semibold">
                            <span class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button @click="show = false" class="text-rose-600 hover:text-rose-900 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                {{ $slot }}
            </main>

            {{-- Footer --}}
            <footer class="no-print px-6 py-4 border-t theme-card-border bg-white/60 text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <p>
                    <span class="font-bold theme-accent-text">Sistem Informasi Kehadiran Siswa</span> &bull; {{ $sekolah->nama_sekolah ?? 'SMKN 1 Tilatang Kamang' }}
                </p>
                <p>
                    Tema: <strong class="text-slate-700">{{ $activeTheme['name'] }}</strong>
                    (<span x-text="darkMode ? 'Gelap' : 'Terang'">{{ $isDark ? 'Gelap' : 'Terang' }}</span>)
                    &bull; &copy; {{ date('Y') }}
                </p>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
