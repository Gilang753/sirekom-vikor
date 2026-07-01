<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    // Menghubungkan model ini dengan tabel settings
    protected $table = 'settings';

    // Wajib ditambahkan agar fungsi updateOrCreate di Controller tidak error (Mass Assignment)
    protected $fillable = [
        'key', 
        'value'
    ];
}