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
    Schema::create('tempat_makan', function (Blueprint $table) {
        $table->id();
        $table->string('nama_tempat');
        $table->text('alamat')->nullable();
        $table->decimal('latitude', 10, 8)->nullable();
        $table->decimal('longitude', 11, 8)->nullable();
        $table->double('rating_tempat')->nullable();
        $table->integer('jumlah_rating')->default(0);
        $table->string('jam_buka')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tempat_makan');
    }
};
