<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - HemEats')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden relative">

    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-20 hidden md:hidden transition-opacity cursor-pointer"></div>

    <aside id="sidebar" class="w-64 bg-gray-900 text-white flex flex-col shadow-2xl z-30 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-all duration-300 ease-in-out flex-shrink-0">
        <div class="h-20 flex items-center justify-between px-6 border-b border-gray-800">
            <span class="text-2xl font-extrabold tracking-tight">Hem<span class="text-blue-500">Eats</span></span>
            
            <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-white p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-semibold shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white font-medium' }} rounded-xl transition-all">Dashboard</a>
            <a href="{{ route('admin.import.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.import.*') ? 'bg-blue-600 text-white font-semibold shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white font-medium' }} rounded-xl transition-all">Import Data</a>
            <a href="{{ route('admin.tempat-makan.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.tempat-makan.*') ? 'bg-blue-600 text-white font-semibold shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white font-medium' }} rounded-xl transition-all">Tempat Makan</a>
            
            <a href="{{ route('admin.menu-makanan.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.menu-makanan.*') ? 'bg-blue-600 text-white font-semibold shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white font-medium' }} rounded-xl transition-all">Menu Makanan</a>
            <a href="{{ route('admin.kriteria.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.kriteria.*') ? 'bg-blue-600 text-white font-semibold shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white font-medium' }} rounded-xl transition-all">Kriteria</a>
            <a href="{{ route('admin.pengujian.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.pengujian.*') ? 'bg-blue-600 text-white font-semibold shadow-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white font-medium' }} rounded-xl transition-all">Pengujian</a>
        </nav>

        <div class="p-4 border-t border-gray-800 bg-gray-900">
            <div class="flex items-center mb-4 px-2">
                <div class="w-9 h-9 rounded-full bg-blue-500 flex items-center justify-center text-sm font-bold text-white mr-3 shadow-inner shrink-0">
                    {{ substr(Auth::user()->name, 0, 1) }} 
                </div>
                <div class="text-sm overflow-hidden">
                    <p class="font-bold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-400">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2.5 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white rounded-xl transition-colors duration-200 text-sm font-bold">
                    Keluar Akun
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-50/50 min-w-0">
        
        <header class="h-20 bg-white border-b border-gray-100 flex items-center px-4 md:px-8 shadow-sm z-10 shrink-0">
            <button onclick="toggleSidebar()" class="mr-4 p-2 text-gray-600 hover:text-blue-600 focus:outline-none rounded-lg hover:bg-gray-50 transition">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            
            <h1 class="text-xl md:text-2xl font-bold text-gray-800 truncate">@yield('header_title')</h1>
        </header>

        <div class="flex-1 overflow-y-auto p-4 md:p-8">
            @yield('content')
        </div>
    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            // Cek apakah layar saat ini adalah mobile (< 768px) atau desktop (>= 768px)
            if (window.innerWidth < 768) {
                // MODE MOBILE: Geser masuk/keluar dari pinggir layar dan munculkan background gelap
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            } else {
                // MODE DESKTOP: Sembunyikan dengan cara mendorong margin kiri negatif (agar konten utama melebar)
                sidebar.classList.toggle('md:-ml-64');
            }
        }

        // Opsional: Untuk memastikan sidebar tidak berantakan jika user me-resize layar browser (ditarik dari kecil ke besar)
        window.addEventListener('resize', () => {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.add('hidden');
            }
        });
    </script>
</body>
</html>