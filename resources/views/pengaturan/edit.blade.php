<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-extrabold text-slate-900">Pengaturan Sekolah</h1>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <div class="mb-6 pb-4 border-b border-slate-100">
            <h2 class="text-xl font-extrabold text-slate-900">Identitas &amp; Jam Masuk Sekolah</h2>
            <p class="text-sm text-slate-500 mt-1">Informasi ini akan tampil pada navigasi, kartu pelajar QR, dan kop surat laporan PDF.</p>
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

        <form action="{{ route('pengaturan.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5"
              x-data="{ logoPreview: '{{ $pengaturan->logo ? asset('storage/' . $pengaturan->logo) : '' }}' }">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $pengaturan->nama_sekolah) }}" required
                           class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">NPSN</label>
                    <input type="text" name="npsn" value="{{ old('npsn', $pengaturan->npsn) }}" placeholder="Contoh: 10300303"
                           class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Lengkap Sekolah</label>
                <textarea name="alamat_sekolah" rows="2"
                          class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('alamat_sekolah', $pengaturan->alamat_sekolah) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $pengaturan->telepon) }}" placeholder="(0752) ..."
                           class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Sekolah</label>
                    <input type="email" name="email" value="{{ old('email', $pengaturan->email) }}" placeholder="info@sekolah.sch.id"
                           class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Batas Jam Masuk (WIB)</label>
                    <input type="time" name="jam_masuk_batas" value="{{ old('jam_masuk_batas', substr($pengaturan->jam_masuk_batas ?? '07:30:00', 0, 5)) }}" required
                           class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <p class="text-[11px] text-slate-400 mt-1">Scan QR setelah jam ini ditandai Terlambat.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Kepala Sekolah</label>
                    <input type="text" name="kepala_sekolah" value="{{ old('kepala_sekolah', $pengaturan->kepala_sekolah) }}"
                           class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">NIP Kepala Sekolah</label>
                    <input type="text" name="nip_kepala_sekolah" value="{{ old('nip_kepala_sekolah', $pengaturan->nip_kepala_sekolah) }}"
                           class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Logo Sekolah</label>
                <div class="flex items-center gap-4">
                    <template x-if="logoPreview">
                        <img :src="logoPreview" alt="Logo Sekolah" class="w-16 h-16 rounded-2xl object-contain border border-slate-200 p-1 bg-slate-50 shrink-0">
                    </template>
                    <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp"
                           @change="const f = $event.target.files[0]; if(f) logoPreview = URL.createObjectURL(f)"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                <p class="text-xs text-slate-500 mt-1.5">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
