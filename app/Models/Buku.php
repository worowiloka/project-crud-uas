<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Buku extends Model
{
    protected $table = 'bukus';

    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'gambar',
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
    ];

    public function getGambarUrlAttribute(): ?string
    {
        if (empty($this->gambar)) {
            return null;
        }

        // Jika hanya nama file, tambahkan folder buku/
        $path = str_starts_with($this->gambar, 'buku/')
            ? $this->gambar
            : 'buku/' . $this->gambar;

        // URL gambar disajikan lewat rute /gambar (tanpa ekstensi di path),
        // supaya tidak dicegat web server sebagai file statis.
        return route('gambar', ['f' => $path]);
    }
}
