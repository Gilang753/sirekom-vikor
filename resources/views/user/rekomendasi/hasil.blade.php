<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top 10 Rekomendasi - HemEats Malang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 antialiased flex flex-col min-h-screen">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-40 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="{{ url('/') }}" class="text-xl font-extrabold text-gray-900 tracking-tight">Hem<span class="text-blue-600">Eats</span></a>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Beranda</a>
                    <a href="{{ route('user.menu') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Daftar Menu</a>
                    
                    <div class="flex items-center gap-4 border-l border-gray-200 pl-6">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-sm font-bold text-gray-700 hover:text-blue-600 transition group">
                            Halo, {{ auth()->user()->name }}
                            <div class="bg-gray-100 p-1.5 rounded-full group-hover:bg-blue-100 transition">
                                <svg class="w-5 h-5 text-gray-500 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow py-12 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-10 gap-4 bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900">Top 10 Rekomendasi Makanan Hemat</h2>
                    <p class="mt-2 text-gray-500 text-sm">Menampilkan 10 menu terbaik berdasarkan prioritas kriteria yang kamu pilih.</p>
                </div>
                <a href="{{ route('user.menu') }}" class="flex items-center justify-center px-6 py-3 bg-blue-50 text-blue-600 rounded-xl font-bold hover:bg-blue-600 hover:text-white transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Ubah Filter
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($matrix as $row)
                @php $isFirst = $loop->first; @endphp

                <div onclick="openModal(this)" 
                     data-nama="{{ $row['nama_menu'] }}" 
                     data-harga="{{ number_format($row['C1'], 0, ',', '.') }}" 
                     data-kategori="{{ $row['kategori'] ?? 'Umum' }}" 
                     data-warung="{{ $row['nama_tempat'] }}" 
                     data-alamat="{{ $row['alamat'] ?? 'Alamat tidak tersedia' }}"
                     data-rating="{{ $row['rating_asli'] }}" 
                     data-ulasan="{{ $row['jumlah_ulasan'] }}" 
                     data-jarak="{{ $row['C2'] }}" 
                     data-foto="{{ $row['foto'] ? asset('storage/' . $row['foto']) : '' }}"
                     class="block bg-white rounded-2xl border {{ $isFirst ? 'border-yellow-400 ring-2 ring-yellow-100' : 'border-gray-100' }} overflow-hidden hover:shadow-xl transition duration-300 flex flex-col relative group cursor-pointer hover:-translate-y-1">
                    
                    <div class="absolute top-3 left-3 z-10 {{ $isFirst ? 'bg-gradient-to-br from-yellow-400 to-orange-500 text-white shadow-md' : 'bg-white/90 text-gray-700 shadow-sm' }} w-8 h-8 rounded-full flex items-center justify-center font-black text-sm border-2 border-white">
                        #{{ $loop->iteration }}
                    </div>

                    <div class="h-48 w-full bg-gray-100 relative overflow-hidden">
                        @if($row['foto'])
                            <img src="{{ asset('storage/' . $row['foto']) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <span class="text-xs font-bold uppercase">Tanpa Foto</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-5 flex-1 flex flex-col">
                        <p class="text-[10px] font-bold text-gray-400 uppercase truncate">{{ $row['nama_tempat'] }}</p>
                        <h3 class="text-lg font-extrabold text-gray-900 mb-3 truncate group-hover:text-blue-600 transition">{{ $row['nama_menu'] }}</h3>
                        
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-lg font-black text-gray-900">Rp {{ number_format($row['C1'], 0, ',', '.') }}</span>
                            <span class="text-xs font-bold text-yellow-600 bg-yellow-50 px-2 py-1 rounded-md">⭐ {{ $row['rating_asli'] }}</span>
                        </div>

                        <div class="mt-auto pt-3 border-t border-gray-50 flex justify-between items-center text-xs text-gray-500 font-medium">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                {{ $row['C2'] }} km
                            </span>
                            <span class="text-blue-600 font-bold group-hover:translate-x-1 transition flex items-center">
                                Lihat Detail <span class="ml-1">&rarr;</span>
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </main>

    <footer class="bg-gray-900 text-white py-8 mt-auto relative z-10">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-400">
            © 2026 Sistem Rekomendasi Makanan Hemat Kota Malang.
        </div>
    </footer>

    <div id="menuModal" class="fixed inset-0 z-[100] invisible flex items-center justify-center px-4">
        <div id="modalOverlay" onclick="closeModal()" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 cursor-pointer"></div>

        <div id="modalContent" class="bg-white rounded-[2rem] w-full max-w-md overflow-hidden shadow-2xl transform scale-95 opacity-0 transition-all duration-300 relative z-10 flex flex-col max-h-[90vh]">
            
            <button onclick="closeModal()" class="absolute top-4 right-4 bg-white/80 backdrop-blur text-gray-900 p-2 rounded-full hover:bg-gray-100 transition z-20 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="h-64 w-full bg-gray-50 relative shrink-0 border-b border-gray-100">
                <img id="modalImage" src="" class="w-full h-full object-cover hidden">
                <div id="modalNoImage" class="w-full h-full flex flex-col items-center justify-center text-gray-300 hidden">
                    <svg class="w-14 h-14 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-xs font-bold uppercase tracking-widest opacity-50">Tanpa Foto</span>
                </div>
            </div>

            <div class="p-6 overflow-y-auto custom-scrollbar">
                
                <div class="flex justify-between items-start mb-4">
                    <div class="pr-4">
                        <span id="modalKategori" class="inline-block px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest rounded-lg mb-2"></span>
                        <h3 id="modalNama" class="text-2xl font-extrabold text-gray-900 leading-tight"></h3>
                    </div>
                    <p id="modalHarga" class="text-xl font-black text-gray-900 mt-1 shrink-0"></p>
                </div>

                <hr class="border-gray-100 my-5">

                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Informasi Tempat Makan</h4>
                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                    
                    <div class="flex items-center gap-3 mb-3">
                        <div class="bg-red-100 text-red-500 p-2 rounded-xl shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        </div>
                        <div>
                            <p id="modalWarung" class="font-bold text-gray-900 text-base leading-tight"></p>
                            <p class="text-xs font-semibold text-gray-500 mt-0.5">Jarak: <span id="modalJarak" class="text-blue-600 font-bold"></span> km dari lokasimu</p>
                        </div>
                    </div>
                    
                    <p id="modalAlamat" class="text-xs text-gray-600 mb-4 leading-relaxed border-l-2 border-gray-200 pl-3 ml-2"></p>
                    
                    <div class="flex items-center gap-2">
                        <span class="flex items-center text-xs font-bold text-yellow-600 bg-yellow-100 border border-yellow-200 px-2 py-1 rounded-md shadow-sm">
                            ⭐ <span id="modalRating" class="ml-1"></span>
                        </span>
                        <span class="text-xs text-gray-500 font-medium">(<span id="modalUlasan" class="font-bold"></span> Ulasan)</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function openModal(element) {
            const modal = document.getElementById('menuModal');
            const overlay = document.getElementById('modalOverlay');
            const content = document.getElementById('modalContent');

            // Set Info Menu
            document.getElementById('modalNama').innerText = element.dataset.nama;
            document.getElementById('modalHarga').innerText = 'Rp ' + element.dataset.harga;
            
            
            // Set Info Tempat Makan (Baru)
            document.getElementById('modalWarung').innerText = element.dataset.warung;
            document.getElementById('modalAlamat').innerText = element.dataset.alamat;
            document.getElementById('modalRating').innerText = element.dataset.rating;
            document.getElementById('modalUlasan').innerText = element.dataset.ulasan;
            document.getElementById('modalJarak').innerText = element.dataset.jarak;

            // Set Foto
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

            // Tampilkan Modal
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
            setTimeout(() => {
                modal.classList.add('invisible');
            }, 300);
        }
    </script>
</body>
</html>