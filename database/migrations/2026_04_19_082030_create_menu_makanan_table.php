<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('menu_makanan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tempat_makan_id')->constrained('tempat_makan')->onDelete('cascade');
        $table->string('nama_menu');
        $table->integer('harga');
        $table->integer('jumlah_terjual')->default(0);
        $table->string('gambar')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_makanan');
    }
};
