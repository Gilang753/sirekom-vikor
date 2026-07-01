<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TempatMakan;
use App\Models\MenuMakanan;
use Illuminate\Support\Facades\DB;

class ImportController extends Controller
{
    public function index()
    {
        return view('admin.import.index');
    }

    public function process(Request $request)
    {
        // 1. Validasi file yang diunggah
        $request->validate([
            'file_csv' => 'required|mimes:csv,txt|max:5120', // Maksimal 5MB
        ], [
            'file_csv.required' => 'Silakan pilih file CSV terlebih dahulu.',
            'file_csv.mimes' => 'Format file harus .csv!',
        ]);

        $file = $request->file('file_csv');
        
        // Cek pemisah delimiter secara otomatis (Koma atau Titik Koma)
        $barisPertama = fgets(fopen($file->getPathname(), 'r'));
        $pemisah = strpos($barisPertama, ';') !== false ? ';' : ',';

        $handle = fopen($file->getPathname(), "r");
        
        // 2. Lewati baris pertama (Header / Judul Kolom di Excel)
        fgetcsv($handle, 1000, $pemisah);

        $jumlahMenu = 0;
        $jumlahTempat = 0;

        // Gunakan Database Transaction agar aman (jika error di tengah jalan, data dikembalikan seperti semula)
        DB::beginTransaction();

        try {
            // ========================================================
            // FITUR REPLACE ALL: SAPU BERSIH DATA LAMA SEBELUM IMPORT
            // Semua tempat makan dan menunya akan terhapus lebih dulu
            // ========================================================
            TempatMakan::query()->delete();

            // Mulai membaca file baris demi baris
            while (($data = fgetcsv($handle, 1000, $pemisah)) !== FALSE) {
                
                // PENGAMAN: Lewati baris kosong ATAU baris yang berisi judul "Nama Tempat"
                if (count($data) < 3 || trim($data[1] ?? '') === 'Nama Tempat') {
                    continue; 
                }

                // MAPPING INDEX SESUAI EXCEL:
                // 0:No | 1:Nama Tempat | 2:Nama Menu | 3:Alamat | 4:Lat | 5:Long 
                // 6:Rating | 7:Jml Rating | 8:Harga | 9:Jml Terjual | 10:Jam Buka

                // 1. Ambil data dan ganti koma jadi titik (jaga-jaga jika format Indo)
                $lat = str_replace(',', '.', trim($data[4] ?? ''));
                $long = str_replace(',', '.', trim($data[5] ?? ''));
                $rating = str_replace(',', '.', trim($data[6] ?? ''));

                // 2. BENTENG KEAMANAN ANTI-CRASH
                // Latitude bumi maksimal -90 sampai 90. Jika rusak, jadikan NULL
                if (!is_numeric($lat) || $lat < -90 || $lat > 90) {
                    $lat = null;
                }
                
                // Longitude bumi maksimal -180 sampai 180.
                if (!is_numeric($long) || $long < -180 || $long > 180) {
                    $long = null;
                }
                
                // Rating wajarnya 0 sampai 5.
                if (!is_numeric($rating) || $rating < 0 || $rating > 5) {
                    $rating = null;
                }

                // A. Simpan Tempat Makan (firstOrCreate mengelompokkan menu ke warung yang sama)
                $tempat = TempatMakan::firstOrCreate(
                    ['nama_tempat' => trim($data[1] ?? '')],
                    [
                        'alamat' => trim($data[3] ?? ''),
                        'latitude' => $lat, 
                        'longitude' => $long, 
                        'rating_tempat' => $rating, 
                        'jumlah_rating' => (int) preg_replace('/[^0-9]/', '', $data[7] ?? '0'),
                        'jam_buka' => trim($data[10] ?? ''),
                    ]
                );

                if ($tempat->wasRecentlyCreated) {
                    $jumlahTempat++;
                }

                // B. Simpan Menu Makanannya
                MenuMakanan::create([
                    'tempat_makan_id' => $tempat->id,
                    'nama_menu' => trim($data[2] ?? ''),
                    'harga' => (int) preg_replace('/[^0-9]/', '', $data[8] ?? '0'),
                    'jumlah_terjual' => (int) preg_replace('/[^0-9]/', '', $data[9] ?? '0'),
                ]);

                $jumlahMenu++;
            }
            
            DB::commit(); // Simpan permanen ke database
            fclose($handle);

            return redirect()->route('admin.tempat-makan.index')->with('success', "Data lama berhasil dihapus. Berhasil mengimpor $jumlahTempat Tempat Makan dan $jumlahMenu Menu Makanan secara fresh!");

        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan semua proses (termasuk penghapusan) jika file rusak
            fclose($handle);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengimpor data. Format Excel Anda mungkin tidak sesuai. Error: ' . $e->getMessage());
        }
    }
}