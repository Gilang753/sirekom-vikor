@extends('layouts.admin')

@section('title', 'Data Kriteria - HemEats')
@section('header_title', 'Data Kriteria dan Poin Kepentingan')

@section('content')

@if(session('success'))
<div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-xl shadow-sm flex items-center">
    <svg class="w-6 h-6 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
    <span class="font-bold text-sm md:text-base">{{ session('success') }}</span>
</div>
@endif

@php
    $totalBobot = $kriterias->sum('bobot');
@endphp
@if($totalBobot != 1 && $kriterias->count() > 0)
<div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 rounded-xl shadow-sm flex items-start md:items-center">
    <svg class="w-6 h-6 mr-3 shrink-0 mt-0.5 md:mt-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
    <span class="font-medium text-xs md:text-sm"><b>Perhatian:</b> Total bobot default saat ini adalah {{ $totalBobot }}. Dalam VIKOR, sebaiknya bernilai 1.0. (Abaikan jika menggunakan pembobotan dinamis dari user).</span>
</div>
@endif

<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="p-5 md:p-8 border-b border-gray-100 bg-gray-50/50">
        <h2 class="text-xl md:text-2xl font-bold text-gray-900">Daftar Kriteria VIKOR</h2>
        <p class="text-xs md:text-sm text-gray-500 mt-1">Kriteria dasar untuk perhitungan sistem rekomendasi (Bersifat Statis).</p>
    </div>

    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse min-w-[500px]">
            <thead>
                <tr class="text-gray-500 text-[10px] md:text-sm uppercase tracking-wider bg-white">
                    <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100 text-center w-20">Kode</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100">Nama Kriteria</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100 text-center">Bobot Default</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100 text-center">Jenis Atribut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($kriterias as $k)
                <tr class="hover:bg-blue-50/30 transition group">
                    <td class="px-4 py-3 md:px-6 md:py-4 text-center font-extrabold text-blue-600 text-sm md:text-base">{{ $k->kode_kriteria }}</td>
                    <td class="px-4 py-3 md:px-6 md:py-4 font-bold text-gray-900 text-sm md:text-base">{{ $k->nama_kriteria }}</td>
                    <td class="px-4 py-3 md:px-6 md:py-4 text-center font-bold text-gray-700 text-sm md:text-base">{{ $k->bobot }}</td>
                    <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-[10px] md:text-xs font-bold whitespace-nowrap {{ $k->jenis == 'benefit' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-red-100 text-red-700 border border-red-200' }}">
                            {{ strtoupper($k->jenis) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-10 text-center text-gray-500 text-sm md:text-base">Belum ada data kriteria.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="p-5 md:p-6 border-b border-gray-100 bg-gray-50/50">
        <h2 class="text-lg md:text-xl font-bold text-gray-900">Pengaturan Poin Kepentingan (Skala Likert)</h2>
        <p class="text-xs md:text-sm text-gray-500 mt-1">Nilai poin ini akan digunakan untuk menghitung bobot akhir saat mahasiswa memilih tingkat kepentingan kriteria.</p>
    </div>

    <form action="{{ route('admin.kriteria.updateSkala') }}" method="POST" class="p-5 md:p-6">
        @csrf
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 md:gap-4">
            @php
                $labels = [
                    'point_sangat_penting' => 'Sangat Penting',
                    'point_penting' => 'Penting',
                    'point_cukup_penting' => 'Cukup Penting',
                    'point_kurang_penting' => 'Kurang Penting',
                    'point_tidak_penting' => 'Tidak Penting',
                ];
            @endphp

            @foreach($labels as $key => $label)
            <div class="bg-gray-50 md:bg-transparent p-3 md:p-0 rounded-xl md:rounded-none">
                <label class="block text-[10px] md:text-xs font-bold text-gray-700 mb-2 uppercase tracking-wide text-center md:text-left">{{ $label }}</label>
                <input type="number" name="{{ $key }}" 
                       value="{{ $settings[$key] ?? $defaults[$key] }}" 
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none font-bold text-center text-sm md:text-base" required>
            </div>
            @endforeach
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="w-full md:w-auto justify-center bg-gray-900 text-white px-8 py-3.5 md:py-2.5 rounded-xl font-bold hover:bg-black transition shadow-md text-sm md:text-base">
                Simpan Poin Skala
            </button>
        </div>
    </form>
</div>
@endsection