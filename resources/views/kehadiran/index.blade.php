<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">Absensi Harian Siswa</h1>
    </x-slot>

    <div class="space-y-6">
        {{-- Filter Tanggal & Kelas --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Input Kehadiran Harian</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Pilih tanggal dan kelas untuk mencatat atau memperbarui absensi siswa.</p>
                </div>

                <form action="{{ route('kehadiran.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <div>
                        <input type="date" name="tanggal" value="{{ $tanggal }}"
                               class="rounded-xl border-slate-300 text-sm px-3.5 py-2 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <select name="kelas_id"
                                class="rounded-xl border-slate-300 text-sm px-3.5 py-2 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                        Tampilkan
                    </button>
                    <a href="{{ route('kehadiran.scan') }}"
                       class="px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition">
                        Mode Scan QR &rarr;
                    </a>
                </form>
            </div>
        </div>

        {{-- Form Absensi Massal --}}
        <form action="{{ route('kehadiran.store-batch') }}" method="POST" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
            <input type="hidden" name="kelas_id" value="{{ $kelasId }}">

            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div class="flex items-center gap-2 text-sm">
                    <span class="font-bold text-slate-800">Tanggal:</span>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-bold text-xs">
                        {{ \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                    <span class="text-slate-400">&bull;</span>
                    <span class="text-slate-600 font-semibold">{{ $siswas->count() }} siswa</span>
                </div>

                @if($siswas->isNotEmpty())
                    <button type="button" id="btn-mark-all-hadir"
                            class="px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition">
                        Tandai Semua Hadir
                    </button>
                @endif
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full text-left border-collapse min-w-[850px]">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4 text-center w-12">No</th>
                            <th class="py-3.5 px-4">Siswa</th>
                            <th class="py-3.5 px-4">Kelas</th>
                            <th class="py-3.5 px-4 text-center">Status Kehadiran</th>
                            <th class="py-3.5 px-4 w-36">Jam Masuk</th>
                            <th class="py-3.5 px-4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($siswas as $siswa)
                            @php
                                $existing = $kehadiranMap->get($siswa->id);
                                $currentStatus = old("absensi.{$siswa->id}.status", $existing->status ?? 'Hadir');
                                $currentJam = old("absensi.{$siswa->id}.jam_masuk", $existing?->jam_masuk ? substr($existing->jam_masuk, 0, 5) : now()->format('H:i'));
                                $currentKet = old("absensi.{$siswa->id}.keterangan", $existing->keterangan ?? '');
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 text-center text-slate-500 tabular-nums">{{ $loop->iteration }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        @if($siswa->foto)
                                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="" class="w-9 h-9 rounded-full object-cover border border-slate-200">
                                        @else
                                            <div class="w-9 h-9 rounded-full bg-blue-50 text-blue-700 font-bold text-xs flex items-center justify-center">
                                                {{ strtoupper(substr($siswa->nama_siswa, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $siswa->nama_siswa }}</p>
                                            <p class="text-xs font-mono text-slate-400">NIS: {{ $siswa->nis }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold">
                                        {{ $siswa->kelas->nama_kelas ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        @php
                                            $statusStyles = [
                                                'Hadir' => 'peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600',
                                                'Sakit' => 'peer-checked:bg-sky-600 peer-checked:text-white peer-checked:border-sky-600',
                                                'Izin' => 'peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500',
                                                'Alpa' => 'peer-checked:bg-rose-600 peer-checked:text-white peer-checked:border-rose-600',
                                            ];
                                        @endphp
                                        @foreach($statusStyles as $st => $checkedCls)
                                            <label class="cursor-pointer">
                                                <input type="radio"
                                                       name="absensi[{{ $siswa->id }}][status]"
                                                       value="{{ $st }}"
                                                       class="peer sr-only status-radio-{{ $st }}"
                                                       {{ $currentStatus === $st ? 'checked' : '' }}>
                                                <span class="inline-block px-3 py-1.5 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 {{ $checkedCls }} transition">
                                                    {{ $st }}
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <input type="time"
                                           name="absensi[{{ $siswa->id }}][jam_masuk]"
                                           value="{{ $currentJam }}"
                                           class="w-full rounded-xl border-slate-300 text-xs px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                                </td>
                                <td class="py-3.5 px-4">
                                    <input type="text"
                                           name="absensi[{{ $siswa->id }}][keterangan]"
                                           value="{{ $currentKet }}"
                                           placeholder="Opsional..."
                                           class="w-full rounded-xl border-slate-300 text-xs px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-500">
                                    Tidak ada data siswa pada kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($siswas->isNotEmpty())
                <div class="mt-6 flex items-center justify-end gap-3">
                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-bold shadow-lg shadow-blue-600/20 transition">
                        Simpan Absensi Hari Ini
                    </button>
                </div>
            @endif
        </form>
    </div>

    @push('scripts')
    <script>
        document.getElementById('btn-mark-all-hadir')?.addEventListener('click', function () {
            document.querySelectorAll('.status-radio-Hadir').forEach(function (radio) {
                radio.checked = true;
            });
        });
    </script>
    @endpush
</x-app-layout>
