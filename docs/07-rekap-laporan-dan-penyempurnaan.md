# Tahap 7 — Rekap Laporan Artikel, Animasi UI & Penyempurnaan

## Ringkasan
Tahap ketujuh menambahkan fitur rekap publikasi dan performa artikel beserta ekspor PDF, animasi antarmuka ringan, pembersihan berkas bawaan yang tidak terpakai, serta penyempurnaan tampilan dan privasi log aktivitas.

## Fitur & Perubahan yang Dibuat
1. **Rekap Publikasi & Performa Artikel (`Admin\ReportController`, `resources/views/admin/reports.blade.php`, `resources/views/pdf/article-reports.blade.php`)**
   - Rute `GET /admin/reports` (`admin.reports.index`) dan `GET /admin/reports/pdf` (`admin.reports.pdf`) dengan akses khusus `role:admin`.
   - Tab baru **Rekap Laporan** pada `components/admin-nav.blade.php`.
   - 5 kartu ringkasan: **Total artikel**, **Artikel terbit**, **Total views**, **Total komentar**, dan **Total simpanan**.
   - Filter berdasarkan rentang tanggal (`Dari Tanggal` - `Sampai Tanggal`), kategori, dan status artikel.
   - Ekspor laporan PDF A4 landscape melalui `barryvdh/laravel-dompdf` serta pencatatan `report.exported` di `activity_logs`.
2. **Animasi Antarmuka Ringan (`resources/views/layouts/base.blade.php`)**
   - Keyframes `fadeUp` (`animate-fade-up`), `scaleIn` (`animate-scale-in`), dan `.card-hover` untuk transisi halaman (`layouts/app.blade.php`), dropdown profil (`components/navbar.blade.php`), kartu berita (`home.blade.php`), dan kartu statistik dashboard.
3. **Penyempurnaan UI, Privasi Log & Kebersihan Kode**
   - Menghapus daftar akun contoh dari halaman `auth/login.blade.php`.
   - Memperbaiki padding kanan (`pr-9` / `pr-8`) pada seluruh `<select>` agar ikon panah dropdown tidak bertumpuk dengan teks.
   - Menghapus kolom dan pencatatan `Alamat IP` (`ip_address`) dari `ActivityLogger.php`, `admin/activity-logs.blade.php`, `pdf/activity-logs.blade.php`, dan `DatabaseSeeder.php`.
   - Menghapus berkas bawaan yang tidak digunakan (`welcome.blade.php`, `ProfileUpdateRequest.php`) dan memusatkan seluruh tampilan ke Blade.
