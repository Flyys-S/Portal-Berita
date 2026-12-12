# RuangBerita

Portal berita berbasis Laravel 10, Blade, Tailwind CSS, dan MySQL. Semua halaman di dalam portal wajib login dulu (`/login` dan `/register` untuk tamu), dengan pembagian peran `admin`, `writer`, dan `reader`.

## Teknologi yang Dipakai

- PHP 8.1+ & Laravel 10
- Laravel Breeze (Blade + Tailwind CSS CDN)
- MySQL / MariaDB
- Rich Text Editor berbasis Blade (`contenteditable`) + `mews/purifier` untuk sanitasi HTML artikel
- `barryvdh/laravel-dompdf` untuk cetak laporan PDF

## Cara Menjalankan (Lokal / Laragon)

1. Clone repo dan masuk ke foldernya:
   ```bash
   git clone https://github.com/Flyys-S/Portal-Berita.git
   cd "Portal Berita"
   ```
2. Install dependensi:
   ```bash
   composer install
   ```
3. Siapkan `.env` dan database `ruang_berita` di MySQL:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan bagian DB di `.env` sesuai dengan MySQL lokal:
   ```env
   DB_DATABASE=ruang_berita
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Siapkan database (pilih salah satu):
   - **Import file SQL langsung**: buat database `ruang_berita`, lalu import file [`database/ruang_berita.sql`](database/ruang_berita.sql) via phpMyAdmin / HeidiSQL / MySQL CLI.
   - **Atau via Artisan**:
     ```bash
     php artisan migrate --seed
     ```
   Lalu buat storage link:
   ```bash
   php artisan storage:link
   ```
5. Jalankan server:
   ```bash
   php artisan serve
   ```

## Akun Contoh

Password semua akun hasil seeder adalah **`password`**:

| Peran | Email |
| :--- | :--- |
| Admin | `admin@ruangberita.test` |
| Penulis | `writer@ruangberita.test` / `sari@ruangberita.test` |
| Pembaca | `reader@ruangberita.test` |

## Fitur Utama

- **Pembaca**: Beranda (hero artikel, filter kategori, pencarian), detail artikel (view counter, bookmark, komentar, lapor komentar), dan halaman profil.
- **Penulis**: Dashboard monitoring artikel, Rich Text Editor, upload thumbnail (JPG/PNG maks 5 MB), simpan draft, ajukan review, dan lihat catatan revisi dari admin.
- **Admin**: Dashboard ringkasan, review artikel (setujui/kembalikan untuk revisi), CRUD kategori, kelola peran user, moderasi komentar terlapor, log aktivitas, serta rekap performa artikel yang bisa diekspor ke PDF.

## Dokumentasi Pengerjaan

Catatan per tahap ada di folder [`docs/`](docs/):

1. [Setup Laravel, Breeze & Database](docs/01-setup-dan-database.md)
2. [Middleware, Policy, ActivityLogger & Navbar](docs/02-middleware-policy-dan-layout.md)
3. [Beranda, Detail Artikel & Profil](docs/03-halaman-pembaca-dan-profil.md)
4. [Ruang Penulis & Rich Text Editor](docs/04-ruang-penulis.md)
5. [Panel Admin & Export PDF](docs/05-panel-admin-dan-pdf-log.md)
6. [Error Pages 403/404 & Finalisasi](docs/06-error-pages-dan-finalisasi.md)
7. [Rekap Laporan Artikel, Animasi UI & Penyempurnaan](docs/07-rekap-laporan-dan-penyempurnaan.md)
