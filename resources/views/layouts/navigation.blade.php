@php
    $navLinkClass = function (bool $active) {
        return $active
            ? 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl theme-gradient text-white font-bold text-sm shadow-lg shadow-black/25 transition'
            : 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/75 hover:text-white hover:bg-white/10 font-medium text-sm transition';
    };
@endphp

{{-- Mobile Backdrop --}}
<div
    x-show="sidebarOpen"
    x-transition:enter="transition-opacity ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="sidebarOpen = false"
    class="no-print fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm lg:hidden"
    style="display: none;">
</div>

{{-- Sidebar --}}
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="no-print fixed inset-y-0 left-0 z-50 w-72 theme-sidebar text-white flex flex-col transition-transform duration-200 ease-out">

    {{-- Brand Header --}}
    <div class="h-16 px-5 flex items-center justify-between border-b border-white/10 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
            @if(!empty($sekolah->logo))
                <img src="{{ asset('storage/' . $sekolah->logo) }}" alt="Logo"
                     class="w-10 h-10 rounded-xl object-cover bg-white p-0.5 shrink-0 ring-2 ring-white/25">
            @else
                <x-application-logo class="w-10 h-10 shrink-0 shadow-md" />
            @endif
            <div class="min-w-0">
                <p class="text-sm font-extrabold tracking-tight text-white truncate">E-ABSENSI</p>
                <p class="text-[11px] font-medium text-white/65 truncate">{{ $sekolah->nama_sekolah ?? 'SMKN 1 Tilatang Kamang' }}</p>
            </div>
        </a>

        <button @click="sidebarOpen = false" class="lg:hidden text-white/70 hover:text-white p-1.5 rounded-lg hover:bg-white/10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6">
        {{-- Utama --}}
        <div>
            <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-white/45">Utama</p>
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}" class="{{ $navLinkClass(request()->routeIs('dashboard')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>

        {{-- Kehadiran --}}
        <div>
            <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-white/45">Kehadiran &amp; Laporan</p>
            <div class="space-y-1">
                <a href="{{ route('kehadiran.index') }}" class="{{ $navLinkClass(request()->routeIs('kehadiran.index')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span>Absensi Harian</span>
                </a>

                <a href="{{ route('kehadiran.scan') }}" class="{{ $navLinkClass(request()->routeIs('kehadiran.scan')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2M21 17v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10" />
                    </svg>
                    <span>Scan QR Code</span>
                </a>

                <a href="{{ route('kehadiran.rekap') }}" class="{{ $navLinkClass(request()->routeIs('kehadiran.rekap')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>Rekapitulasi Absensi</span>
                </a>

                <a href="{{ route('kehadiran.laporan') }}" class="{{ $navLinkClass(request()->routeIs('kehadiran.laporan')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Laporan &amp; Cetak PDF</span>
                </a>
            </div>
        </div>

        {{-- Master Data --}}
        <div>
            <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-white/45">Master Data</p>
            <div class="space-y-1">
                <a href="{{ route('siswa.index') }}" class="{{ $navLinkClass(request()->routeIs('siswa.index', 'siswa.create', 'siswa.edit', 'siswa.show', 'siswa.kartu')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Data Siswa</span>
                </a>

                <a href="{{ route('siswa.kartu-massal') }}" class="{{ $navLinkClass(request()->routeIs('siswa.kartu-massal')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                    </svg>
                    <span>Kartu QR Pelajar</span>
                </a>

                <a href="{{ route('kelas.index') }}" class="{{ $navLinkClass(request()->routeIs('kelas.*')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span>Data Kelas</span>
                </a>
            </div>
        </div>

        {{-- Sistem & Pengembang --}}
        <div>
            <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-white/45">Sistem</p>
            <div class="space-y-1">
                <a href="{{ route('pengaturan.edit') }}" class="{{ $navLinkClass(request()->routeIs('pengaturan.*')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Pengaturan Sekolah</span>
                </a>

                <a href="{{ route('developer.tema') }}" class="{{ $navLinkClass(request()->routeIs('developer.tema')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                    </svg>
                    <span>Tema &amp; Warna</span>
                </a>

                <a href="{{ route('developer.index') }}" class="{{ $navLinkClass(request()->routeIs('developer.index')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                    <span class="flex-1">Opsi Pengembang</span>
                    @if($sekolah->mode_pengembang ?? true)
                        <span class="px-1.5 py-0.5 rounded bg-white/15 text-[10px] font-extrabold tracking-wider">DEV</span>
                    @endif
                </a>

                <a href="{{ route('profile.edit') }}" class="{{ $navLinkClass(request()->routeIs('profile.*')) }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Profil Akun</span>
                </a>
            </div>
        </div>
    </nav>

    {{-- Bottom Quick Action Card --}}
    <div class="p-4 border-t border-white/10">
        <div class="p-3.5 rounded-2xl bg-white/5 border border-white/15 backdrop-blur-sm">
            <div class="flex items-center justify-between text-xs mb-2.5">
                <span class="text-white/75 font-medium">Batas Jam Masuk</span>
                <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-white font-bold tabular-nums">
                    {{ substr($sekolah->jam_masuk_batas ?? '07:30:00', 0, 5) }} WIB
                </span>
            </div>
            <a href="{{ route('kehadiran.scan') }}"
               class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl theme-gradient hover:opacity-95 text-white text-xs font-bold shadow-md transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                <span>Mulai Scan QR</span>
            </a>
        </div>
    </div>
</aside>
