<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\Setting;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        // 1. Ambil data kriteria
        $kriterias = Kriteria::orderBy('kode_kriteria', 'asc')->get();

        // 2. Ambil data pengaturan poin Likert
        $settings = Setting::pluck('value', 'key')->toArray();
        $defaults = [
            'point_sangat_penting' => 5,
            'point_penting' => 4,
            'point_cukup_penting' => 3,
            'point_kurang_penting' => 2,
            'point_tidak_penting' => 1,
        ];

        return view('admin.kriteria.index', compact('kriterias', 'settings', 'defaults'));
    }

    // Fungsi baru khusus untuk menyimpan form poin Likert
    public function updateSkala(Request $request)
    {
        $data = $request->except('_token');

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Poin Skala Likert berhasil diperbarui!');
    }

    public function create()
    {
        return view('admin.kriteria.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kriteria' => 'required|string|max:10|unique:kriteria,kode_kriteria',
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0|max:1', // Bobot biasanya pecahan (misal 0.25)
            'jenis' => 'required|in:benefit,cost',
        ]);

        Kriteria::create($validated);
        return redirect()->route('admin.kriteria.index')->with('success', 'Data Kriteria berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view('admin.kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kode_kriteria' => 'required|string|max:10|unique:kriteria,kode_kriteria,'.$id,
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0|max:1',
            'jenis' => 'required|in:benefit,cost',
        ]);

        // <--- TAMBAHKAN BARIS INI: Ambil ID Admin yang sedang login untuk riwayat update
        $validated['updated_by'] = auth()->id();

        $kriteria = Kriteria::findOrFail($id);
        $kriteria->update($validated);
        
        return redirect()->route('admin.kriteria.index')->with('success', 'Data Kriteria berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Kriteria::findOrFail($id)->delete();
        return redirect()->route('admin.kriteria.index')->with('success', 'Kriteria berhasil dihapus!');
    }
}