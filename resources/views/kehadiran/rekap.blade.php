<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">Rekapitulasi Absensi</h1>
    </x-slot>

    <div class="space-y-6" x-data="{ tab: 'ringkasan' }">
        {{-- Filter & Export --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Rekap &amp; Riwayat Kehadiran</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Filter data kehadiran berdasarkan rentang tanggal, kelas, dan status.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('kehadiran.export-csv', $filters) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition">
                        <span>Ekspor CSV / Excel</span>
                    </a>
                    <a href="{{ route('kehadiran.laporan', $filters) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition">
                        <span>Cetak Laporan PDF</span>
                    </a>
                </div>
            </div>

            <form action="{{ route('kehadiran.rekap') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Dari Tanggal</label>
                    <input type="date" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] }}"
                           class="w-full rounded-xl border-slate-300 text-xs px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Sampai Tanggal</label>
                    <input type="date" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] }}"
                           class="w-full rounded-xl border-slate-300 text-xs px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Kelas</label>
                    <select name="kelas_id" class="w-full rounded-xl border-slate-300 text-xs px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Kelas</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ $filters['kelas_id'] == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Status</label>
                    <select name="status" class="w-full rounded-xl border-slate-300 text-xs px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        @foreach(['Hadir', 'Sakit', 'Izin', 'Alpa'] as $st)
                            <option value="{{ $st }}" {{ $filters['status'] === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Cari Siswa</label>
                    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="NIS / Nama..."
                           class="w-full rounded-xl border-slate-300 text-xs px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="lg:col-span-2 flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                        Terapkan
                    </button>
                    <a href="{{ route('kehadiran.rekap') }}" class="py-2 px-3 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Summary KPI --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-emerald-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-emerald-700">Total Hadir</p>
                <p class="mt-1 text-3xl font-extrabold text-emerald-700 tabular-nums">{{ $ringkasan['Hadir'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-sky-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-sky-700">Total Sakit</p>
                <p class="mt-1 text-3xl font-extrabold text-sky-700 tabular-nums">{{ $ringkasan['Sakit'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-amber-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-amber-700">Total Izin</p>
                <p class="mt-1 text-3xl font-extrabold text-amber-700 tabular-nums">{{ $ringkasan['Izin'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-rose-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-rose-700">Total Alpa</p>
                <p class="mt-1 text-3xl font-extrabold text-rose-700 tabular-nums">{{ $ringkasan['Alpa'] }}</p>
            </div>
        </div>

        {{-- Tab Switcher --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <div class="flex items-center gap-2 border-b border-slate-200 pb-4 mb-5">
                <button type="button" @click="tab = 'ringkasan'"
                        :class="tab === 'ringkasan' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Rekapitulasi Per Siswa
                </button>
                <button type="button" @click="tab = 'detail'"
                        :class="tab === 'detail' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Riwayat Harian ({{ $kehadirans->total() }})
                </button>
            </div>

            {{-- Tab 1: Rekap Per Siswa --}}
            <div x-show="tab === 'ringkasan'" class="overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4 text-center w-12">No</th>
                            <th class="py-3.5 px-4">NIS</th>
                            <th class="py-3.5 px-4">Nama Siswa</th>
                            <th class="py-3.5 px-4">Kelas</th>
                            <th class="py-3.5 px-4 text-center text-emerald-700">Hadir</th>
                            <th class="py-3.5 px-4 text-center text-sky-700">Sakit</th>
                            <th class="py-3.5 px-4 text-center text-amber-700">Izin</th>
                            <th class="py-3.5 px-4 text-center text-rose-700">Alpa</th>
                            <th class="py-3.5 px-4 text-center">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($rekapSiswa as $row)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-center text-slate-500 tabular-nums">{{ $loop->iteration }}</td>
                                <td class="py-3 px-4 font-mono text-xs text-slate-600">{{ $row['siswa']->nis }}</td>
                                <td class="py-3 px-4 font-bold text-slate-900">{{ $row['siswa']->nama_siswa }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold">
                                        {{ $row['siswa']->kelas->nama_kelas ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center font-bold text-emerald-600 tabular-nums">{{ $row['Hadir'] }}</td>
                                <td class="py-3 px-4 text-center font-bold text-sky-600 tabular-nums">{{ $row['Sakit'] }}</td>
                                <td class="py-3 px-4 text-center font-bold text-amber-600 tabular-nums">{{ $row['Izin'] }}</td>
                                <td class="py-3 px-4 text-center font-bold text-rose-600 tabular-nums">{{ $row['Alpa'] }}</td>
                                <td class="py-3 px-4 text-center">
                                    <div class="inline-flex items-center gap-2">
                                        <div class="w-16 h-2 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $row['persen'] }}%"></div>
                                        </div>
                                        <span class="text-xs font-extrabold text-slate-700 tabular-nums">{{ $row['persen'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-10 text-center text-slate-500">Tidak ada data siswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tab 2: Log Detail Kehadiran --}}
            <div x-show="tab === 'detail'" style="display: none;">
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-left border-collapse min-w-[900px]">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-4">Tanggal</th>
                                <th class="py-3.5 px-4">Siswa</th>
                                <th class="py-3.5 px-4">Kelas</th>
                                <th class="py-3.5 px-4">Jam Masuk</th>
                                <th class="py-3.5 px-4">Ubah Status</th>
                                <th class="py-3.5 px-4 text-center">Hapus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($kehadirans as $log)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3 px-4 text-xs font-semibold text-slate-700">
                                        {{ \Carbon\Carbon::parse($log->tanggal)->locale('id')->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <p class="font-bold text-slate-900">{{ $log->siswa->nama_siswa ?? '-' }}</p>
                                        <p class="text-xs font-mono text-slate-400">NIS: {{ $log->siswa->nis ?? '-' }}</p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold">
                                            {{ $log->siswa->kelas->nama_kelas ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs text-slate-600">
                                        {{ $log->jam_masuk ? substr($log->jam_masuk, 0, 5) . ' WIB' : '-' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <form action="{{ route('kehadiran.update', $log->id) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="rounded-lg border-slate-300 text-xs py-1.5 px-2">
                                                @foreach(['Hadir', 'Sakit', 'Izin', 'Alpa'] as $st)
                                                    <option value="{{ $st }}" {{ $log->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="keterangan" value="{{ $log->keterangan }}" placeholder="Keterangan"
                                                   class="rounded-lg border-slate-300 text-xs py-1.5 px-2 w-36">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <form action="{{ route('kehadiran.destroy', $log->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus catatan kehadiran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-slate-500">Belum ada catatan kehadiran pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $kehadirans->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
