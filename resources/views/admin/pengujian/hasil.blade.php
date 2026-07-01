@extends('layouts.admin')

@section('title', 'Hasil Rekomendasi VIKOR - HemEats')
@section('header_title', 'Hasil Perhitungan Sistem')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <a href="{{ route('admin.pengujian.index') }}" class="text-gray-500 hover:text-blue-600 font-bold flex items-center transition bg-white md:bg-transparent px-4 py-2 md:p-0 rounded-xl md:rounded-none shadow-sm md:shadow-none border border-gray-100 md:border-none">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Pengaturan
    </a>
</div>

<div class="bg-blue-50 border border-blue-100 rounded-3xl p-5 md:p-6 mb-8 shadow-sm">
    <h3 class="text-blue-800 font-black text-base md:text-lg mb-4 uppercase tracking-wider">Parameter Pengujian Aktif</h3>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 md:gap-4">
        <div class="bg-white p-3 md:p-4 rounded-2xl shadow-sm border border-blue-50 hover:shadow-md transition">
            <p class="text-[10px] md:text-xs text-gray-400 font-bold uppercase mb-1">Kategori</p>
            <p class="text-sm font-black text-gray-800 truncate">{{ $kategori ? $kategori : 'Semua Kategori' }}</p>
        </div>
        <div class="bg-white p-3 md:p-4 rounded-2xl shadow-sm border border-blue-50 hover:shadow-md transition">
            <p class="text-[10px] md:text-xs text-gray-400 font-bold uppercase mb-1">Rata Rating (C)</p>
            <p class="text-sm md:text-lg font-black text-amber-500">⭐ {{ number_format($C, 2) }}</p>
        </div>
        <div class="bg-white p-3 md:p-4 rounded-2xl shadow-sm border border-blue-50 hover:shadow-md transition">
            <p class="text-[10px] md:text-xs text-gray-400 font-bold uppercase mb-1">Batas Ulasan (m)</p>
            <p class="text-sm md:text-lg font-black text-gray-800">{{ number_format($m, 0) }} <span class="text-[10px] md:text-xs font-normal text-gray-500">Ulasan</span></p>
        </div>
        @foreach($data_proses['weights'] as $kode => $bobot)
        <div class="bg-white p-3 md:p-4 rounded-2xl shadow-sm border border-blue-50 hover:shadow-md transition">
            <p class="text-[10px] md:text-xs text-gray-400 font-bold uppercase mb-1">Bobot {{ $kode }}</p>
            <p class="text-sm md:text-lg font-black text-blue-600">{{ round($bobot, 4) }}</p>
        </div>
        @endforeach
    </div>
</div>

