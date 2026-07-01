<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuMakanan; // WAJIB DITAMBAHKAN AGAR TIDAK ERROR CLASS NOT FOUND
use App\Models\Kriteria;
class UserController extends Controller
{
    // Fungsi untuk menampilkan halaman beranda/dashboard user
    public function index()
    {
        // Mengarahkan ke file view di dalam folder resources/views/user/dashboard.blade.php
        return view('user.dashboard');
    }

    // Fungsi untuk menampilkan halaman Daftar Semua Menu
    public function menu()
{
    $menus = MenuMakanan::with('tempatMakan')->paginate(36);
    
    // Tarik data kriteria agar bisa dimunculkan di dalam sidebar filter
    $kriterias = Kriteria::whereIn('kode_kriteria', ['C1', 'C2', 'C3'])->orderBy('kode_kriteria', 'asc')->get();
    
    return view('user.menu.index', compact('menus', 'kriterias'));
}

}