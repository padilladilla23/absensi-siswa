<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">Kartu Pelajar QR Code</h1>
    </x-slot>

    {{-- Toolbar (tidak ikut dicetak) --}}
    <div class="no-print bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Cetak Kartu QR Pelajar</h2>
            <p class="text-xs text-slate-500 mt-0.5">Gunakan kartu ini untuk absensi cepat melalui menu Scan QR Code.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @isset($kelasList)
                <form action="{{ route('siswa.kartu-massal') }}" method="GET" class="flex items-center gap-2">
                    <select name="kelas_id" onchange="this.form.submit()"
                            class="rounded-xl border-slate-300 text-xs font-semibold px-3.5 py-2 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Kelas</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endisset

            <button onclick="window.print()" type="button"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>

            <a href="{{ route('siswa.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                Kembali
            </a>
        </div>
    </div>

    {{-- Grid Kartu Pelajar --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 print:grid-cols-2 print:gap-4">
        @forelse($siswas as $s)
            <div class="break-inside-avoid rounded-2xl overflow-hidden border border-slate-300 bg-white shadow-md print:shadow-none">
                {{-- Header Kartu --}}
                <div class="bg-gradient-to-r from-slate-900 via-blue-900 to-indigo-800 px-5 py-3.5 text-white flex items-center gap-3">
                    @if(!empty($sekolah->logo))
                        <img src="{{ asset('storage/' . $sekolah->logo) }}" alt="Logo" class="w-9 h-9 rounded-lg object-cover bg-white p-0.5">
                    @else
                        <x-application-logo class="w-9 h-9" />
                    @endif
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-blue-200">Kartu Pelajar Digital</p>
                        <p class="text-sm font-extrabold truncate">{{ $sekolah->nama_sekolah ?? 'SMKN 1 Tilatang Kamang' }}</p>
                    </div>
                </div>

                {{-- Body Kartu --}}
                <div class="p-5 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        @if($s->foto)
                            <img src="{{ asset('storage/' . $s->foto) }}" alt="{{ $s->nama_siswa }}"
                                 class="w-16 h-20 rounded-xl object-cover border border-slate-200 shrink-0">
                        @else
                            <div class="w-16 h-20 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 font-extrabold text-xl flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($s->nama_siswa, 0, 1)) }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <p class="text-sm font-extrabold text-slate-900 truncate">{{ $s->nama_siswa }}</p>
                            <p class="text-xs font-mono font-bold text-blue-700 mt-0.5">NIS: {{ $s->nis }}</p>
                            <p class="text-xs text-slate-600 mt-1">Kelas: <strong class="text-slate-800">{{ $s->kelas->nama_kelas ?? '-' }}</strong></p>
                            <p class="text-[11px] text-slate-400 mt-0.5">{{ $s->jenis_kelamin }}</p>
                        </div>
                    </div>

                    <div class="shrink-0 text-center">
                        <canvas class="qr-card-canvas rounded-lg border border-slate-200 p-1 bg-white" data-nis="{{ $s->nis }}"></canvas>
                        <p class="text-[9px] font-bold text-slate-400 mt-1">SCAN ABSENSI</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-2 bg-white rounded-2xl p-10 text-center text-slate-500 border border-slate-200">
                Belum ada data siswa untuk dicetak kartunya.
            </div>
        @endforelse
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.QRCode) return;
            document.querySelectorAll('.qr-card-canvas').forEach(function (canvas) {
                window.QRCode.toCanvas(canvas, canvas.dataset.nis, {
                    width: 96,
                    margin: 1,
                    color: { dark: '#0f172a', light: '#ffffff' }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
