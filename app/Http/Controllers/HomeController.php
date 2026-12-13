<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private function stat(): array
    {
        return [
            'buku'     => Buku::count(),
            'penulis'  => Buku::distinct('penulis')->count('penulis'),
            'penerbit' => Buku::distinct('penerbit')->count('penerbit'),
        ];
    }

    // Halaman 1: Beranda
    public function index()
    {
        $terbaru = Buku::latest('id_buku')->limit(4)->get();
        $stat = $this->stat();

        return view('home.index', compact('terbaru', 'stat'));
    }

    // Halaman 2: Koleksi (daftar + pencarian + pagination)
    public function koleksi(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $bukus = Buku::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('judul_buku', 'like', "%{$q}%")
                      ->orWhere('penulis', 'like', "%{$q}%")
                      ->orWhere('penerbit', 'like', "%{$q}%");
                });
            })
            ->latest('id_buku')
            ->paginate(8)
            ->withQueryString();

        return view('home.koleksi', compact('bukus', 'q'));
    }

    // Halaman 3: Detail buku
    public function show(Buku $buku)
    {
        $lainnya = Buku::where('id_buku', '!=', $buku->id_buku)->inRandomOrder()->limit(4)->get();

        return view('home.show', compact('buku', 'lainnya'));
    }

    // Halaman 4: Tentang
    public function tentang()
    {
        return view('home.tentang', ['stat' => $this->stat()]);
    }

    // Halaman 5: Kontak
    public function kontak()
    {
        return view('home.kontak');
    }
}
