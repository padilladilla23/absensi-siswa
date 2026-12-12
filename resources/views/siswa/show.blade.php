<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">Detail Data Siswa</h1>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Profil & QR Card --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 text-center">
                @if($siswa->foto)
                    <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama_siswa }}"
                         class="w-28 h-28 rounded-full object-cover mx-auto border-4 border-blue-50 shadow-md">
                @else
                    <div class="w-28 h-28 rounded-full bg-gradient-to-br from-blue-600 to-indigo-600 text-white text-3xl font-extrabold flex items-center justify-center mx-auto shadow-md">
                        {{ strtoupper(substr($siswa->nama_siswa, 0, 1)) }}
                    </div>
                @endif

                <h2 class="mt-4 text-xl font-extrabold text-slate-900">{{ $siswa->nama_siswa }}</h2>
                <p class="text-xs font-mono text-slate-500 mt-1">NIS: {{ $siswa->nis }}</p>
                <span class="inline-block mt-2.5 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold">
                    {{ $siswa->kelas->nama_kelas ?? '-' }}
                </span>

                <div class="mt-6 pt-5 border-t border-slate-100">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">QR Code Absensi</p>
                    <div class="inline-block p-3 rounded-2xl bg-slate-50 border border-slate-200">
                        <canvas id="student-qr" class="mx-auto"></canvas>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-2">Pindai QR ini pada menu Scan QR Code</p>

                    <div class="mt-4 flex flex-col gap-2">
                        <a href="{{ route('siswa.kartu', $siswa->id) }}"
                           class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                            Cetak Kartu Pelajar QR
                        </a>
                        <a href="{{ route('siswa.edit', $siswa->id) }}"
                           class="w-full py-2.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold transition">
                            Edit Data Siswa
                        </a>
                        <a href="{{ route('siswa.index') }}"
                           class="w-full py-2.5 px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Informasi & Riwayat Kehadiran --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h3 class="text-base font-extrabold text-slate-900 mb-4">Informasi Lengkap Siswa</h3>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="font-semibold text-slate-500">Nomor Induk Siswa</dt>
                        <dd class="col-span-2 font-mono font-bold text-slate-900">{{ $siswa->nis }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="font-semibold text-slate-500">Nama Lengkap</dt>
                        <dd class="col-span-2 font-bold text-slate-900">{{ $siswa->nama_siswa }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="font-semibold text-slate-500">Jenis Kelamin</dt>
                        <dd class="col-span-2 text-slate-800">{{ $siswa->jenis_kelamin }}</dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="font-semibold text-slate-500">Kelas / Wali Kelas</dt>
                        <dd class="col-span-2 text-slate-800">
                            {{ $siswa->kelas->nama_kelas ?? '-' }}
                            @if($siswa->kelas?->wali_kelas)
                                <span class="text-slate-500">({{ $siswa->kelas->wali_kelas }})</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3 grid grid-cols-3 gap-4">
                        <dt class="font-semibold text-slate-500">Alamat</dt>
                        <dd class="col-span-2 text-slate-800">{{ $siswa->alamat ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Statistik Kehadiran Siswa --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 text-center">
                    <p class="text-xs font-bold text-emerald-700">Hadir</p>
                    <p class="text-2xl font-extrabold text-emerald-800 mt-1 tabular-nums">{{ $rekap['Hadir'] ?? 0 }}</p>
                </div>
                <div class="bg-sky-50 border border-sky-200 rounded-2xl p-4 text-center">
                    <p class="text-xs font-bold text-sky-700">Sakit</p>
                    <p class="text-2xl font-extrabold text-sky-800 mt-1 tabular-nums">{{ $rekap['Sakit'] ?? 0 }}</p>
                </div>
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-center">
                    <p class="text-xs font-bold text-amber-700">Izin</p>
                    <p class="text-2xl font-extrabold text-amber-800 mt-1 tabular-nums">{{ $rekap['Izin'] ?? 0 }}</p>
                </div>
                <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-center">
                    <p class="text-xs font-bold text-rose-700">Alpa</p>
                    <p class="text-2xl font-extrabold text-rose-800 mt-1 tabular-nums">{{ $rekap['Alpa'] ?? 0 }}</p>
                </div>
            </div>

            {{-- Riwayat Kehadiran Terakhir --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h3 class="text-base font-extrabold text-slate-900 mb-4">Riwayat Kehadiran Terakhir</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-2.5 pr-3">Tanggal</th>
                                <th class="py-2.5 px-3">Jam Masuk</th>
                                <th class="py-2.5 px-3">Status</th>
                                <th class="py-2.5 pl-3">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($riwayatKehadiran as $item)
                                @php
                                    $pill = match($item->status) {
                                        'Hadir' => 'bg-emerald-50 text-emerald-700',
                                        'Sakit' => 'bg-sky-50 text-sky-700',
                                        'Izin' => 'bg-amber-50 text-amber-700',
                                        default => 'bg-rose-50 text-rose-700',
                                    };
                                @endphp
                                <tr>
                                    <td class="py-2.5 pr-3 font-medium text-slate-800">{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="py-2.5 px-3 font-mono text-xs text-slate-600">{{ $item->jam_masuk ? substr($item->jam_masuk, 0, 5) . ' WIB' : '-' }}</td>
                                    <td class="py-2.5 px-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $pill }}">{{ $item->status }}</span>
                                    </td>
                                    <td class="py-2.5 pl-3 text-xs text-slate-500">{{ $item->keterangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-400">Belum ada riwayat kehadiran tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('student-qr');
            if (canvas && window.QRCode) {
                window.QRCode.toCanvas(canvas, @json($siswa->nis), {
                    width: 170,
                    margin: 1,
                    color: { dark: '#0f172a', light: '#ffffff' }
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
