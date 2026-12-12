# Task 5 — Panel Admin (Dashboard, Tinjau Artikel, Kategori, User, Moderasi Komentar & Export PDF Log)

## Ringkasan
Tahap kelima membangun seluruh modul administrasi (`role:admin`) secara manual dengan pola Laravel MVC tanpa template admin instan, mencakup kurasi artikel, manajemen kategori, pengaturan role pengguna, moderasi komentar terlapor, serta audit log aktivitas lengkap dengan cetak PDF.

## Fitur & Endpoint yang Dibangun
1. **Ringkasan Panel Admin (`GET /admin/dashboard`, `Admin\DashboardController@index`, `resources/views/admin/dashboard.blade.php`)**
   - 4 KPI card: **Total artikel**, **Menunggu review**, **Pengguna aktif**, dan **Total komentar**.
   - Antrean **Review Artikel** dengan filter status (`Antrean review` / `Semua artikel`), filter kategori, pencarian judul/penulis, pagination, serta modal cepat **Revisi**.
   - Panel **Pengguna Terbaru** dan panel **Moderasi Komentar** cepat untuk komentar terlapor.
2. **Halaman Tinjau Artikel (`GET /admin/articles/{article}/review`, `Admin\ArticleReviewController`, `resources/views/admin/article-review.blade.php`)**
   - Pratinjau penuh artikel (judul, penulis, kategori, ringkasan, thumbnail, konten HTML aman, tag).
   - **Setujui & Terbitkan** (`POST /admin/articles/{article}/approve`): mengubah status ke `published`, mengisi `published_at`, membersihkan `rejection_note`, dan mencatat log `article.approved`.
   - **Kembalikan untuk Revisi** (`POST /admin/articles/{article}/reject` dengan `RejectArticleRequest`): mengubah status ke `rejected`, menyimpan `rejection_note`, dan mencatat log `article.rejected`.
3. **Kelola Kategori (`Admin\CategoryController`, `resources/views/admin/categories.blade.php`)**
   - CRUD kategori (`GET /admin/categories`, `POST`, `PUT`, `DELETE`) dengan `CategoryRequest`, auto-slug unik, dan proteksi hapus jika kategori masih memiliki artikel.
4. **Kelola Pengguna (`Admin\UserController`, `resources/views/admin/users.blade.php`)**
   - Daftar pengguna dengan pencarian, filter role, dan pengubahan role (`reader`, `writer`, `admin`) via `PATCH /admin/users/{user}/role` (`UpdateUserRoleRequest`), mencegah admin menurunkan role akunnya sendiri.
5. **Moderasi Komentar (`Admin\CommentModerationController`, `resources/views/admin/comments.blade.php`)**
   - Filter komentar **Dilaporkan** atau **Semua Komentar** dengan aksi **Pertahankan** (`POST /admin/comments/{comment}/keep`) atau **Hapus** (`DELETE /admin/comments/{comment}`).
6. **Log Aktivitas Sistem & Export PDF (`Admin\ActivityLogController`, `resources/views/admin/activity-logs.blade.php`, `resources/views/pdf/activity-logs.blade.php`)**
   - Tabel riwayat aktivitas sistem dengan filter jenis aksi dan pencarian.
   - Tombol Export PDF (`<a href="/admin/activity-logs/pdf" target="_blank">`) yang merender dokumen PDF A4 landscape melalui `barryvdh/laravel-dompdf`.

## Verifikasi
- `php artisan route:list --except-vendor`
