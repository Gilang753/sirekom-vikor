@extends('layouts.admin')

@section('title', 'Dashboard Admin - HemEats')
@section('header_title', 'Dashboard')

@section('content')
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-10">
    <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900">Selamat datang, {{ Auth::user()->name }}!</h2>
    <p class="mt-2 text-base md:text-lg text-gray-500 leading-relaxed max-w-3xl">Ini adalah halaman Admin untuk mengelola data dan menguji metode VIKOR pada Sistem Rekomendasi HemEats.</p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
        <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl p-6 border border-blue-100 shadow-sm hover:shadow-md transition duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-blue-800 font-bold text-sm md:text-lg uppercase tracking-wider">Total Tempat Makan</h3>
                <div class="p-3 bg-blue-100 text-blue-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
            </div>
            <p class="text-4xl md:text-5xl font-black text-blue-600">{{ $totalTempatMakan }}</p>
        </div>
        
        <div class="bg-gradient-to-br from-emerald-50 to-white rounded-2xl p-6 border border-emerald-100 shadow-sm hover:shadow-md transition duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-emerald-800 font-bold text-sm md:text-lg uppercase tracking-wider">Total Menu</h3>
                <div class="p-3 bg-emerald-100 text-emerald-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <p class="text-4xl md:text-5xl font-black text-emerald-600">{{ number_format($totalMenu, 0, ',', '.') }}</p>
        </div>
        
        <div class="bg-gradient-to-br from-purple-50 to-white rounded-2xl p-6 border border-purple-100 shadow-sm hover:shadow-md transition duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-purple-800 font-bold text-sm md:text-lg uppercase tracking-wider">Kriteria Aktif</h3>
                <div class="p-3 bg-purple-100 text-purple-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
            </div>
            <p class="text-4xl md:text-5xl font-black text-purple-600">{{ $totalKriteria }}</p>
        </div>
    </div>
</div>
@endsection