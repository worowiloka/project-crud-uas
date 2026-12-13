# Data Buku Perpustakaan (UAS Rekayasa Web)

Aplikasi CRUD data buku berbasis Laravel + MySQL, dengan halaman publik (koleksi buku) dan halaman admin (login, tambah/ubah/hapus buku, export PDF).

## Kebutuhan
- PHP 8.3+
- Composer
- MySQL (Laragon/XAMPP)

## Cara menjalankan (lokal)
```bash
git clone https://github.com/worowiloka/project-crud-uas.git
cd project-crud-uas
composer install
cp .env.example .env
php artisan key:generate
```
Buat database MySQL `db_uas_251011700091`, sesuaikan `DB_*` di `.env`, lalu:
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Buka http://127.0.0.1:8000

## Akun admin
- Login: `/login`
- Username: `admin`
- Password: nilai `ADMIN_PASSWORD` di `.env` (default `admin123`)
- Halaman admin: `/admin/buku`

## Fitur
- Halaman publik: beranda, koleksi, detail buku, tentang, kontak
- Admin: login, CRUD buku (dengan upload gambar), export PDF

## Deploy di Wasmer
Lihat `app.yaml.contoh`. Variabel environment yang wajib diisi:
`APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL`, `ADMIN_PASSWORD`, dan `DB_CONNECTION=mysql`.
Setelah deploy jalankan `php artisan migrate --seed --force`.
