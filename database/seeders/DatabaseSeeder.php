<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrator',
            'username' => 'admin',
            'password' => env('ADMIN_PASSWORD', 'admin123'),
        ]);

        $data = [
            ['A Dog Called Money', 'Bodo Schäfer', 'Gramedia Pustaka Utama',  1999],
            ['Nineteen Eighty-Four (1984)', 'George Orwell', 'Hasta Mitra',  1949],
            ['Dallergut: Toko Penjual Mimpi', 'Lee Miye', 'Gramedia Pustaka Utama', 2020],
            ['Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018],
            ['Koala Kumal', 'Raditya Dika', 'Gramedia Pustaka Utama', 2017],
            ['Animal Farm', 'George Orwell', "O'Reilly Media", 1945],
            ['Teka-Teki Rumah Aneh', 'Hen na Ie', 'Gramedia Pustaka Utama', 2021],
            ['Laut Bercerita', 'Leila S. Chudori', 'KPG', 2017],
        ];

        foreach ($data as [$judul, $penulis, $penerbit, $tahun]) {
            Buku::create([
                'judul_buku'   => $judul,
                'penulis'      => $penulis,
                'penerbit'     => $penerbit,
                'tahun_terbit' => $tahun,
            ]);
        }
    }
}
