<x-guest-layout>
    <div class="mb-6">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full theme-soft-badge text-xs font-bold mb-3">
            Registrasi Akun Baru
        </span>
        <h2 class="text-2xl font-extrabold text-slate-900">Buat Akun Petugas</h2>
        <p class="text-sm text-slate-500 mt-1">Daftarkan akun untuk mengelola data dan absensi siswa.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Contoh: Budi Santoso, S.Pd"
                   class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-pink-500 focus:ring-pink-500">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   placeholder="nama@sekolah.sch.id"
                   class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-pink-500 focus:ring-pink-500">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-pink-500 focus:ring-pink-500">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Ulangi kata sandi"
                   class="w-full rounded-xl border-slate-300 px-4 py-2.5 text-sm focus:border-pink-500 focus:ring-pink-500">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button type="submit"
                class="w-full py-3.5 px-4 rounded-xl theme-gradient hover:opacity-95 text-white font-bold text-sm shadow-lg transition mt-2">
            Daftar Akun
        </button>

        <p class="text-center text-sm text-slate-500 pt-2">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-bold theme-accent-text hover:underline">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
