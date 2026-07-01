<?php

namespace App\Http\Controllers;
use App\Models\TempatMakan;
use App\Models\MenuMakanan;
use App\Models\Kriteria;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Menghitung total data dari masing-masing tabel
        $totalTempatMakan = TempatMakan::count();
        $totalMenu = MenuMakanan::count();
        $totalKriteria = Kriteria::count();

        // Mengirimkan data hitungan ke view dashboard
        return view('admin.dashboard', compact('totalTempatMakan', 'totalMenu', 'totalKriteria'));
    }

    
}