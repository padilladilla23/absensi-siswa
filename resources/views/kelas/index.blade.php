<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">Data Kelas</h1>
    </x-slot>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">Daftar Rombongan Belajar</h2>
                <p class="text-sm text-slate-500 mt-0.5">Kelola nama kelas, wali kelas, tahun ajaran, dan jumlah siswa.</p>
            </div>
            <a href="{{ route('kelas.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Kelas</span>
            </a>
        </div>

        <form action="{{ route('kelas.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 mb-6 p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama kelas, wali kelas, atau tahun ajaran..."
                   class="flex-1 rounded-xl border-slate-300 text-sm px-4 py-2.5 focus:border-blue-500 focus:ring-blue-500">
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    Cari
                </button>
                <a href="{{ route('kelas.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold flex items-center transition">
                    Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto rounded-2xl border border-slate-200">
            <table class="w-full text-left border-collapse min-w-[750px]">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4 text-center w-14">No</th>
                        <th class="py-3.5 px-4">Nama Kelas</th>
                        <th class="py-3.5 px-4">Wali Kelas</th>
                        <th class="py-3.5 px-4 text-center">Jumlah Siswa</th>
                        <th class="py-3.5 px-4 text-center">Tahun Ajaran</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($kelas as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4 text-center text-slate-500 tabular-nums">
                                {{ $loop->iteration + $kelas->firstItem() - 1 }}
                            </td>
                            <td class="py-3.5 px-4 font-extrabold text-slate-900">
                                {{ $item->nama_kelas }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $item->wali_kelas ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold tabular-nums">
                                    {{ $item->siswa_count }} Siswa
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold tabular-nums">
                                    {{ $item->tahun_ajaran }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('kehadiran.index', ['kelas_id' => $item->id]) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition">
                                        Absen
                                    </a>
                                    <a href="{{ route('kelas.edit', $item->id) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('kelas.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kelas {{ $item->nama_kelas }}?')">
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
                            <td colspan="6" class="py-12 text-center text-slate-500">
                                Belum ada data kelas terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $kelas->links() }}
        </div>
    </div>
</x-app-layout>
