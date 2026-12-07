<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-[22px] font-bold text-gray-900">Selamat Datang!</h2>
    <p class="text-sm text-gray-500 mt-1 mb-8">Masuk ke akun EkstraKita</p>

    <form method="POST" action="{{ route('login') }}" class="text-left">
        @csrf

        <!-- Email -->
        <div>
            <label for="login" class="block font-semibold text-sm text-[#334155] mb-2">{{ __('Email') }}</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <input id="login" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-lg focus:ring-[#3B82F6] focus:border-[#3B82F6] text-sm text-gray-900" type="email" name="login" value="{{ old('login') }}" placeholder="contoh@email.com" required autofocus autocomplete="email" />
            </div>
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
            <x-input-error :messages="$errors->get('nip_nis')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5" x-data="{ showPassword: false }">
            <label for="password" class="block font-semibold text-sm text-[#334155] mb-2">{{ __('Password') }}</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input id="password" class="block w-full pl-10 pr-10 py-2.5 border border-gray-200 rounded-lg focus:ring-[#3B82F6] focus:border-[#3B82F6] text-sm text-gray-900"
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                placeholder="........"
                                required autocomplete="current-password" />
                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer" aria-label="Tampilkan atau sembunyikan password">
                    <svg x-show="!showPassword" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-8">
            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-semibold text-white bg-[#111827] hover:bg-[#1F2937] focus:outline-none focus:ring-2 focus:ring-[#3B82F6] focus:ring-offset-2 transition">
                {{ __('Masuk') }}
            </button>
        </div>

        <div class="mt-4 text-center">
            @if (Route::has('password.request'))
                <a class="text-sm text-[#111827] font-semibold hover:text-[#3B82F6] hover:underline transition" href="{{ route('password.request') }}">
                    {{ __('Lupa Password?') }}
                </a>
            @endif
        </div>

        <!-- Divider & Google Sign-In UI -->
        <div class="mt-6" x-data="{ googleNotice: false }">
            <div class="relative flex items-center justify-center mb-5">
                <div class="border-t border-gray-200 w-full"></div>
                <span class="bg-white px-3 text-xs font-medium text-gray-400 uppercase tracking-wider shrink-0">atau</span>
                <div class="border-t border-gray-200 w-full"></div>
            </div>

            <button type="button" @click="googleNotice = true" class="w-full flex items-center justify-center gap-3 py-2.5 px-4 border border-gray-200 rounded-lg bg-white hover:bg-gray-50 text-sm font-semibold text-gray-700 shadow-sm transition focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-gray-200">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Masuk dengan Google
            </button>

            <div x-show="googleNotice" x-cloak x-transition class="mt-3 p-3 rounded-lg bg-sky-50 border border-[#E2EEF9] text-xs text-[#0F172A] text-center font-medium">
                Fitur Masuk dengan Google akan segera tersedia setelah konfigurasi Google OAuth.
            </div>
        </div>

        <div class="mt-7 border-t border-gray-100 pt-6 text-center">
            <p class="text-sm text-gray-500">
                Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-[#111827] hover:text-[#3B82F6] hover:underline transition">Daftar Disini!</a>
            </p>
        </div>
    </form>
</x-guest-layout>
