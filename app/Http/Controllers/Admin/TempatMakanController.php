<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatMakan;
use Illuminate\Http\Request;

class TempatMakanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Tangkap kata kunci pencarian
        $search = $request->input('search');

        // 2. Siapkan query dasar dengan menghitung jumlah menu
        $query = TempatMakan::withCount('menus');

        // 3. Jika ada kata kunci, cari berdasarkan Nama Tempat atau Alamat
        if ($search) {
            $query->where('nama_tempat', 'like', '%' . $search . '%')
                  ->orWhere('alamat', 'like', '%' . $search . '%');
        }

        // 4. Eksekusi query dengan pagination dan simpan kata kunci di URL
        $tempatMakans = $query->latest()
                              ->paginate(10)
                              ->withQueryString();

        return view('admin.tempat-makan.index', compact('tempatMakans'));
    }

// Menampilkan halaman form tambah data
    public function create()
    {
        return view('admin.tempat-makan.create');
    }

    // Memproses penyimpanan data baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tempat' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'rating_tempat' => 'nullable|numeric|min:0|max:5',
            'jumlah_rating' => 'nullable|integer|min:0',
            'jam_buka' => 'nullable|string|max:100',
        ]);

        // <--- TAMBAHKAN BARIS INI: Ambil ID Admin yang sedang login
        $validated['created_by'] = auth()->id(); 

        TempatMakan::create($validated);

        return redirect()->route('admin.tempat-makan.index')->with('success', 'Data Tempat Makan berhasil ditambahkan!');
    }

    // Menampilkan halaman form edit
    public function edit($id)
    {
        $tempat = TempatMakan::findOrFail($id);
        return view('admin.tempat-makan.edit', compact('tempat'));
    }

    // Memproses pembaruan data
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_tempat' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'rating_tempat' => 'nullable|numeric|min:0|max:5',
            'jumlah_rating' => 'nullable|integer|min:0',
            'jam_buka' => 'nullable|string|max:100',
        ]);

        $tempat = TempatMakan::findOrFail($id);
        $tempat->update($validated);

        return redirect()->route('admin.tempat-makan.index')->with('success', 'Data Tempat Makan berhasil diperbarui!');
    }

    // Menghapus data
    public function destroy($id)
    {
        $tempat = TempatMakan::findOrFail($id);
        $tempat->delete();

        return redirect()->route('admin.tempat-makan.index')->with('success', 'Data Tempat Makan berhasil dihapus!');
    }

}