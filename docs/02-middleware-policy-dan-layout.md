# Task 2 — Middleware Auth-Only, RoleMiddleware, Policy, ActivityLogger & Navbar Konsisten

## Ringkasan
Tahap kedua mengunci seluruh akses portal agar hanya pengguna terautentikasi yang dapat mengakses aplikasi, menambahkan otorisasi berbasis role (`admin`, `writer`, `reader`) serta ownership policy, pencatatan log aktivitas otomatis, dan komponen UI `<Navbar />` + halaman Login/Register berbahasa Indonesia sesuai wireframe Figma.

## Perubahan Backend
1. **Akses Global Auth-Only (`routes/web.php` & `RouteServiceProvider.php`)**
   - Seluruh route portal (`/`, `/profil`, `/writer/*`, `/admin/*`) dibungkus middleware `auth`.
   - Pengunjung yang belum login otomatis diarahkan ke `/login`.
   - `RouteServiceProvider::HOME` diubah menjadi `/` (sedangkan role `admin` diarahkan ke `/admin/dashboard` saat login bila tidak ada intended URL).
2. **`RoleMiddleware` (`app/Http/Middleware/RoleMiddleware.php`)**
   - Didaftarkan pada alias `role` di `app/Http/Kernel.php`.
   - Mendukung parameter multi-role seperti `role:writer,admin` dan `role:admin`, mengembalikan `403` jika role tidak sesuai.
3. **Policies (`app/Policies/ArticlePolicy.php`, `app/Policies/CommentPolicy.php`)**
   - Didaftarkan di `app/Providers/AuthServiceProvider.php`.
   - `ArticlePolicy`: Penulis hanya dapat mengubah/menghapus artikel miliknya sendiri; admin memiliki akses penuh termasuk meninjau (`review`).
   - `CommentPolicy`: Pengguna hanya dapat menghapus komentarnya sendiri atau dihapus oleh admin.
4. **Helper `ActivityLogger` (`app/Support/ActivityLogger.php`)**
   - Mencatat aksi penting ke tabel `activity_logs` lengkap dengan `user_id`, `action`, `description`, dan `ip_address`.
   - Terintegrasi pada event login (`user.login`), logout (`user.logout`), dan registrasi (`user.registered`).
5. **Helper & Shared Layout (`app/Support/PortalHelper.php` & `resources/views/layouts/app.blade.php`)**
   - Menyediakan helper format tanggal, inisial, URL thumbnail, dan status badge, serta menampilkan flash message (`success`, `error`) pada layout utama.

## Perubahan Frontend (Sesuai Perbaikan Wireframe Figma)
1. **Komponen `<x-navbar />` (`resources/views/components/navbar.blade.php`) & `layouts/app.blade.php`**
   - Bahasa Indonesia penuh dengan palet `#f0ece1` dan aksen `#436a56`.
   - Kiri: Logo **RuangBerita** (`/images/logo-book.svg`), menu **Beranda**, **Ruang Penulis** (khusus `writer`/`admin`), dan **Panel Admin** (khusus `admin`).
   - Tengah: Search bar `Cari artikel atau berita...`.
   - Kanan: Dropdown profil (Avatar/Inisial + Nama + Role) berisi **Profil Saya**, **Bacaan Tersimpan**, dan **Keluar** (tanpa tombol Masuk/Daftar).
2. **Halaman Autentikasi (`resources/views/auth/login.blade.php` & `register.blade.php`)**
   - Menggunakan tata letak split-screen Figma dengan latar `#fdfcf7`, tombol `#6b9080`, toggle tampilkan password, dan label **Konfirmasi Password** pada form pendaftaran.

## Verifikasi
- `php artisan route:list` memastikan seluruh route portal memiliki middleware `auth` (dan `role:*` untuk writer/admin).
