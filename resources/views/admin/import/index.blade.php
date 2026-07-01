@extends('layouts.admin')

@section('title', 'Import Data CSV - HemEats')
@section('header_title', 'Import Data Makanan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    @if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl shadow-sm">
        <div class="flex items-center">
            <svg class="w-6 h-6 text-red-500 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-red-700 font-bold text-sm md:text-base">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 md:p-8 border-b border-gray-100">
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Upload Data Makanan</h2>
            <p class="text-sm md:text-base text-gray-500 mt-2">Pilih file CSV hasil *export* dari Excel yang berisi gabungan data warung dan menu.</p>
        </div>

        <div class="p-5 md:p-8">
            <div class="bg-blue-50/50 rounded-2xl p-4 md:p-6 mb-6 md:mb-8 border border-blue-100">
                <h3 class="font-bold text-blue-800 flex items-start md:items-center mb-3 text-sm md:text-base">
                    <svg class="w-5 h-5 mr-2 shrink-0 mt-0.5 md:mt-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Wajib Perhatikan Urutan Kolom (Dari kiri ke kanan):
                </h3>
                <div class="bg-white p-3 rounded-xl border border-blue-100 font-mono text-xs md:text-sm text-blue-900 overflow-x-auto whitespace-nowrap shadow-inner custom-scrollbar">
                    No., Nama Tempat, Nama Menu, Alamat, Latitude, Longitude, Rating, Jml Rating, Harga, Jml Terjual, Jam Buka
                </div>
                <p class="text-blue-600 text-[10px] md:text-xs mt-3 italic">* Pastikan file disimpan dengan format "CSV (Comma delimited) (*.csv)" di Excel.</p>
            </div>

            <form action="{{ route('admin.import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div class="border-2 border-dashed border-gray-300 rounded-3xl p-8 md:p-12 text-center hover:border-blue-500 hover:bg-blue-50/30 transition-all cursor-pointer group relative" onclick="document.getElementById('file_csv').click()">
                    
                    <input type="file" name="file_csv" id="file_csv" class="hidden" accept=".csv" required onchange="updateFileName(this)">
                    
                    <div class="bg-blue-100 w-16 h-16 md:w-20 md:h-20 rounded-2xl flex items-center justify-center mx-auto mb-4 text-blue-600 group-hover:scale-110 transition duration-300 shadow-sm">
                        <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                    </div>
                    
                    <p id="file-name" class="text-gray-700 font-extrabold text-base md:text-xl px-2">Klik di sini untuk memilih file CSV</p>
                    <p class="text-gray-400 text-xs md:text-sm mt-2">Maksimal ukuran file 5MB</p>
                </div>

                <button type="submit" class="w-full bg-gray-900 text-white py-3.5 md:py-4 rounded-2xl font-extrabold text-base md:text-lg hover:bg-black transition shadow-xl hover:shadow-2xl flex justify-center items-center">
                    <svg class="w-5 h-5 md:w-6 md:h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Mulai Proses Import
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            const textElement = document.getElementById('file-name');
            textElement.innerHTML = `<span class="text-blue-600">File siap:</span> <br class="md:hidden"> ${fileName}`;
        }
    }
</script>
@endsection