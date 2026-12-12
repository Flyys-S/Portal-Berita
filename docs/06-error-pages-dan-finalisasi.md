# Task 6 — Custom Error Pages (403/404) & Finalisasi Dokumentasi

## Ringkasan
Tahap keenam melengkapi penanganan error aplikasi menggunakan custom Blade Error Pages untuk status `403` dan `404`, serta memfinalisasi `README.md` sebagai panduan instalasi, seeding, dan pengujian portal **RuangBerita**.

## Perubahan yang Dilakukan
1. **Custom Error Pages (`resources/views/errors/403.blade.php`, `404.blade.php`, `error.blade.php`)**
   - Laravel secara otomatis merender `errors/403.blade.php` (seperti penolakan `RoleMiddleware` atau `Policy`) dan `errors/404.blade.php` (route atau artikel tidak ditemukan) dengan status HTTP yang sesuai.
   - Menampilkan pesan berbahasa Indonesia yang ramah sesuai tema RuangBerita:
     - `403 — Akses Ditolak`
     - `404 — Halaman atau Artikel Tidak Ditemukan`
   - Dilengkapi tombol navigasi kembali ke **Beranda** (atau **Ke Halaman Masuk** jika belum login) dan **Profil Saya**.
3. **Dokumentasi Lengkap (`README.md` & `docs/`)**
   - Melengkapi `README.md` dengan daftar teknologi, langkah instalasi di Laragon, `php artisan migrate --seed`, daftar akun contoh, struktur halaman, serta tautan ke 6 dokumen task di folder `docs/`.

## Verifikasi Akhir
- Pengujian routing & kontrol akses HTTP (redirect guest ke `/login`, 403 akses role non-admin ke `/admin/dashboard`, 404 artikel tidak ada, dan export PDF log aktivitas).
