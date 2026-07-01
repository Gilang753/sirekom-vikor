<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('menu_makanan', function (Blueprint $table) {
            // Menambahkan kolom kategori setelah kolom nama_menu
            $table->enum('kategori', ['Makanan Berat', 'Makanan Ringan'])->nullable()->after('nama_menu');
        });
    }

    public function down()
    {
        Schema::table('menu_makanan', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};