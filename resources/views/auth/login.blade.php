<x-guest-layout>
    <div class="mb-7">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full theme-soft-badge text-xs font-bold mb-3">
            Portal Administrator &amp; Guru
        </span>
        <h2 class="text-2xl font-extrabold text-slate-900">Masuk ke Akun Anda</h2>
        <p class="text-sm text-slate-500 mt-1">Silakan masukkan email dan kata sandi untuk melanjutkan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="admin@sekolah.sch.id"
                   class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm focus:border-pink-500 focus:ring-pink-500 transition">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold theme-accent-text hover:underline" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm focus:border-pink-500 focus:ring-pink-500 transition">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-pink-600 shadow-sm focus:ring-pink-500" name="remember">
                <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
            </label>
        </div>

        <button type="submit"
                class="w-full py-3.5 px-4 rounded-xl theme-gradient hover:opacity-95 text-white font-bold text-sm shadow-lg transition">
            Masuk ke Dashboard
        </button>

        @if (Route::has('register'))
            <p class="text-center text-sm text-slate-500 pt-2">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold theme-accent-text hover:underline">Daftar sekarang</a>
            </p>
        @endif
    </form>
</x-guest-layout>
