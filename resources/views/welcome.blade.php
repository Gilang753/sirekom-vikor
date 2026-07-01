<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - HemEats Malang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); }
    </style>
</head>
<body class="bg-white antialiased flex flex-col min-h-screen">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="text-xl font-extrabold text-gray-900 tracking-tight">Hem<span class="text-blue-600">Eats</span></a>
                </div>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-blue-600 font-bold transition">Beranda</a>
                    <a href="{{ route('user.menu') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Daftar Menu</a>
                    
                    @auth
                        <div class="flex items-center gap-4 border-l border-gray-200 pl-6">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-sm font-bold text-gray-700 hover:text-blue-600 transition group">
                                Halo, {{ auth()->user()->name }}
                                <div class="bg-gray-100 p-1.5 rounded-full group-hover:bg-blue-100 transition">
                                    <svg class="w-5 h-5 text-gray-500 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                            </a>
                        </div>
                    @else
                        <div class="border-l border-gray-200 pl-6 space-x-4">
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium">Masuk</a>
                            <a href="{{ route('register') }}" class="bg-gray-900 text-white px-5 py-2.5 rounded-full font-semibold hover:bg-gray-800 transition">Daftar</a>
                        </div>
                    @endauth
                </div>

                <div class="flex md:hidden items-center">
                    <button id="mobile-menu-button" class="text-gray-500 hover:text-blue-600 focus:outline-none p-2">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 absolute w-full shadow-lg">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="{{ url('/') }}" class="block px-3 py-3 rounded-md bg-blue-50 text-blue-600 font-bold">Beranda</a>
                <a href="{{ route('user.menu') }}" class="block px-3 py-3 rounded-md text-gray-700 font-medium hover:bg-gray-50">Daftar Menu</a>
                
                @auth
                    <div class="border-t border-gray-100 mt-4 pt-4 pb-2">
                        <p class="px-3 text-xs text-gray-400 font-bold uppercase tracking-wider mb-2">Akun Saya</p>
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-3 py-3 rounded-md text-gray-700 font-medium hover:bg-blue-50 hover:text-blue-600">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Halo, {{ auth()->user()->name }}
                        </a>
                    </div>
                @else
                    <div class="border-t border-gray-100 mt-4 pt-4 pb-2 flex flex-col gap-3">
                        <a href="{{ route('login') }}" class="block px-3 py-3 text-center rounded-xl text-gray-700 font-bold border border-gray-200 hover:bg-gray-50">Masuk</a>
                        <a href="{{ route('register') }}" class="block px-3 py-3 text-center rounded-xl bg-gray-900 text-white font-bold hover:bg-gray-800">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        <section class="hero-gradient pt-16 pb-24 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:flex lg:items-center lg:justify-between">
                    <div class="lg:w-1/2">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-900 leading-tight mt-6">
                            Pilihan Makan <span class="text-blue-600">Hemat</span> & Nikmat untuk Mahasiswa.
                        </h1>
                        <p class="mt-6 text-xl text-gray-600 leading-relaxed max-w-xl">
                            Bingung mau makan apa di Malang? Gunakan sistem kami yang didukung metode <strong>VIKOR</strong> untuk menemukan rekomendasi terbaik.
                        </p>
                        <div class="mt-10 flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('user.menu') }}" class="flex items-center justify-center px-8 py-4 bg-blue-600 text-white rounded-xl font-bold text-lg hover:bg-blue-700 transition shadow-xl shadow-blue-100">
                                Mulai Cari Makan
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </a>
                        </div>
                    </div>
                    <div class="hidden lg:block lg:w-1/2 relative">
                        <div class="relative z-10 w-full rounded-3xl overflow-hidden shadow-2xl rotate-2 hover:rotate-0 transition duration-500">
                            <img src="https://images.unsplash.com/photo-1562607635-4608ff48a859?q=800" alt="Kuliner Malang">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-12 bg-gray-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <p class="text-3xl font-bold text-white">{{ $totalMenu ?? 0 }}+</p>
                        <p class="text-gray-400 text-sm mt-1 uppercase tracking-wider">Menu Terdaftar</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-white">VIKOR</p>
                        <p class="text-gray-400 text-sm mt-1 uppercase tracking-wider">Metode Ilmiah</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-white">{{ isset($avgRating) ? number_format($avgRating, 1, '.', '') : '0.0' }}/5</p>
                        <p class="text-gray-400 text-sm mt-1 uppercase tracking-wider">Rata-rata Rating</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-white">Malang</p>
                        <p class="text-gray-400 text-sm mt-1 uppercase tracking-wider">Lokasi Fokus</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-gray-50 border-t border-gray-100 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-500 text-sm">
            &copy; 2026 <strong>Sistem Rekomendasi Makanan Hemat Kota Malang.</strong>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');

            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        });
    </script>
</body>
</html>