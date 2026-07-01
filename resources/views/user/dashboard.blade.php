<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            Halo, {{ auth()->user()->name }}! 👋
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="bg-gradient-to-r from-blue-600 to-blue-500 rounded-3xl p-8 sm:p-10 shadow-xl text-white flex flex-col md:flex-row items-center justify-between relative overflow-hidden">
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-10 right-20 w-32 h-32 bg-white opacity-10 rounded-full blur-xl"></div>

                <div class="relative z-10">
                    <h3 class="text-3xl font-extrabold mb-3">Lapar tapi kantong menipis?</h3>
                    <p class="text-blue-100 text-lg max-w-xl leading-relaxed">
                        Tenang, HemEats siap bantu kamu mencari rekomendasi makanan paling hemat, enak, dan dekat di Kota Malang menggunakan metode VIKOR.
                    </p>
                </div>
                <div class="mt-8 md:mt-0 relative z-10 w-full md:w-auto text-center">
                    <a href="{{ route('user.rekomendasi.index') }}" class="inline-block w-full md:w-auto bg-white text-blue-600 font-extrabold px-8 py-4 rounded-xl hover:bg-gray-50 transition shadow-lg shadow-blue-800/20 hover:scale-105">
                        Mulai Cari Makan
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <a href="{{ route('user.rekomendasi.index') }}" class="group bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition duration-300">
                    <div class="bg-blue-50 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 group-hover:-translate-y-2 group-hover:bg-blue-600 transition duration-300">
                        <svg class="w-8 h-8 text-blue-600 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition">Cari Rekomendasi</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Masukkan preferensi kamu (harga, rating, jarak, dll) dan biarkan algoritma VIKOR menghitungnya.</p>
                </a>

                <a href="#" class="group bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition duration-300">
                    <div class="bg-red-50 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 group-hover:-translate-y-2 group-hover:bg-red-500 transition duration-300">
                        <svg class="w-8 h-8 text-red-500 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-red-500 transition">Menu Favorit</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Lihat kembali daftar menu makanan hemat yang sudah kamu simpan sebelumnya.</p>
                </a>

                <a href="{{ route('user.menu') }}" class="group bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition duration-300">
                    <div class="bg-yellow-50 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 group-hover:-translate-y-2 group-hover:bg-yellow-500 transition duration-300">
                        <svg class="w-8 h-8 text-yellow-600 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-yellow-600 transition">Eksplor Semua Menu</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Jelajahi seluruh database menu makanan yang tersedia di sistem HemEats.</p>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>