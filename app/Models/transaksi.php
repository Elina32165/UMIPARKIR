<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    protected $fillable = ['kendaraan_id', 'waktu_masuk', 'waktu_keluar', 'status'];

public function kendaraan()
{
    return $this->belongsTo(Kendaraan::class);
}

// Relasi 1 to 1 ke Pembayaran
public function pembayaran()
{
    return $this->hasOne(Pembayaran::class);
}
}
