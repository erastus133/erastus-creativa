<?php

namespace App\Models;

use Database\Factories\PortofolioFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Portofolio extends Model
{
    /** @use HasFactory<PortofolioFactory> */
    use HasFactory;

    public const KATEGORI = ['Branding', 'Graphic Design', 'UI/UX Design', 'Illustration', 'Packaging'];

    protected $table = 'portofolio';

    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'gambar',
        'klien',
        'tahun',
    ];

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn (): string => Storage::disk('public')->url($this->gambar));
    }
}
