<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class parkir extends Model
{
    use HasFactory;

    // 1. Tentukan nama tabel jika nama tabelmu bukan 'parkirs'
    // protected $table = 'parkir'; 

    // 2. Daftarkan kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'no_plat',
        'waktu_masuk',
        'waktu_keluar',
        'durasi',
        'biaya',
        'status'
    ];

    // 3. (Opsional) Jika kamu ingin otomatis mengubah format waktu
    protected $casts = [
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
    ];
}
