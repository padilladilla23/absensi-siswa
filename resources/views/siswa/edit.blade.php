<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">Edit Data Siswa</h1>
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <div class="mb-6 pb-4 border-b border-slate-100">
            <h2 class="text-xl font-extrabold text-slate-900">Perbarui Data Siswa</h2>
            <p class="text-sm text-slate-500 mt-1">Ubah informasi siswa <strong class="text-slate-700">{{ $siswa->nama_siswa }}</strong>.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5"
              x-data="{ preview: '{{ $siswa->foto ? asset('storage/' . $siswa->foto) : '' }}' }">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" required
                           class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kelas</label>
                    <select name="kelas_id" required
                            class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap Siswa</label>
                    <input type="text" name="nama_siswa" value="{{ old('nama_siswa', $siswa->nama_siswa) }}" required
                           class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required
                            class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat</label>
                <textarea name="alamat" rows="3"
                          class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('alamat', $siswa->alamat) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Foto Siswa</label>
                <div class="flex items-center gap-4">
                    <template x-if="preview">
                        <img :src="preview" class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shrink-0" alt="Foto">
                    </template>
                    <input type="file" name="foto" accept=".jpg,.jpeg,.png"
                           @change="const f = $event.target.files[0]; if(f) preview = URL.createObjectURL(f)"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                <p class="text-xs text-slate-500 mt-1.5">Format JPG, JPEG, atau PNG. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.</p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('siswa.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-bold transition">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
