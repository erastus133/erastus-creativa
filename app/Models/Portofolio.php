<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Portofolio extends Model
{
    public const KATEGORI = ['Branding', 'Illustration', 'UI/UX Design', 'Graphic Design'];

    protected $table = 'portofolio';

    protected $fillable = ['judul', 'kategori', 'deskripsi', 'gambar', 'klien', 'tahun'];

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn() => asset('storage/' . $this->gambar));
    }
}
