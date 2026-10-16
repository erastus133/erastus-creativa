<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Portofolio extends Model
{
    // Dipakai di blade (footer) dan validasi controller -> satu sumber data
    public const KATEGORI = ['Branding', 'Illustration', 'UI/UX Design', 'Graphic Design'];

    protected $table = 'portofolio';

    protected $fillable = ['judul', 'kategori', 'deskripsi', 'gambar', 'klien', 'tahun'];

    // $item->gambar_url -> URL publik dari path yang tersimpan di DB
    protected function gambarUrl(): Attribute
    {
        // UBAH: pakai asset() -> hasil: {APP_URL}/storage/portofolio/xxx.jpg
        return Attribute::get(fn() => asset('storage/' . $this->gambar));
    }
}
