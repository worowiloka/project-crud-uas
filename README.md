# UAS Rekayasa Web - Data Buku Perpustakaan (NIM akhir 1)

## Langkah instalasi
1. Buat project (ganti `nim` dengan NIM kamu):
   composer create-project laravel/laravel crud_uas_nim
   cd crud_uas_nim
2. Buat database MySQL `db_uas_nim`, lalu edit `.env`:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_nim
   DB_USERNAME=root
   DB_PASSWORD=
3. Install paket PDF (opsional; tanpa ini, Export PDF memakai dialog cetak browser -> Save as PDF):
   composer require barryvdh/laravel-dompdf
4. Salin SEMUA isi folder zip ini ke root project (timpa file yang sama:
   migration users, User.php, DatabaseSeeder.php, routes/web.php).
5. Jalankan:
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
6. Buka http://127.0.0.1:8000

## Akun login
username: admin | password: admin123
Halaman admin: /login  ->  /admin/buku
