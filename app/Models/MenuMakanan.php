<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuMakanan extends Model
{
    use HasFactory;

    protected $table = 'menu_makanan';
    
    protected $fillable = [
        'tempat_makan_id',
        'nama_menu',
        'kategori', 
        'harga',
        'gambar',
        'jumlah_terjual',
        'created_by' // <--- Tambahkan ini
    ];

    public function tempatMakan()
    {
        return $this->belongsTo(TempatMakan::class, 'tempat_makan_id', 'id');
    }
}