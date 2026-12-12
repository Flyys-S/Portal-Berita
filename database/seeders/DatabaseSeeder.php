<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@ruangberita.test'],
            [
                'name' => 'Admin Redaksi',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'bio' => 'Editor kepala dan pengelola sistem RuangBerita.',
                'location' => 'Jakarta, Indonesia',
            ]
        );

        $writer = User::updateOrCreate(
            ['email' => 'writer@ruangberita.test'],
            [
                'name' => 'Raka Pratama',
                'username' => 'writer',
                'password' => Hash::make('password'),
                'role' => 'writer',
                'bio' => 'Jurnalis teknologi dan kebijakan publik di RuangBerita.',
                'location' => 'Bandung, Indonesia',
            ]
        );

        $secondWriter = User::updateOrCreate(
            ['email' => 'sari@ruangberita.test'],
            [
                'name' => 'Sari Wulandari',
                'username' => 'sari_wulandari',
                'password' => Hash::make('password'),
                'role' => 'writer',
                'bio' => 'Penulis liputan ekonomi kreatif, budaya, dan pendidikan.',
                'location' => 'Yogyakarta, Indonesia',
            ]
        );

        $reader = User::updateOrCreate(
            ['email' => 'reader@ruangberita.test'],
            [
                'name' => 'Bima Saputra',
                'username' => 'reader',
                'password' => Hash::make('password'),
                'role' => 'reader',
                'bio' => 'Pembaca aktif RuangBerita.',
                'location' => 'Surabaya, Indonesia',
            ]
        );

        $categoryNames = [
            'Teknologi',
            'Ekonomi',
            'Pendidikan',
            'Budaya',
            'Olahraga',
        ];

        $categories = collect($categoryNames)->mapWithKeys(function (string $name) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );

            return [$name => $category];
        });

        $articlesData = [
            [
                'user_id' => $writer->id,
                'category_id' => $categories['Teknologi']->id,
                'title' => 'Transformasi Kecerdasan Buatan di Ruang Redaksi Media Digital Indonesia',
                'excerpt' => 'Bagaimana redaksi berita modern memanfaatkan otomasi riset dan verifikasi fakta tanpa menggantikan peran jurnalis.',
                'content' => '<p>Perkembangan kecerdasan buatan generatif mendorong berbagai media nasional menata ulang alur kerja redaksi. Mulai dari transkripsi wawancara otomatis hingga pemetaan tren pembaca secara real-time, teknologi kini berfungsi sebagai asisten editorial.</p><h2>Menjaga Etika dan Akurasi Jurnalistik</h2><p>Meski efisiensi meningkat, prinsip verifikasi tetap menjadi tanggung jawab penuh jurnalis dan editor. Setiap naskah yang terbit wajib melalui penyuntingan manusia untuk memastikan konteks, akurasi data, serta keberimbangan narasumber.</p><blockquote><p>Teknologi membantu mempercepat riset, namun kepekaan empati dan verifikasi lapangan tetap menjadi inti jurnalisme berkualitas.</p></blockquote><p>Ke depan, kolaborasi antara talenta teknik dan redaksi diyakini akan melahirkan format berita interaktif yang lebih mudah dipahami publik.</p>',
                'tags' => 'AI, Jurnalisme, Media Digital',
                'status' => Article::STATUS_PUBLISHED,
                'views_count' => 1420,
                'published_at' => now()->subDays(1),
            ],
            [
                'user_id' => $secondWriter->id,
                'category_id' => $categories['Ekonomi']->id,
                'title' => 'Geliat UMKM Digital di Kota Sekunder Dorong Pertumbuhan Ekonomi Daerah',
                'excerpt' => 'Adopsi pembayaran nontunai dan logistik lokal membuka akses pasar baru bagi pelaku usaha mikro di luar kota besar.',
                'content' => '<p>Pertumbuhan transaksi digital tidak lagi terpusat di ibu kota provinsi. Dalam dua tahun terakhir, pelaku usaha mikro di kota-kota sekunder mencatatkan kenaikan pesanan lintas pulau hingga dua kali lipat.</p><p>Integrasi sistem pembayaran QRIS serta kemitraan dengan kurir daerah memangkas biaya distribusi yang sebelumnya menjadi kendala utama.</p><ul><li>Digitalisasi katalog produk dan manajemen stok sederhana</li><li>Pemanfaatan konten video pendek untuk promosi lokal</li><li>Pendampingan literasi keuangan oleh komunitas pelaku usaha</li></ul>',
                'tags' => 'UMKM, Ekonomi Digital, QRIS',
                'status' => Article::STATUS_PUBLISHED,
                'views_count' => 980,
                'published_at' => now()->subDays(2),
            ],
            [
                'user_id' => $writer->id,
                'category_id' => $categories['Pendidikan']->id,
                'title' => 'Kurikulum Literasi Data Mulai Diterapkan di Sekolah Menengah',
                'excerpt' => 'Siswa diajak membaca grafik statistik, mengenali bias informasi, dan memverifikasi sumber berita sejak bangku sekolah.',
                'content' => '<p>Sejumlah sekolah menengah mulai mengintegrasikan modul literasi data ke dalam proyek lintas mata pelajaran. Siswa tidak hanya belajar menghitung angka, tetapi juga menafsirkan visualisasi data publik.</p><p>Program ini dirancang untuk membekali generasi muda menghadapi arus informasi cepat di media sosial agar mampu membedakan fakta terverifikasi dan disinformasi.</p>',
                'tags' => 'Pendidikan, Literasi Data, Sekolah',
                'status' => Article::STATUS_PUBLISHED,
                'views_count' => 765,
                'published_at' => now()->subDays(3),
            ],
            [
                'user_id' => $secondWriter->id,
                'category_id' => $categories['Budaya']->id,
                'title' => 'Arsip Digital Naskah Nusantara: Upaya Merawat Ingatan Kolektif',
                'excerpt' => 'Komunitas filolog dan pustakawan muda berkolaborasi mendigitalkan ratusan manuskrip kuno agar dapat diakses gratis.',
                'content' => '<p>Pelestarian naskah kuno kini memasuki babak baru melalui pemindaian beresolusi tinggi dan katalog terbuka. Ribuan halaman catatan sejarah lokal yang rentan lapuk kini tersimpan aman dalam repositori digital.</p><p>Selain menyelamatkan fisik naskah, proyek ini juga menyediakan alih aksara dan ringkasan berbahasa Indonesia agar peneliti maupun masyarakat umum dapat mempelajarinya dengan mudah.</p>',
                'tags' => 'Budaya, Arsip Digital, Manuskrip',
                'status' => Article::STATUS_PUBLISHED,
                'views_count' => 640,
                'published_at' => now()->subDays(4),
            ],
            [
                'user_id' => $writer->id,
                'category_id' => $categories['Olahraga']->id,
                'title' => 'Pembinaan Atlet Muda Berbasis Sport Science Catat Hasil Positif',
                'excerpt' => 'Pemantauan kebugaran, nutrisi terukur, dan analisis biomekanik mulai diterapkan di pusat latihan regional.',
                'content' => '<p>Penerapan sport science pada pemusatan latihan usia muda membawa dampak signifikan terhadap konsistensi performa atlet. Data detak jantung, beban latihan, dan pola pemulihan kini dipantau harian.</p><p>Pelatih menekankan bahwa pendekatan ilmiah ini juga efektif menekan risiko cedera jangka panjang bagi atlet yang masih dalam masa pertumbuhan.</p>',
                'tags' => 'Olahraga, Sport Science, Atlet Muda',
                'status' => Article::STATUS_PUBLISHED,
                'views_count' => 530,
                'published_at' => now()->subDays(5),
            ],
            [
                'user_id' => $secondWriter->id,
                'category_id' => $categories['Teknologi']->id,
                'title' => 'Keamanan Siber Infrastruktur Publik Jadi Prioritas di Era Layanan Terintegrasi',
                'excerpt' => 'Audit berkala, enkripsi data warga, dan pelatihan respons insiden menjadi standar baru pengelolaan aplikasi pemerintahan.',
                'content' => '<p>Seiring terhubungnya berbagai layanan publik dalam satu portal terpadu, aspek ketahanan siber menjadi perhatian utama. Pengelola sistem dituntut menerapkan prinsip zero-trust serta audit kerentanan secara berkala.</p><p>Pakar keamanan informasi mengingatkan bahwa kesadaran pengguna internal sama pentingnya dengan penguatan firewall dan pembaruan perangkat lunak.</p>',
                'tags' => 'Keamanan Siber, Infrastruktur, Teknologi',
                'status' => Article::STATUS_PUBLISHED,
                'views_count' => 890,
                'published_at' => now()->subDays(6),
            ],
            [
                'user_id' => $writer->id,
                'category_id' => $categories['Ekonomi']->id,
                'title' => 'Prospek Energi Terbarukan untuk Kawasan Industri Ramah Lingkungan',
                'excerpt' => 'Pemasangan panel surya atap di kawasan manufaktur mulai menekan biaya operasional jangka panjang.',
                'content' => '<p>Sejumlah pengelola kawasan industri mulai beralih ke pembangkit listrik tenaga surya atap guna memenuhi target efisiensi energi dan tuntutan rantai pasok global.</p><p>Naskah ini sedang menunggu peninjauan editor sebelum diterbitkan ke halaman utama.</p>',
                'tags' => 'Energi Hijau, Industri, Ekonomi',
                'status' => Article::STATUS_PENDING,
                'views_count' => 0,
                'published_at' => null,
            ],
            [
                'user_id' => $writer->id,
                'category_id' => $categories['Pendidikan']->id,
                'title' => 'Peran Perpustakaan Kota Sebagai Ruang Kerja Bersama Generasi Muda',
                'excerpt' => 'Revitalisasi ruang baca publik menghadirkan akses internet cepat dan ruang diskusi komunitas.',
                'content' => '<p>Perpustakaan daerah bertransformasi menjadi ruang ketiga bagi pelajar, pekerja lepas, dan komunitas kreatif untuk berkolaborasi.</p>',
                'tags' => 'Perpustakaan, Komunitas, Pendidikan',
                'status' => Article::STATUS_REJECTED,
                'rejection_note' => 'Mohon tambahkan data jumlah kunjungan terbaru dan minimal dua kutipan narasumber pengelola perpustakaan.',
                'views_count' => 0,
                'published_at' => null,
            ],
        ];

        $createdArticles = [];
        foreach ($articlesData as $data) {
            $slug = Str::slug($data['title']);
            $createdArticles[] = Article::updateOrCreate(
                ['slug' => $slug],
                array_merge($data, ['slug' => $slug])
            );
        }

        $firstPublished = $createdArticles[0];
        $secondPublished = $createdArticles[1];

        Comment::firstOrCreate(
            [
                'article_id' => $firstPublished->id,
                'user_id' => $reader->id,
                'body' => 'Artikel yang sangat berimbang. Teknologi memang seharusnya membantu verifikasi, bukan menggantikan etika redaksi.',
            ],
            ['is_reported' => false]
        );

        Comment::firstOrCreate(
            [
                'article_id' => $firstPublished->id,
                'user_id' => $secondWriter->id,
                'body' => 'Setuju, pelatihan literasi AI untuk jurnalis di daerah juga sangat dibutuhkan saat ini.',
            ],
            ['is_reported' => false]
        );

        Comment::firstOrCreate(
            [
                'article_id' => $secondPublished->id,
                'user_id' => $reader->id,
                'body' => 'Promosi spam link tidak relevan - contoh komentar yang dilaporkan untuk uji moderasi.',
            ],
            ['is_reported' => true]
        );

        Bookmark::firstOrCreate([
            'user_id' => $reader->id,
            'article_id' => $firstPublished->id,
        ]);

        Bookmark::firstOrCreate([
            'user_id' => $reader->id,
            'article_id' => $secondPublished->id,
        ]);

        if (ActivityLog::count() === 0) {
            ActivityLog::create([
                'user_id' => $admin->id,
                'action' => 'system.seeded',
                'description' => 'Inisialisasi data awal RuangBerita (pengguna, kategori, dan artikel contoh).',
            ]);
        }
    }
}
