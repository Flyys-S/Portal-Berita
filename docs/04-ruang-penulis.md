# Task 4 — Ruang Penulis (Dashboard, Rich Text Editor & Alur Draft/Review)

## Ringkasan
Tahap keempat membangun seluruh modul penulis (`role:writer` dan `role:admin`) mulai dari pemantauan kinerja artikel hingga editor penulisan artikel lengkap dengan validasi upload thumbnail, sanitasi HTML anti-XSS, serta alur status `draft` -> `pending` -> `rejected` -> `published`.

## Fitur & Endpoint yang Dibangun
1. **Monitoring Artikel (`GET /writer/dashboard`, `Writer\ArticleController@index`, `resources/views/writer/dashboard.blade.php`)**
   - 4 KPI card: **Total artikel**, **Artikel terbit**, **Total views**, dan **Total komentar**.
   - Filter status (`Semua`, `Draft`, `Menunggu review`, `Perlu revisi`, `Terbit`), pencarian judul, dan filter kategori.
   - Tabel **Artikel Saya** dengan aksi **Lihat**, **Edit**, modal **Catatan** (untuk artikel berstatus `Perlu revisi`), dan **Hapus**.
   - Seksi **Komentar Terbaru** dari pembaca pada artikel milik penulis.
2. **Tulis & Edit Artikel (`Writer\ArticleController`, `resources/views/writer/article-form.blade.php`)**
   - Route `GET /writer/articles/create`, `POST /writer/articles`, `GET /writer/articles/{article}/edit`, `PUT /writer/articles/{article}`, `DELETE /writer/articles/{article}`.
   - Menggunakan `StoreArticleRequest` & `UpdateArticleRequest` dengan validasi gambar sampul JPG/PNG maksimal 5 MB (`mimes:jpg,jpeg,png|max:5120`).
   - Menggunakan `ArticlePolicy` (`create`, `update`, `delete`) sehingga penulis hanya dapat mengubah atau menghapus artikel miliknya sendiri.
   - Menghapus fitur upload `.docx` sesuai perbaikan wireframe, diganti dengan komponen `<x-rich-text-editor />` berbasis Blade (`contenteditable`) untuk Paragraf, H2, H3, Bold, Italic, List, Quote, Link, Undo/Redo, serta penghitung kata.
   - Konten HTML disanitasi dengan `Purifier::clean()` sebelum disimpan ke database.
   - Tombol **Simpan draft**, **Pratinjau**, dan **Kirim untuk review**, serta kotak **Catatan Editor** yang tampil otomatis saat artikel berstatus `rejected`.
   - Setiap aksi membuat, mengirim review, memperbarui, atau menghapus artikel tercatat otomatis ke `activity_logs`.

## Verifikasi
- `php artisan route:list --except-vendor`
