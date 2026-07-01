@extends('layouts.admin')

@section('title', isset($menu) ? 'Edit Menu - HemEats' : 'Tambah Menu - HemEats')
@section('header_title', isset($menu) ? 'Edit Menu Makanan' : 'Tambah Menu Makanan')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-5 md:p-8 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h2 class="text-xl md:text-2xl font-bold text-gray-900">{{ isset($menu) ? 'Edit Informasi Menu' : 'Form Tambah Menu Baru' }}</h2>
        <a href="{{ route('admin.menu-makanan.index') }}" class="text-gray-600 hover:text-gray-900 font-bold text-sm bg-gray-50 hover:bg-gray-100 border border-gray-200 px-4 py-2 rounded-xl transition self-start sm:self-auto text-center w-full sm:w-auto">
            Kembali
        </a>
    </div>

    <div class="p-5 md:p-8">
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl border border-red-100">
                <ul class="list-disc list-inside text-xs md:text-sm font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($menu) ? route('admin.menu-makanan.update', $menu->id) : route('admin.menu-makanan.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
            @csrf
            @if(isset($menu))
                @method('PUT')
            @endif

            <div class="space-y-4 md:space-y-6">
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Tempat Makan / Warung <span class="text-red-500">*</span></label>
                    <select name="tempat_makan_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white text-sm md:text-base">
                        <option value="" disabled {{ !isset($menu) ? 'selected' : '' }}>-- Pilih Tempat Makan --</option>
                        @foreach($tempatMakans as $tempat)
                            <option value="{{ $tempat->id }}" 
                                {{ old('tempat_makan_id', $menu->tempat_makan_id ?? '') == $tempat->id ? 'selected' : '' }}>
                                {{ $tempat->nama_tempat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Menu <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu ?? '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition text-sm md:text-base" placeholder="Contoh: Nasi Goreng Spesial">
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kategori Makanan <span class="text-red-500">*</span></label>
                    <select name="kategori" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white text-sm md:text-base">
                        <option value="" disabled {{ !isset($menu) ? 'selected' : '' }}>-- Pilih Kategori --</option>
                        <option value="Makanan Berat" {{ old('kategori', $menu->kategori ?? '') == 'Makanan Berat' ? 'selected' : '' }}>Makanan Berat</option>
                        <option value="Makanan Ringan" {{ old('kategori', $menu->kategori ?? '') == 'Makanan Ringan' ? 'selected' : '' }}>Makanan Ringan</option>
                    </select>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Harga (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="harga" value="{{ old('harga', $menu->harga ?? '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition text-sm md:text-base" placeholder="Contoh: 15000">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Jumlah Terjual <span class="text-red-500">*</span></label>
                        <input type="number" name="jumlah_terjual" value="{{ old('jumlah_terjual', $menu->jumlah_terjual ?? '0') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition text-sm md:text-base" placeholder="Contoh: 120">
                    </div>

                    <div class="col-span-full mt-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Gambar Menu (Opsional)</label>
                        @if(isset($menu) && $menu->gambar)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="Preview" class="w-24 h-24 object-cover rounded-xl border border-gray-200 shadow-sm">
                            </div>
                        @endif
                        <input type="file" name="gambar" accept="image/*" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white text-xs md:text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs md:file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <p class="text-xs text-gray-500 mt-2">Format: JPG, JPEG, PNG. Maksimal 2MB.</p>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex flex-col md:flex-row justify-end gap-3 mt-4">
                <a href="{{ route('admin.menu-makanan.index') }}" class="md:hidden w-full text-center text-gray-600 bg-gray-100 hover:bg-gray-200 px-8 py-3.5 rounded-xl font-bold transition">Batal</a>
                <button type="submit" class="w-full md:w-auto bg-blue-600 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    {{ isset($menu) ? 'Simpan Perubahan' : 'Tambahkan Menu' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection