@extends('layouts.admin')

@section('title', isset($tempat) ? 'Edit Tempat Makan - HemEats' : 'Tambah Tempat Makan - HemEats')
@section('header_title', isset($tempat) ? 'Edit Data Warung' : 'Tambah Data Warung')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-5 md:p-8 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h2 class="text-xl md:text-2xl font-bold text-gray-900">{{ isset($tempat) ? 'Edit Informasi Tempat Makan' : 'Form Tambah Tempat Makan' }}</h2>
        <a href="{{ route('admin.tempat-makan.index') }}" class="text-gray-600 hover:text-gray-900 font-bold text-sm bg-gray-50 hover:bg-gray-100 border border-gray-200 px-4 py-2 rounded-xl transition self-start sm:self-auto text-center w-full sm:w-auto">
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

        <form action="{{ isset($tempat) ? route('admin.tempat-makan.update', $tempat->id) : route('admin.tempat-makan.store') }}" method="POST" class="space-y-6">
            @csrf
            @if(isset($tempat))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Tempat Makan <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_tempat" value="{{ old('nama_tempat', $tempat->nama_tempat ?? '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition text-sm md:text-base" placeholder="Contoh: Mie Gacoan Suhat">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition text-sm md:text-base" placeholder="Contoh: Jl. Soekarno Hatta No. 12">{{ old('alamat', $tempat->alamat ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Latitude</label>
                    <input type="text" name="latitude" value="{{ old('latitude', $tempat->latitude ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition text-sm md:text-base" placeholder="-7.94582">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Longitude</label>
                    <input type="text" name="longitude" value="{{ old('longitude', $tempat->longitude ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition text-sm md:text-base" placeholder="112.61243">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Rating (0 - 5.0)</label>
                    <input type="number" step="0.1" name="rating_tempat" value="{{ old('rating_tempat', $tempat->rating_tempat ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition text-sm md:text-base" placeholder="4.7">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Jumlah Rating</label>
                    <input type="number" name="jumlah_rating" value="{{ old('jumlah_rating', $tempat->jumlah_rating ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition text-sm md:text-base" placeholder="1500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Jam Buka</label>
                    <input type="text" name="jam_buka" value="{{ old('jam_buka', $tempat->jam_buka ?? '') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition text-sm md:text-base" placeholder="Contoh: Setiap Hari 08:00 - 22:00">
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex flex-col md:flex-row justify-end gap-3 mt-4">
                <a href="{{ route('admin.tempat-makan.index') }}" class="md:hidden w-full text-center text-gray-600 bg-gray-100 hover:bg-gray-200 px-8 py-3.5 rounded-xl font-bold transition">Batal</a>
                <button type="submit" class="w-full md:w-auto bg-blue-600 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    {{ isset($tempat) ? 'Simpan Perubahan' : 'Tambahkan Tempat Makan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection