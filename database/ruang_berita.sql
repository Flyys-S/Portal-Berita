-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: ruang_berita
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_action_created_at_index` (`action`,`created_at`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,'system.seeded','Inisialisasi data awal RuangBerita (pengguna, kategori, dan artikel contoh).','127.0.0.1','2026-12-06 06:48:54','2026-12-06 06:48:54'),(2,4,'user.login','Bima Saputra (reader) masuk ke sistem.','127.0.0.1','2026-12-06 07:06:04','2026-12-06 07:06:04'),(3,4,'user.logout','Bima Saputra keluar dari sistem.','127.0.0.1','2026-12-06 07:06:56','2026-12-06 07:06:56'),(4,2,'user.login','Raka Pratama (writer) masuk ke sistem.','127.0.0.1','2026-12-06 07:07:12','2026-12-06 07:07:12'),(5,2,'user.logout','Raka Pratama keluar dari sistem.','127.0.0.1','2026-12-06 07:07:52','2026-12-06 07:07:52'),(6,1,'user.login','Admin Redaksi (admin) masuk ke sistem.','127.0.0.1','2026-12-06 07:08:03','2026-12-06 07:08:03'),(7,1,'user.login','Admin Redaksi (admin) masuk ke sistem.','127.0.0.1','2026-12-07 17:42:28','2026-12-07 17:42:28'),(8,1,'user.logout','Admin Redaksi keluar dari sistem.','127.0.0.1','2026-12-07 17:48:54','2026-12-07 17:48:54'),(9,2,'user.login','Raka Pratama (writer) masuk ke sistem.','127.0.0.1','2026-12-07 17:49:08','2026-12-07 17:49:08'),(10,2,'user.logout','Raka Pratama keluar dari sistem.','127.0.0.1','2026-12-07 17:50:07','2026-12-07 17:50:07'),(11,1,'user.login','Admin Redaksi (admin) masuk ke sistem.','127.0.0.1','2026-12-11 07:17:57','2026-12-11 07:17:57'),(12,1,'user.logout','Admin Redaksi keluar dari sistem.','127.0.0.1','2026-12-11 08:14:40','2026-12-11 08:14:40'),(13,4,'user.login','Bima Saputra (reader) masuk ke sistem.','127.0.0.1','2026-12-11 08:15:57','2026-12-11 08:15:57'),(14,4,'profile.updated','Rafly Rajwa Syahputra memperbarui informasi profil.','127.0.0.1','2026-12-11 08:16:32','2026-12-11 08:16:32'),(15,4,'user.logout','Rafly Rajwa Syahputra keluar dari sistem.','127.0.0.1','2026-12-11 08:18:35','2026-12-11 08:18:35'),(16,4,'user.login','Rafly Rajwa Syahputra (reader) masuk ke sistem.','127.0.0.1','2026-12-11 08:18:44','2026-12-11 08:18:44'),(17,4,'user.logout','Rafly Rajwa Syahputra keluar dari sistem.','127.0.0.1','2026-12-11 08:18:50','2026-12-11 08:18:50'),(18,2,'user.login','Raka Pratama (writer) masuk ke sistem.','127.0.0.1','2026-12-11 08:18:57','2026-12-11 08:18:57'),(19,2,'profile.updated','Penulis 1 memperbarui informasi profil.','127.0.0.1','2026-12-11 08:19:30','2026-12-11 08:19:30'),(20,2,'user.logout','Penulis 1 keluar dari sistem.','127.0.0.1','2026-12-11 08:20:25','2026-12-11 08:20:25'),(21,1,'user.login','Admin Redaksi (admin) masuk ke sistem.','127.0.0.1','2026-12-11 08:20:32','2026-12-11 08:20:32'),(22,1,'report.exported','Mengunduh laporan PDF rekap publikasi dan performa artikel.',NULL,'2026-12-11 08:25:51','2026-12-11 08:25:51'),(23,1,'user.logout','Admin Redaksi keluar dari sistem.',NULL,'2026-12-11 08:26:52','2026-12-11 08:26:52'),(24,1,'user.login','Admin Redaksi (admin) masuk ke sistem.',NULL,'2026-12-11 08:27:21','2026-12-11 08:27:21'),(25,1,'user.logout','Admin Redaksi keluar dari sistem.',NULL,'2026-12-11 08:29:16','2026-12-11 08:29:16'),(26,4,'user.login','Rafly Rajwa Syahputra (reader) masuk ke sistem.',NULL,'2026-12-11 08:29:22','2026-12-11 08:29:22'),(27,4,'user.logout','Rafly Rajwa Syahputra keluar dari sistem.',NULL,'2026-12-11 08:35:24','2026-12-11 08:35:24'),(28,1,'user.login','Admin Redaksi (admin) masuk ke sistem.',NULL,'2026-12-11 08:35:35','2026-12-11 08:35:35'),(29,1,'user.login','Admin Redaksi (admin) masuk ke sistem.',NULL,'2026-12-11 19:53:46','2026-12-11 19:53:46'),(30,1,'user.logout','Admin Redaksi keluar dari sistem.',NULL,'2026-12-11 19:54:47','2026-12-11 19:54:47');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail_caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','pending','rejected','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `rejection_note` text COLLATE utf8mb4_unicode_ci,
  `views_count` int unsigned NOT NULL DEFAULT '0',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_user_id_foreign` (`user_id`),
  KEY `articles_category_id_foreign` (`category_id`),
  KEY `articles_status_published_at_index` (`status`,`published_at`),
  CONSTRAINT `articles_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,2,1,'Transformasi Kecerdasan Buatan di Ruang Redaksi Media Digital Indonesia','transformasi-kecerdasan-buatan-di-ruang-redaksi-media-digital-indonesia','Bagaimana redaksi berita modern memanfaatkan otomasi riset dan verifikasi fakta tanpa menggantikan peran jurnalis.',NULL,NULL,'<p>Perkembangan kecerdasan buatan generatif mendorong berbagai media nasional menata ulang alur kerja redaksi. Mulai dari transkripsi wawancara otomatis hingga pemetaan tren pembaca secara real-time, teknologi kini berfungsi sebagai asisten editorial.</p><h2>Menjaga Etika dan Akurasi Jurnalistik</h2><p>Meski efisiensi meningkat, prinsip verifikasi tetap menjadi tanggung jawab penuh jurnalis dan editor. Setiap naskah yang terbit wajib melalui penyuntingan manusia untuk memastikan konteks, akurasi data, serta keberimbangan narasumber.</p><blockquote><p>Teknologi membantu mempercepat riset, namun kepekaan empati dan verifikasi lapangan tetap menjadi inti jurnalisme berkualitas.</p></blockquote><p>Ke depan, kolaborasi antara talenta teknik dan redaksi diyakini akan melahirkan format berita interaktif yang lebih mudah dipahami publik.</p>','AI, Jurnalisme, Media Digital','published',NULL,1423,'2026-12-05 06:48:54','2026-12-06 06:48:54','2026-12-11 08:17:09'),(2,3,2,'Geliat UMKM Digital di Kota Sekunder Dorong Pertumbuhan Ekonomi Daerah','geliat-umkm-digital-di-kota-sekunder-dorong-pertumbuhan-ekonomi-daerah','Adopsi pembayaran nontunai dan logistik lokal membuka akses pasar baru bagi pelaku usaha mikro di luar kota besar.',NULL,NULL,'<p>Pertumbuhan transaksi digital tidak lagi terpusat di ibu kota provinsi. Dalam dua tahun terakhir, pelaku usaha mikro di kota-kota sekunder mencatatkan kenaikan pesanan lintas pulau hingga dua kali lipat.</p><p>Integrasi sistem pembayaran QRIS serta kemitraan dengan kurir daerah memangkas biaya distribusi yang sebelumnya menjadi kendala utama.</p><ul><li>Digitalisasi katalog produk dan manajemen stok sederhana</li><li>Pemanfaatan konten video pendek untuk promosi lokal</li><li>Pendampingan literasi keuangan oleh komunitas pelaku usaha</li></ul>','UMKM, Ekonomi Digital, QRIS','published',NULL,980,'2026-12-04 06:48:54','2026-12-06 06:48:54','2026-12-06 06:48:54'),(3,2,3,'Kurikulum Literasi Data Mulai Diterapkan di Sekolah Menengah','kurikulum-literasi-data-mulai-diterapkan-di-sekolah-menengah','Siswa diajak membaca grafik statistik, mengenali bias informasi, dan memverifikasi sumber berita sejak bangku sekolah.',NULL,NULL,'<p>Sejumlah sekolah menengah mulai mengintegrasikan modul literasi data ke dalam proyek lintas mata pelajaran. Siswa tidak hanya belajar menghitung angka, tetapi juga menafsirkan visualisasi data publik.</p><p>Program ini dirancang untuk membekali generasi muda menghadapi arus informasi cepat di media sosial agar mampu membedakan fakta terverifikasi dan disinformasi.</p>','Pendidikan, Literasi Data, Sekolah','published',NULL,765,'2026-12-03 06:48:54','2026-12-06 06:48:54','2026-12-06 06:48:54'),(4,3,4,'Arsip Digital Naskah Nusantara: Upaya Merawat Ingatan Kolektif','arsip-digital-naskah-nusantara-upaya-merawat-ingatan-kolektif','Komunitas filolog dan pustakawan muda berkolaborasi mendigitalkan ratusan manuskrip kuno agar dapat diakses gratis.',NULL,NULL,'<p>Pelestarian naskah kuno kini memasuki babak baru melalui pemindaian beresolusi tinggi dan katalog terbuka. Ribuan halaman catatan sejarah lokal yang rentan lapuk kini tersimpan aman dalam repositori digital.</p><p>Selain menyelamatkan fisik naskah, proyek ini juga menyediakan alih aksara dan ringkasan berbahasa Indonesia agar peneliti maupun masyarakat umum dapat mempelajarinya dengan mudah.</p>','Budaya, Arsip Digital, Manuskrip','published',NULL,640,'2026-12-02 06:48:54','2026-12-06 06:48:54','2026-12-06 06:48:54'),(5,2,5,'Pembinaan Atlet Muda Berbasis Sport Science Catat Hasil Positif','pembinaan-atlet-muda-berbasis-sport-science-catat-hasil-positif','Pemantauan kebugaran, nutrisi terukur, dan analisis biomekanik mulai diterapkan di pusat latihan regional.',NULL,NULL,'<p>Penerapan sport science pada pemusatan latihan usia muda membawa dampak signifikan terhadap konsistensi performa atlet. Data detak jantung, beban latihan, dan pola pemulihan kini dipantau harian.</p><p>Pelatih menekankan bahwa pendekatan ilmiah ini juga efektif menekan risiko cedera jangka panjang bagi atlet yang masih dalam masa pertumbuhan.</p>','Olahraga, Sport Science, Atlet Muda','published',NULL,530,'2026-12-01 06:48:54','2026-12-06 06:48:54','2026-12-06 06:48:54'),(6,3,1,'Keamanan Siber Infrastruktur Publik Jadi Prioritas di Era Layanan Terintegrasi','keamanan-siber-infrastruktur-publik-jadi-prioritas-di-era-layanan-terintegrasi','Audit berkala, enkripsi data warga, dan pelatihan respons insiden menjadi standar baru pengelolaan aplikasi pemerintahan.',NULL,NULL,'<p>Seiring terhubungnya berbagai layanan publik dalam satu portal terpadu, aspek ketahanan siber menjadi perhatian utama. Pengelola sistem dituntut menerapkan prinsip zero-trust serta audit kerentanan secara berkala.</p><p>Pakar keamanan informasi mengingatkan bahwa kesadaran pengguna internal sama pentingnya dengan penguatan firewall dan pembaruan perangkat lunak.</p>','Keamanan Siber, Infrastruktur, Teknologi','published',NULL,894,'2026-11-30 06:48:54','2026-12-06 06:48:54','2026-12-06 07:03:09'),(7,2,2,'Prospek Energi Terbarukan untuk Kawasan Industri Ramah Lingkungan','prospek-energi-terbarukan-untuk-kawasan-industri-ramah-lingkungan','Pemasangan panel surya atap di kawasan manufaktur mulai menekan biaya operasional jangka panjang.',NULL,NULL,'<p>Sejumlah pengelola kawasan industri mulai beralih ke pembangkit listrik tenaga surya atap guna memenuhi target efisiensi energi dan tuntutan rantai pasok global.</p><p>Naskah ini sedang menunggu peninjauan editor sebelum diterbitkan ke halaman utama.</p>','Energi Hijau, Industri, Ekonomi','pending',NULL,0,NULL,'2026-12-06 06:48:54','2026-12-06 06:48:54'),(8,2,3,'Peran Perpustakaan Kota Sebagai Ruang Kerja Bersama Generasi Muda','peran-perpustakaan-kota-sebagai-ruang-kerja-bersama-generasi-muda','Revitalisasi ruang baca publik menghadirkan akses internet cepat dan ruang diskusi komunitas.',NULL,NULL,'<p>Perpustakaan daerah bertransformasi menjadi ruang ketiga bagi pelajar, pekerja lepas, dan komunitas kreatif untuk berkolaborasi.</p>','Perpustakaan, Komunitas, Pendidikan','rejected','Mohon tambahkan data jumlah kunjungan terbaru dan minimal dua kutipan narasumber pengelola perpustakaan.',0,NULL,'2026-12-06 06:48:54','2026-12-06 06:48:54');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookmarks`
