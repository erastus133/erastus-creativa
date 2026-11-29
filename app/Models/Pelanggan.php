<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'nama',
        'email',
        'paket_desain',
        'layanan_id',
        'catatan_proyek',
        'status',
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(layanan::class, 'layanan_id');
    }
}
