<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    private function rules(bool $isUpdate = false): array
    {
        return [
            'judul_buku'   => 'required|string|max:255',
            'penulis'      => 'required|string|max:150',
            'penerbit'     => 'required|string|max:150',
            'tahun_terbit' => 'required|integer|between:1000,' . (date('Y') + 1),
            'gambar'       => ($isUpdate ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'required'              => ':attribute wajib diisi.',
            'max'                   => ':attribute maksimal :max karakter/KB.',
            'integer'               => ':attribute harus berupa angka.',
            'between'               => ':attribute harus antara :min sampai :max.',
            'image'                 => ':attribute harus berupa gambar.',
            'mimes'                 => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max'            => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function attributes(): array
    {
        return [
            'judul_buku'   => 'Judul buku',
            'penulis'      => 'Penulis',
            'penerbit'     => 'Penerbit',
            'tahun_terbit' => 'Tahun terbit',
            'gambar'       => 'Gambar',
        ];
    }

    public function index()
    {
        $bukus = Buku::orderBy('id_buku', 'desc')->get();

        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate($this->rules(true), $this->messages(), $this->attributes());

        if ($request->hasFile('gambar')) {
            if ($buku->gambar) {
                Storage::disk('public')->delete($buku->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('buku', 'public');
        } else {
            unset($data['gambar']);
        }

        $buku->update($data);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->gambar) {
            Storage::disk('public')->delete($buku->gambar);
        }
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus.');
    }

    public function exportPdf()
    {
        $bukus = Buku::orderBy('id_buku')->get();
        $tanggal = now()->translatedFormat('d F Y');

        // Jika paket dompdf terpasang -> hasilkan PDF langsung.
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('buku.pdf', compact('bukus', 'tanggal'))
                ->setPaper('a4', 'landscape')
                ->stream('laporan-data-buku.pdf');
        }

        // Cadangan (tanpa dompdf): tampilkan laporan lalu otomatis buka dialog cetak,
        // pilih "Save as PDF" pada printer.
        return view('buku.pdf', ['bukus' => $bukus, 'tanggal' => $tanggal, 'print' => true]);
    }
}
