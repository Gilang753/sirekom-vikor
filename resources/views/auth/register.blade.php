<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-gray-900">Buat Akun Baru </h2>
        <p class="text-sm text-gray-500 mt-2">Daftar sekarang untuk mulai mencari makanan hemat dengan metode VIKOR.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <label for="name" class="block font-semibold text-sm text-gray-700">Nama Lengkap</label>
            <input id="name" class="block mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm" />
        </div>

        <div class="mt-4">
            <label for="email" class="block font-semibold text-sm text-gray-700">Email</label>
            <input id="email" class="block mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="mahasiswa@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
        </div>

        <div class="mt-4">
            <label for="password" class="block font-semibold text-sm text-gray-700">Password</label>
            <input id="password" class="block mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
        </div>

        <div class="mt-4">
            <label for="password_confirmation" class="block font-semibold text-sm text-gray-700">Konfirmasi Password</label>
            <input id="password_confirmation" class="block mt-2 w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm" />
        </div>

        <div class="mt-8">
            <button type="submit" class="w-full flex items-center justify-center px-8 py-3.5 bg-blue-600 text-white rounded-xl font-bold text-lg hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                Daftar Akun
            </button>
        </div>

        <div class="mt-6 text-center text-sm text-gray-600">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-800 hover:underline">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>