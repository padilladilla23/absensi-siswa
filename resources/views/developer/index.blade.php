<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2.5">
            <h1 class="text-lg font-extrabold text-slate-900">Opsi Pengembang &amp; Tema</h1>
            <span class="px-2.5 py-0.5 rounded-full theme-soft-badge text-[11px] font-extrabold tracking-wider">DEV TOOLS</span>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Banner Info --}}
        <div class="relative overflow-hidden rounded-3xl theme-gradient p-6 sm:p-8 text-white shadow-xl">
            <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-white/15 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-xs font-bold mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        Panel Pengembang &amp; Kustomisasi Tampilan
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold">Kontrol Sistem, Tema Warna &amp; Data Uji</h2>
                    <p class="mt-1.5 text-sm text-white/85 max-w-2xl">
                        Ubah palet warna tampilan website secara langsung, pantau status server &amp; database, bersihkan cache Laravel, kelola log error, dan buat data absensi demo untuk pengujian.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5 shrink-0">
                    <form action="{{ route('developer.clear-cache') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="optimize">
                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl bg-white text-slate-900 hover:bg-slate-100 text-xs font-extrabold shadow-md transition">
                            Bersihkan Semua Cache
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Form Tema Warna & Konfigurasi Pengembang --}}
        <form action="{{ route('developer.update-config') }}" method="POST" class="bg-white rounded-2xl border theme-card-border shadow-sm p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Palet Tema &amp; Mode Tampilan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih kombinasi warna dan mode gelap/terang untuk seluruh halaman website.</p>
                </div>
                <a href="{{ route('developer.tema') }}" class="text-xs font-bold theme-accent-text hover:underline">
                    Buka Studio Tema &amp; Warna Kustom &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                @foreach($themes as $key => $theme)
                    @php $selected = ($pengaturan->tema_warna ?? 'sakura_pink') === $key; @endphp
                    <label class="cursor-pointer block">
                        <input type="radio" name="tema_warna" value="{{ $key }}" class="peer sr-only" {{ $selected ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-2xl border-2 border-slate-200 bg-white hover:border-slate-300 peer-checked:border-pink-500 peer-checked:shadow-md transition">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <div class="flex items-center gap-1.5">
                                    @foreach($theme['swatch'] as $hex)
                                        <span class="w-5 h-5 rounded-lg shadow-sm ring-2 ring-white" style="background: {{ $hex }}"></span>
                                    @endforeach
                                </div>
                                @if($selected)
                                    <span class="px-2 py-0.5 rounded-full theme-soft-badge text-[10px] font-extrabold">AKTIF</span>
                                @endif
                            </div>
                            <p class="text-sm font-extrabold text-slate-900">{{ $theme['name'] }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">{{ $theme['desc'] }}</p>
                        </div>
                    </label>
                @endforeach
            </div>

            {{-- Mode Tampilan (Gelap / Terang) & Warna Kustom --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Mode Tampilan</p>
                    <div class="flex gap-3">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="mode_tampilan" value="light" class="peer sr-only" {{ ($pengaturan->mode_tampilan ?? 'light') === 'light' ? 'checked' : '' }}>
                            <span class="block text-center py-2.5 px-3 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 peer-checked:border-pink-500 peer-checked:text-pink-600 transition">
                                Mode Terang
                            </span>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="mode_tampilan" value="dark" class="peer sr-only" {{ ($pengaturan->mode_tampilan ?? 'light') === 'dark' ? 'checked' : '' }}>
                            <span class="block text-center py-2.5 px-3 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 peer-checked:border-pink-500 peer-checked:text-pink-600 transition">
                                Mode Gelap
                            </span>
                        </label>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Warna Kustom (Opsional)</p>
                        <p class="text-xs text-slate-500 mt-1">Pilih opsi "Warna Kustom" di Studio Tema untuk memakai warna ini.</p>
                    </div>
                    <input type="color" name="warna_kustom" value="{{ $pengaturan->warna_kustom ?: '#ec4899' }}"
                           class="w-12 h-12 rounded-xl border-0 p-1 bg-transparent cursor-pointer shrink-0">
                </div>
            </div>

            {{-- Opsi Tambahan --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                <label class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/70 cursor-pointer">
                    <input type="checkbox" name="mode_pengembang" value="1"
                           {{ ($pengaturan->mode_pengembang ?? true) ? 'checked' : '' }}
                           class="mt-0.5 rounded border-slate-300 text-pink-600 focus:ring-pink-500">
                    <div>
                        <p class="text-sm font-bold text-slate-900">Aktifkan Lencana Mode Pengembang (DEV)</p>
                        <p class="text-xs text-slate-500 mt-0.5">Menampilkan badge DEV di sidebar serta kartu status pengembang di dashboard.</p>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/70 cursor-pointer">
                    <input type="checkbox" name="tampilkan_jam_realtime" value="1"
                           {{ ($pengaturan->tampilkan_jam_realtime ?? true) ? 'checked' : '' }}
                           class="mt-0.5 rounded border-slate-300 text-pink-600 focus:ring-pink-500">
                    <div>
                        <p class="text-sm font-bold text-slate-900">Tampilkan Widget Jam Real-Time</p>
                        <p class="text-xs text-slate-500 mt-0.5">Menampilkan jam digital langsung pada hero banner halaman Dashboard.</p>
                    </div>
                </label>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Catatan Pengembang / Pengumuman Internal</label>
                <textarea name="catatan_pengembang" rows="2" placeholder="Contoh: Maintenance server rutin setiap Jumat pukul 17:00 WIB..."
                          class="w-full rounded-xl border-slate-300 text-sm px-4 py-2.5 focus:border-pink-500 focus:ring-pink-500">{{ old('catatan_pengembang', $pengaturan->catatan_pengembang) }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl theme-gradient hover:opacity-95 text-white text-sm font-bold shadow-md transition">
                    Simpan Tema &amp; Konfigurasi
                </button>
            </div>
        </form>

        {{-- Tools Cache, Data Demo & Diagnostik --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Maintenance & Cache Tools --}}
            <div class="lg:col-span-6 bg-white rounded-2xl border theme-card-border shadow-sm p-6 space-y-5">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Utilitas Cache &amp; Data Uji</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola cache Laravel dan buat data simulasi untuk menguji grafik serta laporan.</p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach(['view' => 'View Clear', 'route' => 'Route Clear', 'config' => 'Config Clear', 'cache' => 'App Cache'] as $act => $label)
                        <form action="{{ route('developer.clear-cache') }}" method="POST">
                            @csrf
                            <input type="hidden" name="action" value="{{ $act }}">
                            <button type="submit"
                                    class="w-full py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition">
                                {{ $label }}
                            </button>
                        </form>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-slate-100 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Generator &amp; Reset Data Absensi</p>
                    <div class="flex flex-wrap gap-3">
                        <form action="{{ route('developer.seed-attendance') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition">
                                + Generate Data Absensi Demo (7 Hari)
                            </button>
                        </form>

                        <form action="{{ route('developer.reset-attendance') }}" method="POST"
                              onsubmit="return confirm('Yakin ingin mengosongkan seluruh data riwayat kehadiran?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition">
                                Kosongkan Data Absensi
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Database Table Counts --}}
                <div class="pt-4 border-t border-slate-100">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Statistik Tabel Database</p>
                    <div class="grid grid-cols-3 gap-2.5">
                        @foreach($tableCounts as $tbl => $cnt)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                                <p class="text-[11px] font-mono text-slate-500">{{ $tbl }}</p>
                                <p class="text-lg font-extrabold text-slate-900 tabular-nums">{{ $cnt }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Info Lingkungan Server --}}
            <div class="lg:col-span-6 bg-white rounded-2xl border theme-card-border shadow-sm p-6">
                <h3 class="text-base font-extrabold text-slate-900 mb-4">Informasi Lingkungan &amp; Sistem</h3>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="py-2.5 flex items-center justify-between">
                        <dt class="text-slate-500 font-medium">Versi PHP / Laravel</dt>
                        <dd class="font-mono text-xs font-bold text-slate-900">PHP {{ $systemInfo['php_version'] }} &bull; Laravel {{ $systemInfo['laravel_version'] }}</dd>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <dt class="text-slate-500 font-medium">Environment / Debug</dt>
                        <dd class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-xs font-bold">{{ $systemInfo['app_env'] }}</span>
                            <span class="px-2 py-0.5 rounded text-xs font-bold {{ $systemInfo['app_debug'] ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                Debug: {{ $systemInfo['app_debug'] ? 'ON' : 'OFF' }}
                            </span>
                        </dd>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <dt class="text-slate-500 font-medium">Timezone Aplikasi</dt>
                        <dd class="font-mono text-xs font-bold text-slate-900">{{ $systemInfo['timezone'] }}</dd>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <dt class="text-slate-500 font-medium">Database</dt>
                        <dd class="font-mono text-xs font-bold text-slate-900">{{ $systemInfo['db_connection'] }} ({{ $systemInfo['db_database'] }})</dd>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <dt class="text-slate-500 font-medium">Sistem Operasi Server</dt>
                        <dd class="font-mono text-xs font-bold text-slate-900">{{ $systemInfo['server_os'] }}</dd>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <dt class="text-slate-500 font-medium">Storage Symlink</dt>
                        <dd>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $systemInfo['storage_link'] ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $systemInfo['storage_link'] ? 'Terhubung' : 'Belum Terhubung' }}
                            </span>
                        </dd>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <dt class="text-slate-500 font-medium">Vite Production Build</dt>
                        <dd>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $systemInfo['vite_build'] ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $systemInfo['vite_build'] ? 'Tersedia' : 'Belum Di-build' }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Log Viewer --}}
        <div class="bg-white rounded-2xl border theme-card-border shadow-sm p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Log Aplikasi Terbaru (`storage/logs/laravel.log`)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Menampilkan hingga 80 baris log terakhir &bull; Ukuran file: <strong>{{ $logSize }}</strong></p>
                </div>

                <form action="{{ route('developer.clear-log') }}" method="POST"
                      onsubmit="return confirm('Kosongkan isi file laravel.log?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition">
                        Bersihkan Log
                    </button>
                </form>
            </div>

            <div class="rounded-2xl bg-slate-950 text-slate-200 p-4 font-mono text-[11px] leading-relaxed max-h-80 overflow-y-auto">
                @forelse($logLines as $line)
                    <div class="py-0.5 border-b border-slate-900/60 break-all {{ str_contains($line, 'ERROR') ? 'text-rose-400' : '' }}">{{ $line }}</div>
                @empty
                    <p class="text-slate-500 text-center py-6">Tidak ada catatan log saat ini (laravel.log bersih).</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
