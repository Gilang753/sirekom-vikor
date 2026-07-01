@extends('layouts.admin')

@section('title', isset($kriteria) ? 'Edit Kriteria' : 'Tambah Kriteria')
@section('header_title', isset($kriteria) ? 'Edit Kriteria' : 'Tambah Kriteria')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-8 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-xl font-bold">{{ isset($kriteria) ? 'Edit Data' : 'Tambah Data' }}</h2>
        <a href="{{ route('admin.kriteria.index') }}" class="text-gray-500">Kembali</a>
    </div>

    <div class="p-8">
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl">
                <ul class="list-disc list-inside text-sm font-medium">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($kriteria) ? route('admin.kriteria.update', $kriteria->id) : route('admin.kriteria.store') }}" method="POST" class="space-y-6">
            @csrf
            @if(isset($kriteria)) @method('PUT') @endif

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kode Kriteria <span class="text-red-500">*</span></label>
                <input type="text" name="kode_kriteria" value="{{ old('kode_kriteria', $kriteria->kode_kriteria ?? '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-blue-500" placeholder="Contoh: C1">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kriteria <span class="text-red-500">*</span></label>
                <input type="text" name="nama_kriteria" value="{{ old('nama_kriteria', $kriteria->nama_kriteria ?? '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-blue-500" placeholder="Contoh: Harga">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Bobot (0.01 - 1.0) <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" name="bobot" value="{{ old('bobot', $kriteria->bobot ?? '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-blue-500" placeholder="Contoh: 0.25">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Kriteria <span class="text-red-500">*</span></label>
                <select name="jenis" required class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-blue-500">
                    <option value="" disabled {{ !isset($kriteria) ? 'selected' : '' }}>-- Pilih Jenis --</option>
                    <option value="benefit" {{ old('jenis', $kriteria->jenis ?? '') == 'benefit' ? 'selected' : '' }}>Benefit (Semakin besar semakin baik)</option>
                    <option value="cost" {{ old('jenis', $kriteria->jenis ?? '') == 'cost' ? 'selected' : '' }}>Cost (Semakin kecil semakin baik)</option>
                </select>
            </div>

            <div class="pt-4 text-right">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection