<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu - HemEats Malang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-gray-50 antialiased flex flex-col min-h-screen overflow-x-hidden">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-40 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="{{ url('/') }}" class="text-xl font-extrabold text-gray-900 tracking-tight">Hem<span class="text-blue-600">Eats</span></a>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Beranda</a>
                    <a href="{{ route('user.menu') }}" class="text-blue-600 font-bold transition">Daftar Menu</a>
                    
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

        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 absolute w-full shadow-lg left-0">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="{{ url('/') }}" class="block px-3 py-3 rounded-md text-gray-700 font-medium hover:bg-gray-50">Beranda</a>
                <a href="{{ route('user.menu') }}" class="block px-3 py-3 rounded-md bg-blue-50 text-blue-600 font-bold">Daftar Menu</a>
                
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

    <main class="flex-grow py-10 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-6 bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900">Eksplorasi Menu</h2>
                    <p class="mt-2 text-gray-500">Kumpulan makanan hemat mahasiswa di Malang.</p>
                </div>
                
                <button onclick="toggleDrawer()" class="group flex items-center justify-center px-6 py-3.5 bg-blue-600 text-white rounded-xl font-bold text-base hover:bg-blue-700 transition shadow-lg shadow-blue-200 w-full md:w-auto">
                    <svg class="w-5 h-5 mr-2 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    Cari Rekomendasi Pintar
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($menus as $menu)
                <div onclick="openModal(this)" 
                     data-nama="{{ $menu->nama_menu }}" 
                     data-harga="{{ number_format($menu->harga, 0, ',', '.') }}" 
                     data-kategori="{{ $menu->kategori ?? 'Umum' }}" 
                     data-warung="{{ $menu->tempatMakan->nama_tempat ?? 'Lokasi Tidak Diketahui' }}" 
                     data-alamat="{{ $menu->tempatMakan->alamat ?? 'Alamat belum ditambahkan' }}"
                     data-rating="{{ $menu->tempatMakan->rating_tempat ?? '0' }}" 
                     data-ulasan="{{ $menu->tempatMakan->jumlah_rating ?? '0' }}"
                     data-foto="{{ $menu->gambar ? asset('storage/' . $menu->gambar) : '' }}"
                     class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300 group cursor-pointer hover:-translate-y-1">
                    
                    <div class="h-48 w-full bg-gray-100 relative">
                        @if($menu->gambar)
                            <img src="{{ asset('storage/' . $menu->gambar) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <span class="text-xs font-bold uppercase">Tanpa Foto</span>
                            </div>
                        @endif
                        
                    </div>
                    <div class="p-5">
                        <p class="text-[10px] font-bold text-gray-400 uppercase truncate">{{ $menu->tempatMakan->nama_tempat ?? 'Lokasi Dihapus' }}</p>
                        <h3 class="text-lg font-extrabold text-gray-900 mb-4 truncate group-hover:text-blue-600 transition">{{ $menu->nama_menu }}</h3>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-black text-gray-900">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            <span class="text-xs font-bold text-yellow-600 bg-yellow-50 px-2 py-1 rounded-md">⭐ {{ $menu->tempatMakan->rating_tempat ?? '0' }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-10">{{ $menus->links() }}</div>
        </div>
    </main>

    <div id="menuModal" class="fixed inset-0 z-[100] invisible flex items-center justify-center px-4">
        <div id="modalOverlay" onclick="closeModal()" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 cursor-pointer"></div>
        <div id="modalContent" class="bg-white rounded-[2rem] w-full max-w-md overflow-hidden shadow-2xl transform scale-95 opacity-0 transition-all duration-300 relative z-10 flex flex-col max-h-[90vh]">
            <button onclick="closeModal()" class="absolute top-4 right-4 bg-white/80 backdrop-blur text-gray-900 p-2 rounded-full hover:bg-gray-100 transition z-20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div class="h-64 w-full bg-gray-50 relative shrink-0">
                <img id="modalImage" src="" class="w-full h-full object-cover hidden">
                <div id="modalNoImage" class="w-full h-full flex flex-col items-center justify-center text-gray-300 hidden">
                    <svg class="w-14 h-14 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <div class="p-6 overflow-y-auto custom-scrollbar">
                <span id="modalKategori" class="inline-block px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest rounded-lg mb-2"></span>
                <div class="flex justify-between items-start mb-4">
                    <h3 id="modalNama" class="text-2xl font-extrabold text-gray-900 leading-tight"></h3>
                    <p id="modalHarga" class="text-xl font-black text-gray-900 shrink-0"></p>
                </div>
                <hr class="border-gray-100 my-5">
                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Informasi Tempat Makan</h4>
                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                    <p id="modalWarung" class="font-bold text-gray-900 text-base mb-1"></p>
                    <p id="modalAlamat" class="text-xs text-gray-600 mb-4 leading-relaxed"></p>
                    <div class="flex items-center gap-2">
                        <span class="flex items-center text-xs font-bold text-yellow-600 bg-yellow-100 px-2 py-1 rounded-md">
                            ⭐ <span id="modalRating" class="ml-1"></span>
                        </span>
                        <span class="text-xs text-gray-500">(<span id="modalUlasan"></span> Ulasan)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="filterDrawer" class="fixed inset-0 z-50 invisible transition-all duration-300">
        
        <div id="drawerOverlay" onclick="toggleDrawer()" class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm opacity-0 transition-opacity duration-300 cursor-pointer"></div>

        <div id="drawerPanel" class="absolute top-0 right-0 h-full w-full max-w-md bg-white shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col">
            
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100 bg-white">
                <div>
                    <h3 class="text-lg font-extrabold text-gray-900">Rekomendasi Makanan</h3>
                    <p class="text-xs text-gray-500">Atur filter dan temukan yang terbaik</p>
                </div>
                <button onclick="toggleDrawer()" class="p-2 text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-full transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-6 custom-scrollbar">
                
                @auth
                <form action="{{ route('user.rekomendasi.hitung') }}" method="POST" class="space-y-8">
                    @csrf

                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="font-bold text-gray-900 text-sm">Titik Lokasimu</label>
                            <button type="button" onclick="getLocation()" class="text-[10px] font-bold bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg hover:bg-blue-100 flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                Lacak GPS
                            </button>
                        </div>
                        <div id="map" class="h-40 w-full rounded-xl border border-gray-200 z-0 mb-2"></div>
                        <p class="text-[10px] text-gray-400">Pastikan titik GPS sesuai untuk menghitung jarak akurat.</p>
                        <input type="hidden" name="latitude" id="latInput" required>
                        <input type="hidden" name="longitude" id="lngInput" required>
                    </div>

                    <hr class="border-gray-100">

                    <div class="space-y-4">
                        <label class="font-bold text-gray-900 text-sm block mb-1">Pilih Kategori</label>
                        <select name="kategori" class="w-full px-4 py-3 rounded-xl bg-gray-50 border-none focus:ring-2 focus:ring-blue-100 outline-none text-sm font-bold text-gray-700">
                            <option value="">Semua Kategori Makanan</option>
                            <option value="Makanan Berat">🍱 Makanan Berat (Kenyang)</option>
                            <option value="Makanan Ringan">🍟 Makanan Ringan (Nyemil)</option>
                        </select>
                    </div>

                    <hr class="border-gray-100">

                    <div class="space-y-4">
                        <label class="font-bold text-gray-900 text-sm block mb-1">Apa prioritasmu saat ini?</label>
                        <p class="text-xs text-gray-500 mb-3">Sistem akan mencarikan menu yang paling pas dengan prioritasmu.</p>

