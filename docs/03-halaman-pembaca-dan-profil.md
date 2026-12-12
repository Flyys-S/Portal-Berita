# Task 3 — Halaman Beranda, Detail Artikel (Bookmark, Komentar + Laporkan) & Profil Saya

## Ringkasan
Tahap ketiga mengimplementasikan seluruh alur pengalaman pembaca (reader) yang berlaku untuk semua pengguna yang sudah login (`admin`, `writer`, `reader`): halaman **Beranda**, **Detail Artikel**, fitur **Simpan Bacaan (Bookmark)**, **Komentar & Lapor Komentar**, serta **Profil Saya**.

## Fitur & Endpoint yang Dibangun
1. **Beranda (`GET /`, `HomeController@index`, `resources/views/home.blade.php`)**
   - Hero card artikel terbaru/terpopuler di bagian atas saat tidak ada filter aktif.
   - Tab filter kategori (`Semua` + daftar kategori dinamis dari tabel `categories`).
   - Integrasi search bar Navbar (`/?search=...`) pada judul, ringkasan, dan tag artikel.
   - Grid 3 kolom kartu artikel `published` lengkap dengan badge kategori, jumlah pembaca (`views_count`), avatar inisial penulis, tanggal terbit, dan pagination berbahasa Indonesia (`Sebelumnya` / `Selanjutnya`).
2. **Detail Artikel (`GET /artikel/{slug}`, `ArticleDetailController@show`, `resources/views/articles/show.blade.php`)**
   - Otorisasi via `ArticlePolicy@view` (artikel belum terbit hanya dapat dilihat penulis pemilik atau admin sebagai pratinjau).
   - View counter otomatis bertambah sekali per sesi saat artikel `published` dibuka.
   - Badge kategori yang dapat diklik untuk memfilter Beranda, serta tombol **Simpan Bacaan** (`POST /artikel/{article}/bookmark`, `BookmarkController@toggle`).
   - Konten artikel disanitasi ulang dengan `Purifier::clean()` untuk mencegah XSS dan dirender menggunakan styling `.article-prose`.
   - **Komentar Pembaca (`CommentController`)**:
     - Mode *Guest* dihapus sesuai perbaikan wireframe; form komentar selalu aktif untuk user login (`POST /artikel/{article}/komentar` dengan `StoreCommentRequest`).
     - Komentar milik sendiri memiliki badge **Milik Anda** dan tombol **Hapus** (`DELETE /komentar/{comment}` via `CommentPolicy`).
     - Komentar pengguna lain memiliki tombol **Laporkan** (`POST /komentar/{comment}/report`) yang menandai `is_reported = true` dan mencatat ke `activity_logs`.
3. **Profil Saya (`GET /profil`, `PATCH /profil`, `ProfileController`, `resources/views/profile/show.blade.php`)**
   - Hero profil menampilkan avatar, nama, username, tanggal bergabung, badge role, serta total bacaan tersimpan, artikel terbit, dan komentar.
   - 5 Tab interaktif: **Informasi profil**, **Bacaan tersimpan**, **Artikel saya** (khusus `writer`/`admin`), **Komentar saya**, dan **Pengaturan akun** (edit profil + upload foto profil JPG/PNG maks 2MB via `UpdateAccountProfileRequest` + ubah password).

## Verifikasi
- `php artisan route:list --except-vendor`
