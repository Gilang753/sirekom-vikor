@extends('layouts.admin')

@section('title', 'Pengujian VIKOR - HemEats')
@section('header_title', 'Simulasi Perhitungan VIKOR')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<form action="{{ route('admin.pengujian.hitung') }}" method="POST">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-8">
        
        <div class="lg:col-span-2 space-y-4 md:space-y-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 md:p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gray-50/50">
                    <div>
                        <h2 class="text-lg md:text-xl font-bold text-gray-900">1. Tentukan Titik Lokasi</h2>
                        <p class="text-xs md:text-sm text-gray-500 mt-1">Klik pada peta atau ketik manual koordinat untuk menentukan posisi.</p>
                    </div>
                    <button type="button" onclick="getLocation()" class="w-full md:w-auto justify-center bg-blue-100 text-blue-700 px-4 py-2.5 md:py-2 rounded-xl font-bold text-xs hover:bg-blue-200 transition flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Lacak GPS Saya
                    </button>
                </div>
                
                <div id="map" class="h-[300px] md:h-[450px] w-full z-0"></div>

                <div class="p-4 bg-blue-50 flex flex-col md:flex-row items-center justify-center gap-3 md:gap-4 border-t border-blue-100">
                    <div class="flex items-center w-full md:w-auto">
                        <label class="w-12 md:w-auto mr-2 text-xs font-bold text-blue-800 opacity-50 uppercase tracking-widest text-right">Lat:</label>
                        <input type="number" step="any" name="latitude" id="latInput" class="bg-white px-3 py-2 rounded-lg border border-blue-200 text-sm font-mono focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 w-full md:w-36" placeholder="-7.9525" required>
                    </div>
                    <div class="flex items-center w-full md:w-auto">
                        <label class="w-12 md:w-auto mr-2 text-xs font-bold text-blue-800 opacity-50 uppercase tracking-widest text-right">Long:</label>
                        <input type="number" step="any" name="longitude" id="lngInput" class="bg-white px-3 py-2 rounded-lg border border-blue-200 text-sm font-mono focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 w-full md:w-36" placeholder="112.6133" required>
                    </div>
                    <button type="button" onclick="updateMapFromInput()" class="w-full md:w-auto bg-blue-600 text-white px-4 py-2.5 md:py-2 rounded-lg font-bold text-xs hover:bg-blue-700 transition shadow-sm mt-2 md:mt-0">
                        Cek Lokasi
                    </button>
                </div>
            </div>
        </div>

        <div class="space-y-4 md:space-y-8">
            
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 md:p-6">
                <h3 class="text-base md:text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    2. Kategori Makanan
                </h3>
                <div>
                    <label class="block text-[10px] md:text-xs font-bold text-gray-500 mb-2 uppercase">Pilih Kategori</label>
                    <select name="kategori" class="w-full px-4 py-3.5 rounded-2xl bg-gray-50 border border-gray-100 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-50 font-bold text-sm md:text-base">
                        <option value="">Semua Kategori Makanan</option>
                        <option value="Makanan Berat">🍱 Makanan Berat (Kenyang)</option>
                        <option value="Makanan Ringan">🍟 Makanan Ringan (Nyemil)</option>
                    </select>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 md:p-6">
                <h3 class="text-base md:text-lg font-bold text-gray-900 mb-4 md:mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    3. Tingkat Kepentingan
                </h3>
                
                <div class="space-y-4 md:space-y-6">
                    @foreach($kriterias as $k)
                    <div class="bg-gray-50 md:bg-transparent p-3 md:p-0 rounded-xl md:rounded-none">
                        <label class="block text-xs md:text-sm font-extrabold text-gray-700 mb-2 uppercase">{{ $k->nama_kriteria }} ({{ $k->kode_kriteria }})</label>
                        <select name="kriteria[{{ $k->kode_kriteria }}]" class="w-full px-4 py-3 rounded-xl md:rounded-2xl bg-white md:bg-gray-50 border border-gray-100 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 font-semibold text-xs md:text-sm">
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
                </div>

                <button type="submit" class="w-full mt-8 md:mt-10 bg-gray-900 text-white py-4 md:py-5 rounded-2xl md:rounded-3xl font-black text-base md:text-lg hover:bg-black transition shadow-xl md:shadow-2xl shadow-gray-200">
                    JALANKAN PERHITUNGAN
                </button>
            </div>
        </div>
    </div>
</form>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var defaultLat = -7.95778;
    var defaultLng = 112.61219;

    var map = L.map('map').setView([defaultLat, defaultLng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var marker = L.marker([defaultLat, defaultLng], {draggable: true}).addTo(map);

    function updateLocation(lat, lng) {
        var latInput = document.getElementById('latInput');
        var lngInput = document.getElementById('lngInput');
        if(latInput.value != lat) latInput.value = lat;
        if(lngInput.value != lng) lngInput.value = lng;
    }

    updateLocation(defaultLat, defaultLng);

    map.on('click', function(e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;
        marker.setLatLng([lat, lng]);
        updateLocation(lat, lng);
    });

    marker.on('dragend', function(e) {
        var position = marker.getLatLng();
        updateLocation(position.lat, position.lng);
    });

    function updateMapFromInput() {
        var lat = parseFloat(document.getElementById('latInput').value);
        var lng = parseFloat(document.getElementById('lngInput').value);

        if (!isNaN(lat) && !isNaN(lng)) {
            map.setView([lat, lng], 16); 
            marker.setLatLng([lat, lng]); 
        } else {
            alert("Harap masukkan format angka koordinat yang benar.");
        }
    }

    document.getElementById('latInput').addEventListener('change', updateMapFromInput);
    document.getElementById('lngInput').addEventListener('change', updateMapFromInput);

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                map.setView([lat, lng], 16);
                marker.setLatLng([lat, lng]);
                updateLocation(lat, lng);
            }, function() {
                alert("Gagal mengakses lokasi. Pastikan GPS aktif dan izin diberikan.");
            });
        } else {
            alert("Browser tidak mendukung geolokasi.");
        }
    }
</script>
@endsection