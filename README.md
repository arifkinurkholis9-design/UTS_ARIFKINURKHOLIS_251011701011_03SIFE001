# Arifki Fashion — E-commerce Baju

Aplikasi katalog e-commerce frontend menggunakan Laravel 13, Blade, dan Bootstrap 5.3.3. Produk disimpan pada database dan diisi melalui seeder; gambar produk lokal berada di `public/assets/images`.

## Identitas proyek

- Nama proyek: `UTS_251011701011`
- Nama: Arifki Nurkholis
- NIM: 251011701011
- Kelas: isi kode kelas
- Database: `db_uts_251011701011` (SQLite, file lokal `database/db_uts_251011701011.sqlite`)
- Repository GitHub: isi tautan setelah source code diunggah

## Menjalankan aplikasi

Persyaratan: PHP 8.3+, Composer, dan ekstensi PHP SQLite.

```bash
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Halaman katalog berada di `/products`; klik kartu produk untuk membuka detail. Katalog mendukung pencarian nama dan filter kategori.

Bootstrap CSS dan JavaScript telah disimpan secara lokal pada `public/Bootstrap/`, sehingga halaman tidak membutuhkan CDN ketika dijalankan.

## Struktur fitur

- `database/migrations`: skema tabel `products` berisi nama, deskripsi, harga, gambar, kategori, dan timestamps.
- `database/seeders/ProductSeeder.php`: delapan data produk contoh.
- `app/Http/Controllers/ProductController.php`: katalog, pencarian, filter, dan detail.
- `resources/views/layouts/app.blade.php`: layout Blade bersama.
- `resources/views/products`: halaman katalog dan detail produk.
- `public/assets/images`: ilustrasi produk SVG lokal.

## Pengujian

```bash
php artisan test
```

Dokumentasi Word dan screenshot aplikasi tersedia di folder `docs`.
