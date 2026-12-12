<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-extrabold text-slate-900">Studio Tema &amp; Warna</h1>
            <span class="px-2.5 py-0.5 rounded-full theme-soft-badge text-[11px] font-bold">
                {{ ($pengaturan->mode_tampilan ?? 'light') === 'dark' ? 'Mode Gelap' : 'Mode Terang' }}
            </span>
        </div>
    </x-slot>

    @php
        $currentMode = $pengaturan->mode_tampilan ?? 'light';
        $currentThemeKey = $pengaturan->tema_warna ?? 'sakura_pink';
        $customHex = $pengaturan->warna_kustom ?: '#ec4899';
    @endphp

    <div class="space-y-6" x-data="{ customColor: '{{ $customHex }}', selectedTheme: '{{ $currentThemeKey }}' }">
        {{-- Hero Preview --}}
        <div class="relative overflow-hidden rounded-3xl theme-gradient p-6 sm:p-8 text-white shadow-xl">
            <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-white/15 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-xs font-bold mb-3">
                        Kustomisasi Visual Website
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold">Pilih Tema Warna &amp; Mode Gelap / Terang</h2>
                    <p class="mt-1.5 text-sm text-white/90">
                        Sesuaikan suasana tampilan aplikasi sekolah dengan 8 palet pilihan, warna kustom pribadi, serta tombol mode gelap atau terang yang nyaman di mata.
                    </p>
                </div>

                {{-- Toggle Mode Gelap / Terang Cepat --}}
                <form action="{{ route('developer.toggle-mode') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit"
                            class="btn-hero-white inline-flex items-center gap-2.5 px-5 py-3 rounded-2xl bg-white text-slate-900 font-extrabold text-sm shadow-lg hover:scale-[1.02] transition">
                        @if($currentMode === 'dark')
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Aktifkan Mode Terang</span>
                        @else
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            <span>Aktifkan Mode Gelap</span>
                        @endif
                    </button>
                </form>
            </div>
        </div>

        {{-- Pilihan Mode Tampilan (Terang vs Gelap) --}}
        <div class="bg-white rounded-2xl border theme-card-border shadow-sm p-6">
            <h3 class="text-base font-extrabold text-slate-900">Mode Tampilan (Gelap / Terang)</h3>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Pilih kenyamanan tampilan untuk kondisi pencahayaan ruang kerja Anda.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <form action="{{ route('developer.toggle-mode') }}" method="POST">
                    @csrf
                    <input type="hidden" name="mode_tampilan" value="light">
                    <button type="submit"
                            class="w-full text-left p-5 rounded-2xl border-2 transition flex items-center justify-between gap-4 {{ $currentMode === 'light' ? 'border-pink-500 bg-pink-50/40 shadow-md' : 'border-slate-200 hover:border-slate-300' }}">
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-extrabold text-slate-900">Mode Terang (Light)</p>
                                <p class="text-xs text-slate-500 mt-0.5">Cerah, lembut, dan bersih untuk penggunaan siang hari.</p>
                            </div>
                        </div>
                        @if($currentMode === 'light')
                            <span class="px-2.5 py-1 rounded-full theme-soft-badge text-[10px] font-extrabold shrink-0">AKTIF</span>
                        @endif
                    </button>
                </form>

                <form action="{{ route('developer.toggle-mode') }}" method="POST">
                    @csrf
                    <input type="hidden" name="mode_tampilan" value="dark">
                    <button type="submit"
                            class="w-full text-left p-5 rounded-2xl border-2 transition flex items-center justify-between gap-4 {{ $currentMode === 'dark' ? 'border-pink-500 shadow-md' : 'border-slate-200 hover:border-slate-300' }}">
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-slate-900 text-pink-300 flex items-center justify-center shrink-0 border border-slate-700">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-extrabold text-slate-900">Mode Gelap (Dark)</p>
                                <p class="text-xs text-slate-500 mt-0.5">Kontras tinggi yang teduh, nyaman untuk mata &amp; ruangan redup.</p>
                            </div>
                        </div>
                        @if($currentMode === 'dark')
                            <span class="px-2.5 py-1 rounded-full theme-soft-badge text-[10px] font-extrabold shrink-0">AKTIF</span>
                        @endif
                    </button>
                </form>
            </div>
        </div>

        {{-- Galeri Tema Warna + Warna Kustom --}}
        <form action="{{ route('developer.switch-theme') }}" method="POST" class="bg-white rounded-2xl border theme-card-border shadow-sm p-6 space-y-6">
            @csrf

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Koleksi Palet Tema Warna</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih salah satu tema favorit atau buat warna kustom Anda sendiri.</p>
                </div>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl theme-gradient hover:opacity-95 text-white text-xs font-extrabold shadow-md transition">
                    Terapkan Tema Terpilih
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($themes as $key => $theme)
                    <label class="cursor-pointer block" @click="selectedTheme = '{{ $key }}'">
                        <input type="radio" name="tema_warna" value="{{ $key }}" class="peer sr-only"
                               x-model="selectedTheme">
                        <div class="h-full p-4 rounded-2xl border-2 border-slate-200 hover:border-slate-300 peer-checked:border-pink-500 peer-checked:shadow-lg transition flex flex-col justify-between">
                            <div>
                                {{-- Mini gradient preview bar --}}
                                <div class="h-12 rounded-xl mb-3 shadow-inner flex items-end p-2"
                                     style="background: linear-gradient(135deg, {{ $theme['swatch'][0] }}, {{ $theme['swatch'][1] }}, {{ $theme['swatch'][2] }})">
                                    <div class="flex gap-1">
                                        @foreach($theme['swatch'] as $hex)
                                            <span class="w-3.5 h-3.5 rounded-full border border-white/80" style="background: {{ $hex }}"></span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-sm font-extrabold text-slate-900">{{ $theme['name'] }}</p>
                                    <span x-show="selectedTheme === '{{ $key }}'" class="px-2 py-0.5 rounded-full theme-soft-badge text-[10px] font-extrabold">AKTIF</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $theme['desc'] }}</p>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>

            {{-- Kartu Warna Kustom --}}
            <div class="pt-4 border-t border-slate-100">
                <label class="cursor-pointer block" @click="selectedTheme = 'custom'">
                    <input type="radio" name="tema_warna" value="custom" class="peer sr-only" x-model="selectedTheme">
                    <div class="p-5 rounded-2xl border-2 border-slate-200 peer-checked:border-pink-500 peer-checked:shadow-md transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <input type="color" name="warna_kustom" x-model="customColor"
                                   @input="selectedTheme = 'custom'"
                                   class="w-14 h-14 rounded-2xl border-0 p-1 bg-transparent cursor-pointer shrink-0">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-extrabold text-slate-900">Warna Kustom Bebas (Color Picker)</p>
                                    <span x-show="selectedTheme === 'custom'" class="px-2 py-0.5 rounded-full theme-soft-badge text-[10px] font-extrabold">DIPILIH</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">Klik kotak warna di samping untuk memilih warna pilihan Anda sendiri (<span class="font-mono font-bold" x-text="customColor.toUpperCase()"></span>).</p>
                            </div>
                        </div>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl theme-gradient hover:opacity-95 text-white text-xs font-extrabold shadow-md shrink-0 transition">
                            Simpan Warna Kustom
                        </button>
                    </div>
                </label>
            </div>
        </form>
    </div>
</x-app-layout>
