# Task 1 — Setup Laravel, Breeze (Blade), Database & Seeder

## Ringkasan
Tahap pertama membangun fondasi aplikasi **RuangBerita** menggunakan Laravel 10, Laravel Breeze (Blade + Tailwind CSS), paket keamanan & utilitas, serta skema database lengkap beserta data awal (seeder).

## Komponen yang Dipasang
- **Framework**: Laravel `^10.0` (kompatibel dengan PHP `8.1.10` di Laragon).
- **Auth & Template**: `laravel/breeze:^1.29` (Blade + Tailwind CSS).
- **Sanitasi HTML (Anti-XSS)**: `mews/purifier` dengan konfigurasi `config/purifier.php` yang mengizinkan tag artikel aman (`h1`-`h4`, `p`, `strong`, `em`, `u`, `s`, `blockquote`, `pre`, `code`, `ul`, `ol`, `li`, `a`, `br`, `hr`).
- **Export PDF**: `barryvdh/laravel-dompdf` untuk cetak laporan log aktivitas admin.
- **Frontend Editor**: Rich Text Editor berbasis Blade (`contenteditable`) tanpa build Node/Vite.
- **Tipografi & Tema**: Font `Poppins`, Tailwind CSS CDN, dan palet `#fdfcf7` (cream) / `#6b9080` (sage) di `resources/views/layouts/base.blade.php`.

## Struktur Database (Migrations & Models)
| Tabel | Model | Kolom Utama & Relasi |
| :--- | :--- | :--- |
| `users` | `App\Models\User` | `name`, `username` (unik), `email` (unik), `password`, `role` (`admin` \| `writer` \| `reader`, default `reader`), `avatar`, `bio`, `location` |
| `categories` | `App\Models\Category` | `name`, `slug` (unik, auto-slug saat dibuat) |
| `articles` | `App\Models\Article` | `user_id` (FK), `category_id` (FK), `title`, `slug` (unik), `excerpt`, `thumbnail`, `thumbnail_caption`, `content`, `tags`, `status` (`draft` \| `pending` \| `rejected` \| `published`), `rejection_note`, `views_count`, `published_at` |
| `comments` | `App\Models\Comment` | `article_id` (FK), `user_id` (FK), `body`, `is_reported` (boolean) |
| `bookmarks` | `App\Models\Bookmark` | `user_id` (FK), `article_id` (FK), unik per pasangan `(user_id, article_id)` |
| `activity_logs` | `App\Models\ActivityLog` | `user_id` (FK nullable), `action`, `description`, `ip_address` |

## Data Seeder (`DatabaseSeeder`)
Menjalankan `php artisan migrate --seed` akan membuat:
- **Akun Contoh** (password semua akun: `password`):
  - `admin@ruangberita.test` — Role: `admin`
  - `writer@ruangberita.test` — Role: `writer`
  - `sari@ruangberita.test` — Role: `writer`
  - `reader@ruangberita.test` — Role: `reader`
- **5 Kategori**: Teknologi, Ekonomi, Pendidikan, Budaya, Olahraga.
- **8 Artikel Dummy**: 6 berstatus `published`, 1 `pending` (siap diuji di Panel Admin), dan 1 `rejected` dengan `rejection_note` (siap diuji di Ruang Penulis).
- **Contoh Komentar, Bookmark & Log Aktivitas** untuk pengujian awal.

## Verifikasi
- `php artisan storage:link`
- `php artisan migrate --seed`