@if(isset($kriterias) && count($kriterias) > 0)
                            @foreach($kriterias as $k)
                            <div class="bg-gray-50 p-3 rounded-xl mb-3">
                                <span class="block text-xs font-extrabold text-gray-700 mb-2 uppercase">{{ $k->nama_kriteria }}</span>
                                <select name="kriteria[{{ $k->kode_kriteria }}]" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-100 outline-none focus:border-blue-500 text-xs font-bold shadow-sm cursor-pointer">
                                    
                                    @if($k->kode_kriteria == 'C1') 
                                        <option value="5">Wajib Paling Murah</option>
                                        <option value="4">Cari yang Murah</option>
                                        <option value="3" selected>Harga Standar</option>
                                        <option value="2">Agak Mahal Boleh</option>
                                        <option value="1">Bebas (Harga Berapapun)</option>
                                    
                                    @elseif($k->kode_kriteria == 'C2')
                                        <option value="5">Wajib Paling Dekat</option>
                                        <option value="4">Cari yang Dekat</option>
                                        <option value="3" selected>Jarak Standar</option>
                                        <option value="2">Agak Jauh Boleh</option>
                                        <option value="1">Bebas (Sejauh Apapun)</option>
                                        
                                    @elseif($k->kode_kriteria == 'C3')
                                        <option value="5">Wajib Rating Terbaik</option>
                                        <option value="4">Cari Rating Bagus</option>
                                        <option value="3" selected>Rating Standar</option>
                                        <option value="2">Rating Rendah Boleh</option>
                                        <option value="1">Bebas (Nggak Peduli Rating)</option>
                                        
                                    @else
                                        <option value="5">Wajib Banget</option>
                                        <option value="4">Cari yang Sesuai</option>
                                        <option value="3" selected>Standar Saja</option>
                                        <option value="2">Bisa Dikompromi</option>
                                        <option value="1">Tidak Peduli</option>
                                    @endif

                                </select>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="p-6 border-t border-gray-100 bg-white">
                    <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-xl font-black text-lg hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                        Hitung & Rekomendasikan!
                    </button>
                </div>
                </form>
                
                @else
                <div class="flex flex-col items-center justify-center h-full text-center mt-20">
                    <div class="bg-blue-50 p-4 rounded-full mb-4">
                        <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Akses Terkunci</h3>
                    <p class="text-sm text-gray-500 mb-6 px-4">Anda harus masuk (login) terlebih dahulu untuk menggunakan fitur AI VIKOR.</p>
                    <a href="{{ route('login') }}" class="bg-gray-900 text-white px-8 py-3 rounded-xl font-bold hover:bg-gray-800 transition">Masuk ke Akun</a>
                </div>
                @endauth
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Script Mobile Navbar Toggle (DITAMBAHKAN)
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');
            if(btn && menu) {
                btn.addEventListener('click', () => {
                    menu.classList.toggle('hidden');
                });
            }
        });

        // --- 1. Fungsi Buka/Tutup Modal Detail Menu ---
        function openModal(element) {
            const modal = document.getElementById('menuModal');
            const overlay = document.getElementById('modalOverlay');
            const content = document.getElementById('modalContent');

            document.getElementById('modalNama').innerText = element.dataset.nama;
            document.getElementById('modalHarga').innerText = 'Rp ' + element.dataset.harga;
            
            document.getElementById('modalWarung').innerText = element.dataset.warung;
            document.getElementById('modalAlamat').innerText = element.dataset.alamat;
            document.getElementById('modalRating').innerText = element.dataset.rating;
            document.getElementById('modalUlasan').innerText = element.dataset.ulasan;

            const fotoUrl = element.dataset.foto;
            const imgEl = document.getElementById('modalImage');
            const noImgEl = document.getElementById('modalNoImage');

            if (fotoUrl) {
                imgEl.src = fotoUrl;
                imgEl.classList.remove('hidden');
                noImgEl.classList.add('hidden');
            } else {
                imgEl.src = '';
                imgEl.classList.add('hidden');
                noImgEl.classList.remove('hidden');
            }

            modal.classList.remove('invisible');
            setTimeout(() => {
                overlay.classList.remove('opacity-0');
                content.classList.remove('scale-95', 'opacity-0');
            }, 10);
        }

        function closeModal() {
            const modal = document.getElementById('menuModal');
            const overlay = document.getElementById('modalOverlay');
            const content = document.getElementById('modalContent');
            overlay.classList.add('opacity-0');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => { modal.classList.add('invisible'); }, 300);
        }

        // --- 2. Fungsi Buka/Tutup Drawer Filter ---
        function toggleDrawer() {
            const drawer = document.getElementById('filterDrawer');
            const overlay = document.getElementById('drawerOverlay');
            const panel = document.getElementById('drawerPanel');

            if (drawer.classList.contains('invisible')) {
                // BUKA DRAWER
                drawer.classList.remove('invisible');
                setTimeout(() => {
                    overlay.classList.remove('opacity-0');
                    panel.classList.remove('translate-x-full');
                    // Refresh Peta saat sidebar terbuka
                    if (typeof map !== 'undefined') { map.invalidateSize(); }
                }, 10);
            } else {
                // TUTUP DRAWER
                overlay.classList.add('opacity-0');
                panel.classList.add('translate-x-full');
                setTimeout(() => {
                    drawer.classList.add('invisible');
                }, 300);
            }
        }

        // --- 3. Inisialisasi Peta Leaflet ---
        var defaultLat = -7.95778;
        var defaultLng = 112.61219;

        var map = L.map('map').setView([defaultLat, defaultLng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        var marker = L.marker([defaultLat, defaultLng], {draggable: true}).addTo(map);

        function updateInputs(lat, lng) {
            document.getElementById('latInput').value = lat;
            document.getElementById('lngInput').value = lng;
        }
        updateInputs(defaultLat, defaultLng);

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            updateInputs(e.latlng.lat, e.latlng.lng);
        });

        marker.on('dragend', function(e) {
            updateInputs(marker.getLatLng().lat, marker.getLatLng().lng);
        });

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;
                    map.setView([lat, lng], 16);
                    marker.setLatLng([lat, lng]);
                    updateInputs(lat, lng);
                });
            } else {
                alert("Browser Anda tidak mendukung fitur GPS.");
            }
        }
    </script>

    <footer class="bg-gray-900 text-white py-8 mt-auto relative z-10">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-400">
            © 2026 Sistem Rekomendasi Makanan Hemat Kota Malang.
        </div>
    </footer>
</body>
</html>