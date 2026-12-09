<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Meja extends Model
{
    protected $table = 'mejas';

    protected $fillable = [
        'kode_meja',
        'area',
        'lantai',
        'jenis_area',
        'kapasitas',
        'status',
        'qr_token',
    ];

    protected static function booted(): void
    {
        static::creating(function ($meja) {
            if (empty($meja->qr_token)) {
                $meja->qr_token = Str::random(32);
            }
        });
    }
}
