<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HemEats') }} - Dashboard Mahasiswa</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-xl font-extrabold text-gray-900 tracking-tight">Hem<span class="text-blue-600">Eats</span></a>
                </div>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-blue-600 font-bold' : 'text-gray-600 hover:text-blue-600 font-medium' }} transition">Beranda</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 font-medium transition">Daftar Menu</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 font-medium transition">Cari Rekomendasi</a>
                </div>

                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-gray-700 hover:text-blue-600 transition flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        {{ Auth::user()->name }}
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-50 text-red-600 px-5 py-2 rounded-full font-semibold hover:bg-red-100 transition shadow-sm text-sm">
                            Keluar
                        </button>
                    </form>
                </div>

                <div class="flex md:hidden items-center">
                    <button id="mobile-menu-button" class="text-gray-500 hover:text-blue-600 focus:outline-none focus:text-blue-600 p-2">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 absolute w-full shadow-lg">
            <div class="px-4 pt-2 pb-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-3 py-3 rounded-md {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-gray-700 font-medium' }}">Beranda</a>
                <a href="#" class="block px-3 py-3 rounded-md text-gray-700 font-medium hover:bg-gray-50 hover:text-blue-600">Daftar Menu</a>
                <a href="#" class="block px-3 py-3 rounded-md text-gray-700 font-medium hover:bg-gray-50 hover:text-blue-600">Cari Rekomendasi</a>
                
                <div class="border-t border-gray-100 mt-4 pt-4 pb-2">
                    <a href="{{ route('profile.edit') }}" class="flex items-center px-3 py-2 text-gray-700 font-medium hover:text-blue-600">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Profil Saya ({{ Auth::user()->name }})
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-3 rounded-md text-red-600 font-bold hover:bg-red-50 flex items-center">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    @isset($header)
        <header class="bg-white shadow-sm border-b border-gray-100">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main>
        {{ $slot }}
    </main>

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