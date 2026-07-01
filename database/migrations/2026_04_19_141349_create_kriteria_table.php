<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk membuat tabel.
     */
    public function up(): void
    {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id();
            
            // Kode kriteria seperti C1, C2. Diberi unique() agar admin tidak bisa membuat kode yang dobel
            $table->string('kode_kriteria', 10)->unique(); 
            
            // Nama kriterianya (misal: Harga, Jarak, Rating)
            $table->string('nama_kriteria');
            
            // Menggunakan double agar bisa menampung angka koma/desimal (misal: 0.25)
            $table->double('bobot'); 
            
            // Enum agar isi datanya dibatasi HANYA boleh kata 'benefit' atau 'cost'
            $table->enum('jenis', ['benefit', 'cost']); 
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migration (hapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('kriteria');
    }
};