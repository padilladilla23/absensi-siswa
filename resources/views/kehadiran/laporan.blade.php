<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">Laporan Resmi Kehadiran</h1>
    </x-slot>

    {{-- Toolbar Filter & Print (tidak ikut tercetak) --}}
    <div class="no-print bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <form action="{{ route('kehadiran.laporan') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <input type="date" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] }}"
                       class="rounded-xl border-slate-300 text-xs px-3 py-2">
                <span class="text-xs text-slate-400 font-bold">s/d</span>
                <input type="date" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] }}"
                       class="rounded-xl border-slate-300 text-xs px-3 py-2">
                <select name="kelas_id" class="rounded-xl border-slate-300 text-xs px-3 py-2">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ $filters['kelas_id'] == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    Filter Laporan
                </button>
            </form>

            <div class="flex items-center gap-2.5">
                <button onclick="window.print()" type="button"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z" />
                    </svg>
                    <span>Cetak / Simpan PDF</span>
                </button>
                <a href="{{ route('kehadiran.rekap', $filters) }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                    Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Lembar Laporan Resmi A4 --}}
    <div class="print-paper bg-white rounded-2xl border border-slate-200 shadow-sm p-8 sm:p-10 print:border-0 print:shadow-none print:p-0 max-w-5xl mx-auto">
        {{-- Kop Surat Sekolah --}}
        <div class="flex items-center gap-5 pb-5 border-b-4 border-double border-slate-800">
            @if(!empty($sekolah->logo))
                <img src="{{ asset('storage/' . $sekolah->logo) }}" alt="Logo Sekolah" class="w-20 h-20 object-contain shrink-0">
            @else
                <x-application-logo class="w-16 h-16 shrink-0" />
            @endif
            <div class="text-center flex-1">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-600">Pemerintah Provinsi Sumatera Barat &bull; Dinas Pendidikan</p>
                <h2 class="text-2xl font-extrabold uppercase tracking-tight text-slate-900 mt-0.5">
                    {{ $sekolah->nama_sekolah ?? 'SMKN 1 Tilatang Kamang' }}
                </h2>
                <p class="text-xs text-slate-600 mt-1">{{ $sekolah->alamat_sekolah ?? 'Tilatang Kamang, Kab. Agam' }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    @if(!empty($sekolah->npsn)) NPSN: {{ $sekolah->npsn }} @endif
                    @if(!empty($sekolah->telepon)) &bull; Telp: {{ $sekolah->telepon }} @endif
                    @if(!empty($sekolah->email)) &bull; Email: {{ $sekolah->email }} @endif
                </p>
            </div>
        </div>

        {{-- Judul Laporan --}}
        <div class="text-center my-6">
            <h3 class="text-lg font-extrabold uppercase underline underline-offset-4 text-slate-900">
                Laporan Rekapitulasi Kehadiran Siswa
            </h3>
            <p class="text-xs text-slate-600 mt-2">
                Periode: <strong>{{ \Carbon\Carbon::parse($filters['tanggal_mulai'])->locale('id')->translatedFormat('d F Y') }}</strong>
                s/d <strong>{{ \Carbon\Carbon::parse($filters['tanggal_selesai'])->locale('id')->translatedFormat('d F Y') }}</strong>
                &bull; Kelas: <strong>{{ $kelasTerpilih->nama_kelas ?? 'Semua Kelas' }}</strong>
            </p>
        </div>

        {{-- Ringkasan Total --}}
        <div class="grid grid-cols-4 gap-3 mb-6 text-center">
            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50">
                <p class="text-[11px] font-bold uppercase text-slate-500">Hadir</p>
                <p class="text-xl font-extrabold text-emerald-700">{{ $ringkasan['Hadir'] }}</p>
            </div>
            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50">
                <p class="text-[11px] font-bold uppercase text-slate-500">Sakit</p>
                <p class="text-xl font-extrabold text-sky-700">{{ $ringkasan['Sakit'] }}</p>
            </div>
            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50">
                <p class="text-[11px] font-bold uppercase text-slate-500">Izin</p>
                <p class="text-xl font-extrabold text-amber-700">{{ $ringkasan['Izin'] }}</p>
            </div>
            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50">
                <p class="text-[11px] font-bold uppercase text-slate-500">Alpa</p>
                <p class="text-xl font-extrabold text-rose-700">{{ $ringkasan['Alpa'] }}</p>
            </div>
        </div>

        {{-- Tabel Laporan --}}
        <table class="w-full border-collapse border border-slate-300 text-xs">
            <thead>
                <tr class="bg-slate-100 text-slate-800 font-bold">
                    <th class="border border-slate-300 py-2.5 px-3 text-center w-10">No</th>
                    <th class="border border-slate-300 py-2.5 px-3 text-left">NIS</th>
                    <th class="border border-slate-300 py-2.5 px-3 text-left">Nama Siswa</th>
                    <th class="border border-slate-300 py-2.5 px-3 text-left">Kelas</th>
                    <th class="border border-slate-300 py-2.5 px-3 text-center">H</th>
                    <th class="border border-slate-300 py-2.5 px-3 text-center">S</th>
                    <th class="border border-slate-300 py-2.5 px-3 text-center">I</th>
                    <th class="border border-slate-300 py-2.5 px-3 text-center">A</th>
                    <th class="border border-slate-300 py-2.5 px-3 text-center">% Hadir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapSiswa as $row)
                    <tr>
                        <td class="border border-slate-300 py-2 px-3 text-center">{{ $loop->iteration }}</td>
                        <td class="border border-slate-300 py-2 px-3 font-mono">{{ $row['siswa']->nis }}</td>
                        <td class="border border-slate-300 py-2 px-3 font-semibold">{{ $row['siswa']->nama_siswa }}</td>
                        <td class="border border-slate-300 py-2 px-3">{{ $row['siswa']->kelas->nama_kelas ?? '-' }}</td>
                        <td class="border border-slate-300 py-2 px-3 text-center font-bold">{{ $row['Hadir'] }}</td>
                        <td class="border border-slate-300 py-2 px-3 text-center">{{ $row['Sakit'] }}</td>
                        <td class="border border-slate-300 py-2 px-3 text-center">{{ $row['Izin'] }}</td>
                        <td class="border border-slate-300 py-2 px-3 text-center">{{ $row['Alpa'] }}</td>
                        <td class="border border-slate-300 py-2 px-3 text-center font-bold">{{ $row['persen'] }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="border border-slate-300 py-6 text-center text-slate-500">Belum ada data siswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Kolom Tanda Tangan --}}
        <div class="mt-10 grid grid-cols-2 gap-10 text-xs text-slate-800">
            <div class="text-center">
                <p>Mengetahui,</p>
                <p class="font-bold">Kepala Sekolah</p>
                <div class="h-20"></div>
                <p class="font-extrabold underline">{{ $sekolah->kepala_sekolah ?: 'Kepala Sekolah' }}</p>
                @if(!empty($sekolah->nip_kepala_sekolah))
                    <p class="text-slate-600 mt-0.5">NIP. {{ $sekolah->nip_kepala_sekolah }}</p>
                @endif
            </div>
            <div class="text-center">
                <p>Tilatang Kamang, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
                <p class="font-bold">{{ $kelasTerpilih ? 'Wali Kelas ' . $kelasTerpilih->nama_kelas : 'Petugas Piket / Admin' }}</p>
                <div class="h-20"></div>
                <p class="font-extrabold underline">{{ $kelasTerpilih?->wali_kelas ?: Auth::user()->name }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
