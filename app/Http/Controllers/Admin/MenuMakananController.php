<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuMakanan;
use App\Models\TempatMakan;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuMakananController extends Controller
{
    public function index(Request $request)
    {
        // 1. Tangkap kata kunci pencarian dari URL
        $search = $request->input('search');

        // 2. Siapkan query dasar
        $query = MenuMakanan::with('tempatMakan');

        // 3. Jika ada kata kunci, lakukan filter (Berdasarkan Nama Menu ATAU Nama Warung)
        if ($search) {
            $query->where('nama_menu', 'like', '%' . $search . '%');
        }

        // 4. Eksekusi query dengan urutan dan pagination
        // withQueryString() sangat penting agar saat pindah halaman (pagination), kata kunci tidak hilang
        $menus = $query->orderBy('tempat_makan_id', 'asc')
                       ->orderBy('harga', 'asc')
                       ->orderBy('id', 'asc') // <--- TAMBAHKAN BARIS INI
                       ->paginate(500)
                       ->withQueryString();

        return view('admin.menu-makanan.index', compact('menus'));
    }

// Menampilkan halaman form tambah menu
    public function create()
    {
        // Kita butuh mengambil data warung untuk ditampilkan di pilihan Dropdown
        $tempatMakans = TempatMakan::orderBy('nama_tempat', 'asc')->get();
        return view('admin.menu-makanan.create', compact('tempatMakans'));
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tempat_makan_id' => 'required|exists:tempat_makan,id',
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string',
            'harga' => 'required|integer|min:0',
            'jumlah_terjual' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('menu_gambar', 'public');
        }

        // <--- TAMBAHKAN BARIS INI: Ambil ID Admin yang sedang login
        $validated['created_by'] = auth()->id();

        MenuMakanan::create($validated);

        return redirect()->route('admin.menu-makanan.index')->with('success', 'Menu Makanan berhasil ditambahkan!');
    }

    // Menampilkan halaman edit menu
    public function edit($id)
    {
        $menu = MenuMakanan::findOrFail($id);
        $tempatMakans = \App\Models\TempatMakan::orderBy('nama_tempat', 'asc')->get();
        
        return view('admin.menu-makanan.edit', compact('menu', 'tempatMakans'));
    }

    // Memproses perubahan data menu
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tempat_makan_id' => 'required|exists:tempat_makan,id',
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string',
            'harga' => 'required|integer|min:0',
            'jumlah_terjual' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $menu = MenuMakanan::findOrFail($id);
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('menu_gambar', 'public');
        }

        $menu->update($validated);

        return redirect()->route('admin.menu-makanan.index')->with('success', 'Menu Makanan berhasil diperbarui!');
    }

    // Menghapus menu
    public function destroy($id)
    {
        $menu = MenuMakanan::findOrFail($id);
        $menu->delete();

        return redirect()->route('admin.menu-makanan.index')->with('success', 'Menu Makanan berhasil dihapus!');
    }
}