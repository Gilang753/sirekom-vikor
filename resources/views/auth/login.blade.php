<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-gray-900">Selamat Datang Kembali!</h2>
        <p class="text-sm text-gray-500 mt-2">Silakan masuk untuk melihat rekomendasi makanan hemat hari ini.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="block font-semibold text-sm text-gray-700">Email</label>
            <input id="email" class="block mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="mahasiswa@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
        </div>

        <div class="mt-5">
            <label for="password" class="block font-semibold text-sm text-gray-700">Password</label>
            <input id="password" class="block mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
        </div>

        <div class="flex items-center justify-between mt-5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
            </label>

           <!--
             @if (Route::has('password.request'))
                <a class="text-sm text-blue-600 hover:text-blue-800 font-semibold hover:underline" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
            -->
        </div>

        <div class="mt-8">
            <button type="submit" class="w-full flex items-center justify-center px-8 py-3.5 bg-blue-600 text-white rounded-xl font-bold text-lg hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                Masuk
            </button>
        </div>
        
        <div class="mt-6 text-center text-sm text-gray-600">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-800 hover:underline">Daftar sekarang</a>
        </div>
    </form>
</x-guest-layout>