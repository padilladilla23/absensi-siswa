<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">Data Siswa</h1>
    </x-slot>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
        {{-- Header & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">Daftar Data Siswa</h2>
                <p class="text-sm text-slate-500 mt-0.5">Kelola identitas siswa, foto profil, kelas, dan kartu QR pelajar.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('siswa.kartu-massal', request()->only('kelas_id')) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0" />
                    </svg>
                    <span>Cetak Kartu QR</span>
                </a>
                <a href="{{ route('siswa.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm shadow-blue-600/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Siswa</span>
                </a>
            </div>
        </div>

        {{-- Filter & Search --}}
        <form action="{{ route('siswa.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-6 p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
            <div class="md:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari NIS atau nama siswa..."
                       class="w-full rounded-xl border-slate-300 text-sm px-4 py-2.5 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="md:col-span-3">
                <select name="kelas_id" class="w-full rounded-xl border-slate-300 text-sm px-3.5 py-2.5 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="jenis_kelamin" class="w-full rounded-xl border-slate-300 text-sm px-3.5 py-2.5 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua JK</option>
                    <option value="Laki-laki" {{ request('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ request('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    Filter
                </button>
                <a href="{{ route('siswa.index') }}"
                   class="px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold flex items-center justify-center transition">
                    Reset
                </a>
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto rounded-2xl border border-slate-200">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4 text-center w-14">No</th>
                        <th class="py-3.5 px-4">Siswa</th>
                        <th class="py-3.5 px-4">NIS</th>
                        <th class="py-3.5 px-4">Jenis Kelamin</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Alamat</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($siswa as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4 text-center text-slate-500 tabular-nums">
                                {{ $siswa->firstItem() + $loop->index }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_siswa }}"
                                             class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($item->nama_siswa, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span class="font-bold text-slate-900">{{ $item->nama_siswa }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono text-xs font-semibold tabular-nums">
                                    {{ $item->nis }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->jenis_kelamin === 'Laki-laki' ? 'bg-sky-50 text-sky-700' : 'bg-pink-50 text-pink-700' }}">
                                    {{ $item->jenis_kelamin }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold">
                                    {{ $item->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 max-w-[200px] truncate">
                                {{ $item->alamat ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('siswa.kartu', $item->id) }}" title="Kartu QR"
                                       class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition">
                                        QR
                                    </a>
                                    <a href="{{ route('siswa.show', $item->id) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('siswa.edit', $item->id) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('siswa.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data siswa {{ $item->nama_siswa }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-500">
                                @if(request()->hasAny(['search', 'kelas_id', 'jenis_kelamin']))
                                    Tidak ada data siswa yang cocok dengan filter pencarian.
                                @else
                                    Belum ada data siswa terdaftar.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer Info & Pagination --}}
        <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-xs text-slate-500">
                Menampilkan <strong class="text-slate-700">{{ $siswa->count() }}</strong> dari <strong class="text-slate-700">{{ $siswa->total() }}</strong> data siswa
            </p>
            <div>
                {{ $siswa->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
