<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempatMakan extends Model
{
    use HasFactory;

    protected $table = 'tempat_makan';
    
    protected $fillable = [
        'nama_tempat', 
        'alamat', 
        'latitude', 
        'longitude', 
        'rating_tempat', 
        'jumlah_rating', 
        'jam_buka',
        'created_by' // <--- Tambahkan ini
    ];

    public function menus()
    {
        return $this->hasMany(MenuMakanan::class, 'tempat_makan_id', 'id');
    }
}