<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil - HemEats Malang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 antialiased flex flex-col min-h-screen">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="{{ url('/') }}" class="text-xl font-extrabold text-gray-900 tracking-tight">Hem<span class="text-blue-600">Eats</span></a>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Beranda</a>
                    <a href="{{ route('user.menu') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Daftar Menu</a>
                    
                    <div class="flex items-center gap-4 border-l border-gray-200 pl-6">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-sm font-bold text-blue-600 transition">
                            Halo, {{ auth()->user()->name }}
                            <div class="bg-blue-50 p-1.5 rounded-full">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-10 flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900">Pengaturan Profil</h2>
                    <p class="mt-2 text-lg text-gray-500">Kelola informasi akun dan keamanan Anda.</p>
                </div>
            </div>

            <div class="space-y-8">
                
                <div class="p-6 sm:p-8 bg-white shadow-sm border border-gray-100 rounded-[2rem] flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Sesi Saat Ini</h3>
                        <p class="text-sm text-gray-500 mt-1">Anda masuk sebagai <span class="font-bold text-gray-700">{{ auth()->user()->email }}</span></p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto bg-gray-100 text-gray-700 hover:bg-red-500 hover:text-white px-6 py-3 rounded-xl font-bold transition duration-300 flex justify-center items-center gap-2 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Keluar dari Akun
                        </button>
                    </form>
                </div>

                <div class="p-6 sm:p-8 bg-white shadow-sm border border-gray-100 rounded-[2rem]">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-6 sm:p-8 bg-white shadow-sm border border-gray-100 rounded-[2rem]">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="p-6 sm:p-8 bg-white shadow-sm border border-red-100 rounded-[2rem]">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-gray-900 text-white py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-400">
            © 2026 Sistem Rekomendasi Makanan Hemat Kota Malang.
        </div>
    </footer>
</body>
</html>