--

DROP TABLE IF EXISTS `bookmarks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookmarks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `article_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookmarks_user_id_article_id_unique` (`user_id`,`article_id`),
  KEY `bookmarks_article_id_foreign` (`article_id`),
  CONSTRAINT `bookmarks_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookmarks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookmarks`
--

LOCK TABLES `bookmarks` WRITE;
/*!40000 ALTER TABLE `bookmarks` DISABLE KEYS */;
INSERT INTO `bookmarks` VALUES (1,4,1,'2026-12-06 06:48:54','2026-12-06 06:48:54'),(2,4,2,'2026-12-06 06:48:54','2026-12-06 06:48:54');
/*!40000 ALTER TABLE `bookmarks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Teknologi','teknologi','2026-12-06 06:48:54','2026-12-06 06:48:54'),(2,'Ekonomi','ekonomi','2026-12-06 06:48:54','2026-12-06 06:48:54'),(3,'Pendidikan','pendidikan','2026-12-06 06:48:54','2026-12-06 06:48:54'),(4,'Budaya','budaya','2026-12-06 06:48:54','2026-12-06 06:48:54'),(5,'Olahraga','olahraga','2026-12-06 06:48:54','2026-12-06 06:48:54');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `article_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_reported` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comments_user_id_foreign` (`user_id`),
  KEY `comments_article_id_is_reported_index` (`article_id`,`is_reported`),
  CONSTRAINT `comments_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

LOCK TABLES `comments` WRITE;
/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
INSERT INTO `comments` VALUES (1,1,4,'Artikel yang sangat berimbang. Teknologi memang seharusnya membantu verifikasi, bukan menggantikan etika redaksi.',0,'2026-12-06 06:48:54','2026-12-06 06:48:54'),(2,1,3,'Setuju, pelatihan literasi AI untuk jurnalis di daerah juga sangat dibutuhkan saat ini.',0,'2026-12-06 06:48:54','2026-12-06 06:48:54'),(3,2,4,'Promosi spam link tidak relevan - contoh komentar yang dilaporkan untuk uji moderasi.',1,'2026-12-06 06:48:54','2026-12-06 06:48:54');
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_reset_tokens_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2024_01_01_000001_create_categories_table',1),(6,'2024_01_01_000002_create_articles_table',1),(7,'2024_01_01_000003_create_comments_table',1),(8,'2024_01_01_000004_create_bookmarks_table',1),(9,'2024_01_01_000005_create_activity_logs_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','writer','reader') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reader',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Redaksi','admin','admin@ruangberita.test',NULL,'$2y$12$D6hqR.5atCteK8sXrTd9y.r7dhsch.WcuHF7SYndoqbPv7Zvot7mi','admin',NULL,'Editor kepala dan pengelola sistem RuangBerita.','Jakarta, Indonesia',NULL,'2026-12-06 06:48:53','2026-12-06 06:48:53'),(2,'Penulis 1','writer','writer@ruangberita.test',NULL,'$2y$12$F2iDyGq39zqwW3NRgjtVq.9kwSPWZF8GTufe7ReFT.KH0o2.FYEna','writer',NULL,'Jurnalis teknologi dan kebijakan publik di RuangBerita.','Bandung, Indonesia',NULL,'2026-12-06 06:48:54','2026-12-11 08:19:30'),(3,'Sari Wulandari','sari_wulandari','sari@ruangberita.test',NULL,'$2y$12$0ULsWVj8bBPaS6oriLV9l.DRkDNDsICrPhiqkz38rkAh17eaUQBfS','writer',NULL,'Penulis liputan ekonomi kreatif, budaya, dan pendidikan.','Yogyakarta, Indonesia',NULL,'2026-12-06 06:48:54','2026-12-06 06:48:54'),(4,'Rafly Rajwa Syahputra','reader','reader@ruangberita.test',NULL,'$2y$12$QuUWRqj7gJvsS.A8ZYGrmu6uHXLedVxeudRwETSH31mUflOAZcpQG','reader',NULL,'Pembaca aktif RuangBerita.','Surabaya, Indonesia',NULL,'2026-12-06 06:48:54','2026-12-11 08:16:32');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-12  9:55:12
