<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Kriteria;
use App\Models\MenuMakanan;
use App\Models\TempatMakan;

class PengujianController extends Controller
{
    // 1. Menampilkan Halaman Form Pengujian
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $kriterias = Kriteria::orderBy('kode_kriteria', 'asc')->get();

        return view('admin.pengujian.index', compact('settings', 'kriterias'));
    }

    // 2. Fungsi Matematika: Rumus Haversine (Menghitung Jarak dalam Kilometer)
    private function hitungHaversine($lat1, $lon1, $lat2, $lon2) 
    {
        $earth_radius = 6371; // Jari-jari bumi dalam kilometer

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * asin(sqrt($a));
        $jarak = $earth_radius * $c;

        return round($jarak, 2); // Dibulatkan 2 angka di belakang koma
    }

    // 3. Fungsi Utama: Eksekusi Algoritma VIKOR
    public function hitung(Request $request)
    {
        // --- TAHAP 1: TANGKAP INPUT & NORMALISASI BOBOT DINAMIS ---
        $latUser = $request->latitude;
        $lngUser = $request->longitude;
        $kategori = $request->kategori; // Menangkap Kategori
        $inputBobot = $request->kriteria; // Array ['C1'=>5, 'C2'=>4, 'C3'=>3]

        $totalPoin = array_sum($inputBobot);
        $weights = [];
        foreach ($inputBobot as $kode => $nilai) {
            $weights[$kode] = $nilai / $totalPoin; // Bobot Normalisasi (W)
        }

       // --- TAHAP 2: FILTER KATEGORI & HITUNG WEIGHTED RATING ---
        $query = MenuMakanan::with('tempatMakan');
        if ($kategori) {
            $query->where('kategori', $kategori);
        }
        $menus = $query->get();
        
        if ($menus->count() < 2) {
            return back()->with('error', 'Data menu pada kategori ini terlalu sedikit untuk diranking.');
        }

        $semuaTempat = TempatMakan::all();
        $C = $semuaTempat->avg('rating_tempat') ?? 0;
        $m = $semuaTempat->avg('jumlah_rating') ?? 1;

        $matrix = []; 
        foreach ($menus as $menu) {
            $tempat = $menu->tempatMakan;

            if (!$tempat || !$tempat->latitude || !$tempat->longitude) continue;

            $jarak = $this->hitungHaversine($latUser, $lngUser, $tempat->latitude, $tempat->longitude);

            $v = $tempat->jumlah_rating ?? 0;
            $R = $tempat->rating_tempat ?? 0;

            $wr = ($v + $m) > 0 ? (($v / ($v + $m)) * $R) + (($m / ($v + $m)) * $C) : 0;
            
            $matrix[] = [
                'id_menu' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'nama_tempat' => $tempat->nama_tempat,
                'foto' => $menu->gambar,
                'kategori' => $menu->kategori,
                'C1' => $menu->harga,          
                'C2' => $jarak,                
                'C3' => round($wr, 2) 
            ];
        }
    
        
        // --- TAHAP 3: ALGORITMA VIKOR ---
        
        // A. Cari Nilai F* (Terbaik) dan F- (Terburuk)
        $f_star = [
            'C1' => min(array_column($matrix, 'C1')), // Cost -> Cari termurah
            'C2' => min(array_column($matrix, 'C2')), // Cost -> Cari terdekat
            'C3' => max(array_column($matrix, 'C3'))  // Benefit -> Cari rating tertinggi
        ];

        $f_min = [
            'C1' => max(array_column($matrix, 'C1')), 
            'C2' => max(array_column($matrix, 'C2')), 
            'C3' => min(array_column($matrix, 'C3'))  
        ];

        // B. Hitung Nilai S (Utility Measure) dan R (Regret Measure)
        $S = [];
        $R = [];
        foreach ($matrix as $key => $row) {
            $s_val = 0;
            $r_arr = [];

            foreach (['C1', 'C2', 'C3'] as $c) {
                $pembagi = ($f_star[$c] - $f_min[$c]);
                // Cegah error Division by Zero jika semua menu nilainya sama
                $jarak_f = $pembagi != 0 ? ($f_star[$c] - $row[$c]) / $pembagi : 0; 
                
                $nilai_sr = $weights[$c] * abs($jarak_f);
                $s_val += $nilai_sr;
                $r_arr[] = $nilai_sr;
            }

            $matrix[$key]['S'] = round($s_val, 4);
            $matrix[$key]['R'] = round(max($r_arr), 4);
            $S[] = $s_val;
            $R[] = max($r_arr);
        }

        // C. Hitung Nilai Q (Indeks VIKOR)
        $S_star = min($S); 
        $S_min = max($S);
        $R_star = min($R); 
        $R_min = max($R);
        $v_param = 0.5; // Konstanta kesepakatan maksimum

        foreach ($matrix as $key => $row) {
            $term1 = ($S_min - $S_star) != 0 ? $v_param * (($row['S'] - $S_star) / ($S_min - $S_star)) : 0;
            $term2 = ($R_min - $R_star) != 0 ? (1 - $v_param) * (($row['R'] - $R_star) / ($R_min - $R_star)) : 0;
            
            $matrix[$key]['Q'] = round($term1 + $term2, 4);
        }

        // D. Perankingan (Sortir berdasarkan nilai Q terkecil / Ascending)
        usort($matrix, function($a, $b) {
            return $a['Q'] <=> $b['Q'];
        });

        // --- TAHAP 4: KIRIM HASIL KE VIEW ---
        $data_proses = [
            'weights' => $weights,
            'f_star' => $f_star,
            'f_min' => $f_min,
            'S_star' => $S_star,
            'S_min' => $S_min,
            'R_star' => $R_star,
            'R_min' => $R_min
        ];

        return view('admin.pengujian.hasil', compact('matrix', 'data_proses', 'C', 'm', 'kategori'));
    }
}