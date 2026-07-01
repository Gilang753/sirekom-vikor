<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuMakanan;
use App\Models\TempatMakan;
use App\Models\Kriteria;
use App\Models\Setting;

class RekomendasiController extends Controller
{
    // 1. Menampilkan Form Pencarian
    public function index()
    {
        $kriterias = Kriteria::whereIn('kode_kriteria', ['C1', 'C2', 'C3'])->orderBy('kode_kriteria', 'asc')->get();
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('user.rekomendasi.index', compact('kriterias', 'settings'));
    }

    // 2. Rumus Haversine untuk Jarak (Km)
    private function hitungHaversine($lat1, $lon1, $lat2, $lon2)
    {
        $earth_radius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * asin(sqrt($a));
        return $earth_radius * $c;
    }

    // 3. Proses Eksekusi VIKOR
    public function hitung(Request $request)
    {
        // A. Ambil Input User (Hanya Kategori, GPS, dan Bobot)
        $latUser = $request->latitude;
        $lngUser = $request->longitude;
        $kategori = $request->kategori;
        $inputBobot = $request->kriteria;

        // B. Normalisasi Bobot Kriteria (W)
        $totalPoin = array_sum($inputBobot);
        $weights = [];
        foreach ($inputBobot as $kode => $nilai) {
            $weights[$kode] = $nilai / $totalPoin;
        }

        // C. Pengumpulan Semua Alternatif
        $query = MenuMakanan::with('tempatMakan');
        if ($kategori) {
            $query->where('kategori', $kategori);
        }
        $menusRaw = $query->get();

        // Variabel untuk Bayesian Average (Weighted Rating)
        $semuaTempat = TempatMakan::all();
        $C_GlobalRating = $semuaTempat->avg('rating_tempat') ?? 0;
        $m_MinUlasan = $semuaTempat->avg('jumlah_rating') ?? 1;

        $matrix = [];
        foreach ($menusRaw as $menu) {
            $tempat = $menu->tempatMakan;
            if (!$tempat) continue;

            $jarak = $this->hitungHaversine($latUser, $lngUser, $tempat->latitude, $tempat->longitude);

            // Hitung Weighted Rating (C3)
            $v = $tempat->jumlah_rating ?? 0;
            $R = $tempat->rating_tempat ?? 0;
            $wr = ($v + $m_MinUlasan) > 0 ? (($v / ($v + $m_MinUlasan)) * $R) + (($m_MinUlasan / ($v + $m_MinUlasan)) * $C_GlobalRating) : 0;

            // Masukkan semua data ke matriks tanpa filter WHERE
            $matrix[] = [
                'id_menu' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'nama_tempat' => $tempat->nama_tempat,
                'foto' => $menu->gambar,
                'kategori' => $menu->kategori,
                'alamat' => $tempat->alamat,
                'rating_asli' => $tempat->rating_tempat ?? 0,
                'jumlah_ulasan' => $tempat->jumlah_rating ?? 0,
                'C1' => $menu->harga,
                'C2' => round($jarak, 2),
                'C3' => round($wr, 2)
            ];
        }

        if (count($matrix) < 2) {
            return back()->with('error', 'Data menu tidak cukup untuk direkomendasikan.');
        }

        // D. Perhitungan VIKOR (F*, F-, S, R, Q)
        $f_star = [
            'C1' => min(array_column($matrix, 'C1')), // Cost
            'C2' => min(array_column($matrix, 'C2')), // Cost
            'C3' => max(array_column($matrix, 'C3'))  // Benefit
        ];
        $f_min = [
            'C1' => max(array_column($matrix, 'C1')),
            'C2' => max(array_column($matrix, 'C2')),
            'C3' => min(array_column($matrix, 'C3'))
        ];
        $S_list = []; $R_list = [];
        foreach ($matrix as $key => $row) {
            $s_total = 0; $r_max = 0;
            foreach (['C1', 'C2', 'C3'] as $c) {
                $pembagi = ($f_star[$c] - $f_min[$c]);
                $norm = $pembagi != 0 ? abs(($f_star[$c] - $row[$c]) / $pembagi) : 0;
                $weighted_norm = $weights[$c] * $norm;
                
                $s_total += $weighted_norm;
                if ($weighted_norm > $r_max) $r_max = $weighted_norm;
            }
            $matrix[$key]['S'] = $s_total;
            $matrix[$key]['R'] = $r_max;
            $S_list[] = $s_total;
            $R_list[] = $r_max;
        }
        $S_star = min($S_list); $S_min = max($S_list);
        $R_star = min($R_list); $R_min = max($R_list);
        $v_param = 0.5;
        foreach ($matrix as $key => $row) {
            $term_s = ($S_min - $S_star) != 0 ? ($row['S'] - $S_star) / ($S_min - $S_star) : 0;
            $term_r = ($R_min - $R_star) != 0 ? ($row['R'] - $R_star) / ($R_min - $R_star) : 0;
            $matrix[$key]['Q'] = round(($v_param * $term_s) + ((1 - $v_param) * $term_r), 4);
        }
        // E. Sorting Berdasarkan Q Terkecil (Peringkat 1 di atas)
        usort($matrix, function($a, $b) {
            return $a['Q'] <=> $b['Q'];
        });

        // F. Diversifikasi Hasil: Batasi maksimal menu dari warung yang sama
        $filteredMatrix = [];
        $tempatCount = [];
        $limitPerTempat = 2; // Ubah jadi 1 jika ingin 10 menu dari 10 warung yang berbeda sama sekali

        foreach ($matrix as $row) {
            $namaTempat = $row['nama_tempat'];
            
            // Hitung sudah berapa kali warung ini masuk ke list rekomendasi
            if (!isset($tempatCount[$namaTempat])) {
                $tempatCount[$namaTempat] = 0;
            }

            // Jika warung belum melewati batas limit, masukkan ke list final
            if ($tempatCount[$namaTempat] < $limitPerTempat) {
                $filteredMatrix[] = $row;
                $tempatCount[$namaTempat]++;
            }

            // Hentikan pencarian jika list final sudah mencapai 10 menu
            if (count($filteredMatrix) >= 10) {
                break;
            }
        }

        // Timpa matrix lama dengan hasil yang sudah disaring
        $matrix = $filteredMatrix;

        return view('user.rekomendasi.hasil', compact('matrix'));
    }
}