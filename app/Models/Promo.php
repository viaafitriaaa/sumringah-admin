<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = [
        'nama_promo',
        'jenis_promo',
        'deskripsi',
        'nilai_promo',
        'minimal_transaksi',
        'tanggal_mulai',
        'tanggal_selesai',
        'gambar',
        'ketentuan',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'nilai_promo' => 'decimal:2',
        'minimal_transaksi' => 'decimal:2',
    ];
}
