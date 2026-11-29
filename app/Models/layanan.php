<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'nama_layanan',
        'kategori',
        'deskripsi',
        'harga_mulai',
        'status',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Pelanggan::class, 'layanan_id');
    }

    public function portofolios(): HasMany
    {
        return $this->hasMany(Portofolio::class, 'layanan_id')->latest();
    }
}