<details class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden group mb-8">
    <summary class="p-5 md:p-6 cursor-pointer font-bold text-gray-700 flex justify-between items-center hover:bg-gray-50 transition outline-none">
        <span class="flex items-center text-sm md:text-base">
            Lihat Nilai Ideal & Batasan Ekstraksi Global (F*, F-, S*, R*)
        </span>
        <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7-7-7-7"></path></svg>
    </summary>
    <div class="p-5 md:p-6 border-t border-gray-100 bg-gray-50/50">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h4 class="font-bold text-gray-800 mb-3 text-sm uppercase">1. Nilai F* (Terbaik) & F- (Terburuk)</h4>
                <table class="w-full text-left text-sm bg-white rounded-xl overflow-hidden border border-gray-200">
                    <thead class="bg-gray-100 text-gray-600">
                        <tr><th class="p-3">Kriteria</th><th class="p-3">F* (Best)</th><th class="p-3">F- (Worst)</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach(['C1', 'C2', 'C3'] as $c)
                        <tr>
                            <td class="p-3 font-bold">{{ $c }}</td>
                            <td class="p-3 text-emerald-600 font-bold">{{ $data_proses['f_star'][$c] }}</td>
                            <td class="p-3 text-red-500 font-bold">{{ $data_proses['f_min'][$c] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>
                <h4 class="font-bold text-gray-800 mb-3 text-sm uppercase">2. Batas Utility (S) & Regret (R)</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-xl border border-gray-200">
                        <p class="text-xs text-gray-500 font-bold">S* (Terkecil)</p>
                        <p class="text-lg font-black text-gray-800">{{ round($data_proses['S_star'], 4) }}</p>
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-gray-200">
                        <p class="text-xs text-gray-500 font-bold">S- (Terbesar)</p>
                        <p class="text-lg font-black text-gray-800">{{ round($data_proses['S_min'], 4) }}</p>
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-gray-200">
                        <p class="text-xs text-gray-500 font-bold">R* (Terkecil)</p>
                        <p class="text-lg font-black text-gray-800">{{ round($data_proses['R_star'], 4) }}</p>
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-gray-200">
                        <p class="text-xs text-gray-500 font-bold">R- (Terbesar)</p>
                        <p class="text-lg font-black text-gray-800">{{ round($data_proses['R_min'], 4) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</details>

<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="p-5 md:p-6 border-b border-gray-100 bg-emerald-50/30 flex justify-between items-center">
        <div>
            <h2 class="text-xl md:text-2xl font-black text-gray-900">Hasil Rekomendasi Menu</h2>
            <p class="text-xs md:text-sm text-gray-500 mt-1">Diurutkan berdasarkan nilai Q terkecil (Terbaik).</p>
        </div>
    </div>
    
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse min-w-[900px]">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-[10px] md:text-xs uppercase tracking-wider">
                    <th class="px-4 py-3 md:px-6 md:py-4 font-bold border-b border-gray-100 text-center w-12 md:w-16">Rank</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-bold border-b border-gray-100">Menu & Tempat</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-bold border-b border-gray-100 text-right">Harga (C1)</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-bold border-b border-gray-100 text-right">Jarak (C2)</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-bold border-b border-gray-100 text-center">Rating (C3)</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-bold border-b border-gray-100 text-center text-blue-600">Nilai S</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-bold border-b border-gray-100 text-center text-red-500">Nilai R</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-bold border-b border-gray-100 text-center text-emerald-600">Nilai Q</th>
                    <th class="px-4 py-3 md:px-6 md:py-4 font-bold border-b border-gray-100 text-center">Buktikan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @php $rank = 1; @endphp
                @foreach($matrix as $row)
                
                @php
                    $div1 = abs($data_proses['f_star']['C1'] - $data_proses['f_min']['C1']);
                    $n1 = $div1 == 0 ? 0 : abs($data_proses['f_star']['C1'] - $row['C1']) / $div1;
                    $wn1 = $data_proses['weights']['C1'] * $n1;

                    $div2 = abs($data_proses['f_star']['C2'] - $data_proses['f_min']['C2']);
                    $n2 = $div2 == 0 ? 0 : abs($data_proses['f_star']['C2'] - $row['C2']) / $div2;
                    $wn2 = $data_proses['weights']['C2'] * $n2;

                    $div3 = abs($data_proses['f_star']['C3'] - $data_proses['f_min']['C3']);
                    $n3 = $div3 == 0 ? 0 : abs($data_proses['f_star']['C3'] - $row['C3']) / $div3;
                    $wn3 = $data_proses['weights']['C3'] * $n3;

                    $divS = ($data_proses['S_min'] - $data_proses['S_star']);
                    $qPartS = $divS == 0 ? 0 : ($row['S'] - $data_proses['S_star']) / $divS;

                    $divR = ($data_proses['R_min'] - $data_proses['R_star']);
                    $qPartR = $divR == 0 ? 0 : ($row['R'] - $data_proses['R_star']) / $divR;
                @endphp

                <tr class="hover:bg-emerald-50/20 transition group {{ $rank == 1 ? 'bg-yellow-50/50' : '' }}">
                    <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                        @if($rank == 1)
                            <span class="w-6 h-6 md:w-8 md:h-8 rounded-full bg-yellow-400 text-white text-xs md:text-base font-black flex items-center justify-center shadow-lg shadow-yellow-200 mx-auto">1</span>
                        @elseif($rank == 2)
                            <span class="w-6 h-6 md:w-8 md:h-8 rounded-full bg-gray-300 text-gray-700 text-xs md:text-base font-black flex items-center justify-center shadow-md mx-auto">2</span>
                        @elseif($rank == 3)
                            <span class="w-6 h-6 md:w-8 md:h-8 rounded-full bg-orange-300 text-orange-900 text-xs md:text-base font-black flex items-center justify-center shadow-md mx-auto">3</span>
                        @else
                            <span class="text-gray-400 font-bold text-sm">{{ $rank }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 md:px-6 md:py-4">
                        <p class="font-bold text-gray-900 text-sm md:text-base truncate max-w-[150px] md:max-w-none">{{ $row['nama_menu'] }}</p>
                        <p class="text-[10px] md:text-xs text-gray-500 flex items-center mt-0.5 md:mt-1 truncate max-w-[150px] md:max-w-none">
                            <svg class="w-3 h-3 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            {{ $row['nama_tempat'] }}
                        </p>
                    </td>
                    <td class="px-4 py-3 md:px-6 md:py-4 text-right font-bold text-gray-700 text-xs md:text-sm whitespace-nowrap">Rp {{ number_format($row['C1'], 0, ',', '.') }}</td>
                    <td class="px-4 py-3 md:px-6 md:py-4 text-right font-bold text-gray-700 text-xs md:text-sm whitespace-nowrap">{{ $row['C2'] }} km</td>
                    <td class="px-4 py-3 md:px-6 md:py-4 text-center font-bold text-gray-700 text-xs md:text-sm whitespace-nowrap">⭐ {{ $row['C3'] }}</td>
                    
                    <td class="px-4 py-3 md:px-6 md:py-4 text-center font-bold text-blue-600 text-xs md:text-sm">{{ $row['S'] }}</td>
                    <td class="px-4 py-3 md:px-6 md:py-4 text-center font-bold text-red-500 text-xs md:text-sm">{{ $row['R'] }}</td>
                    <td class="px-4 py-3 md:px-6 md:py-4 text-center font-black text-emerald-600 text-sm md:text-lg">{{ $row['Q'] }}</td>
                    
                    <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                        <button type="button" onclick="bukaRumus('{{ $loop->iteration }}')" class="bg-purple-100 text-purple-700 hover:bg-purple-200 px-3 py-1.5 rounded-lg font-bold text-[10px] md:text-xs transition flex items-center justify-center mx-auto whitespace-nowrap shadow-sm cursor-pointer">
                            <svg class="w-3.5 h-3.5 mr-1 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            Lihat Rumus
                        </button>

                        <div id="rumus-data-{{ $loop->iteration }}" class="hidden text-left">
                            <h4 class="font-black text-gray-900 text-lg md:text-xl border-b border-gray-100 pb-3 mb-4">{{ $row['nama_menu'] }} <br><span class="text-sm font-normal text-gray-500">📍 {{ $row['nama_tempat'] }}</span></h4>
                            
                            <div class="bg-orange-50 p-4 rounded-xl border border-orange-200 mb-4 overflow-x-auto custom-scrollbar">
                                <h5 class="text-[11px] md:text-xs font-bold text-orange-800 uppercase tracking-widest mb-2 border-b border-orange-200 pb-1">Fase 1: Pre-Processing Data (C2 & C3)</h5>
                                
                                <p class="font-bold text-orange-900 text-[10px] md:text-xs mt-2">A. Haversine Formula (Jarak / C2)</p>
                                <p class="font-mono text-[9px] md:text-[10px] text-gray-700 whitespace-nowrap">
                                    d = 2r × arcsin(√(sin²(Δφ/2) + cos(φ₁)cos(φ₂)sin²(Δλ/2)))
                                </p>
                                <p class="font-mono text-[10px] md:text-xs text-orange-700 whitespace-nowrap mt-1">
                                    => Jarak Koordinat User ke Lokasi = <span class="font-black">{{ $row['C2'] }} km (C2)</span>
                                </p>

                                <p class="font-bold text-orange-900 text-[10px] md:text-xs mt-4">B. Bayesian Weighted Rating (C3)</p>
                                <p class="font-mono text-[9px] md:text-[10px] text-gray-700 whitespace-nowrap">
                                    WR = (v / (v + m)) × R + (m / (v + m)) × C
                                </p>
                                <p class="font-mono text-[9px] md:text-[10px] text-gray-600 whitespace-nowrap">
                                    *Dimana m={{ $m }} (Batas Ulasan), C={{ number_format($C, 2) }} (Rata-rata Global)
                                </p>
                                <p class="font-mono text-[10px] md:text-xs text-orange-700 whitespace-nowrap mt-1">
                                    => Rating Disesuaikan = <span class="font-black">⭐ {{ $row['C3'] }} (C3)</span>
                                </p>
                            </div>

                            <div class="bg-blue-50 p-4 rounded-xl border border-blue-200 mb-4 overflow-x-auto custom-scrollbar">
                                <h5 class="text-[11px] md:text-xs font-bold text-blue-800 uppercase tracking-widest mb-2 border-b border-blue-200 pb-1">Fase 2: Normalisasi Matriks (VIKOR)</h5>
                                <p class="font-mono text-[10px] md:text-xs text-gray-700 whitespace-nowrap mb-2">
                                    Rumus: N = |F* - X| / |F* - F⁻|
                                </p>
                                
                                <ul class="font-mono text-[10px] md:text-[11px] text-blue-800 space-y-2">
                                    <li>
                                        <strong>[C1] Harga (Cost):</strong><br>
                                        N₁ = |{{ $data_proses['f_star']['C1'] }} - {{ $row['C1'] }}| / {{ $div1 }} = <span class="font-bold">{{ round($n1, 4) }}</span>
                                    </li>
                                    <li>
                                        <strong>[C2] Jarak (Cost):</strong><br>
                                        N₂ = |{{ $data_proses['f_star']['C2'] }} - {{ $row['C2'] }}| / {{ $div2 }} = <span class="font-bold">{{ round($n2, 4) }}</span>
                                    </li>
                                    <li>
                                        <strong>[C3] Rating (Benefit):</strong><br>
                                        N₃ = |{{ $data_proses['f_star']['C3'] }} - {{ $row['C3'] }}| / {{ $div3 }} = <span class="font-bold">{{ round($n3, 4) }}</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-4 overflow-x-auto custom-scrollbar">
                                <h5 class="text-[11px] md:text-xs font-bold text-gray-600 uppercase tracking-widest mb-2 border-b border-gray-200 pb-1">Fase 3: Nilai S (Utility) & R (Regret)</h5>
                                <p class="font-mono text-[10px] md:text-xs text-gray-700 whitespace-nowrap mb-1">
                                    S = Σ (W × N)
                                </p>
                                <p class="font-mono text-[10px] md:text-xs text-gray-800 whitespace-nowrap mb-3">
                                    S = ({{ round($data_proses['weights']['C1'], 3) }} × {{ round($n1, 4) }}) + ({{ round($data_proses['weights']['C2'], 3) }} × {{ round($n2, 4) }}) + ({{ round($data_proses['weights']['C3'], 3) }} × {{ round($n3, 4) }})<br>
                                    S = {{ round($wn1, 4) }} + {{ round($wn2, 4) }} + {{ round($wn3, 4) }} = <span class="font-black text-sm text-blue-600">{{ $row['S'] }}</span>
                                </p>

                                <p class="font-mono text-[10px] md:text-xs text-gray-700 whitespace-nowrap mb-1 mt-4">
                                    R = max (W × N)
                                </p>
                                <p class="font-mono text-[10px] md:text-xs text-gray-800 whitespace-nowrap">
                                    R = max ({{ round($wn1, 4) }}, {{ round($wn2, 4) }}, {{ round($wn3, 4) }}) = <span class="font-black text-sm text-red-500">{{ $row['R'] }}</span>
                                </p>
                            </div>

                            <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-200 overflow-x-auto custom-scrollbar">
                                <h5 class="text-[11px] md:text-xs font-bold text-emerald-800 uppercase tracking-widest mb-2 border-b border-emerald-200 pb-1">Fase 4: Indeks Kompromi (Q Akhir)</h5>
                                <p class="font-mono text-[10px] md:text-xs text-gray-700 whitespace-nowrap mb-1">
                                    Q = v × (S - S*) / (S⁻ - S*) + (1-v) × (R - R*) / (R⁻ - R*)
                                </p>
                                <p class="font-mono text-[10px] md:text-[11px] text-emerald-800 whitespace-nowrap mb-2">
                                    Q = 0.5 × ({{ $row['S'] }} - {{ round($data_proses['S_star'], 4) }}) / ({{ round($data_proses['S_min'], 4) }} - {{ round($data_proses['S_star'], 4) }})<br> 
                                    &nbsp;&nbsp;&nbsp;&nbsp;+ 0.5 × ({{ $row['R'] }} - {{ round($data_proses['R_star'], 4) }}) / ({{ round($data_proses['R_min'], 4) }} - {{ round($data_proses['R_star'], 4) }})
                                </p>
                                <p class="font-mono text-[11px] md:text-xs text-emerald-900 whitespace-nowrap">
                                    Q = 0.5({{ round($qPartS, 4) }}) + 0.5({{ round($qPartR, 4) }}) = <span class="font-black text-xl text-emerald-600 bg-white px-2 py-1 rounded-md shadow-sm ml-1">{{ $row['Q'] }}</span>
                                </p>
                            </div>
                        </div>
                    </td>
                </tr>
                @php $rank++; @endphp
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="rumusModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center px-4">
    <div onclick="tutupRumus()" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity cursor-pointer"></div>
    
    <div class="bg-white rounded-[2rem] w-full max-w-2xl overflow-hidden shadow-2xl relative z-10 flex flex-col max-h-[90vh] animate-[scale-in_0.2s_ease-out]">
        <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-purple-50">
            <h3 class="font-bold text-purple-900 flex items-center text-sm md:text-base">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Transparansi Hitungan Algoritma
            </h3>
            <button onclick="tutupRumus()" class="text-gray-400 hover:text-gray-900 bg-white p-1.5 rounded-full shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div id="rumusBody" class="p-5 md:p-8 overflow-y-auto custom-scrollbar bg-white">
            </div>
    </div>
</div>

<style>
    @keyframes scale-in {
        0% { transform: scale(0.95); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
</style>

<script>
    function bukaRumus(id) {
        const dataElement = document.getElementById('rumus-data-' + id);
        
        if(dataElement) {
            document.getElementById('rumusBody').innerHTML = dataElement.innerHTML;
            document.getElementById('rumusModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        } else {
            console.error('Data rumus tidak ditemukan untuk ID:', id);
        }
    }

    function tutupRumus() {
        document.getElementById('rumusModal').classList.add('hidden');
        document.getElementById('rumusBody').innerHTML = '';
        document.body.style.overflow = 'auto';
    }
</script>
@endsection