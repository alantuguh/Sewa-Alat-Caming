<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $staffId = User::query()->where('role', Role::Staff)->value('id');

        $articles = [
            [
                'title' => 'Tips Memilih Tenda untuk Pemula',
                'slug' => 'tips-memilih-tenda-untuk-pemula',
                'excerpt' => 'Tenda yang pas membuat pengalaman camping jadi nyaman. Pelajari kapasitas, bahan, dan harga sewa yang wajar sebelum memutuskan.',
                'content' => '<p>Buat kamu yang baru pertama kali camping, tenda sering jadi alat pertama yang dipinjam. Sebelum menekan tombol reservasi, perhatikan tiga hal berikut.</p><h3>1. Kapasitas</h3><p>Jangan sewa tenda berdasarkan jumlah orang yang tidur saja. Kapasitas 4P idealnya untuk 3 orang dewasa plus backpack, karena lantai tenda dipakai juga untuk barang.</p><h3>2. Bahan dan double layer</h3><p>Di pegunungan Indonesia hujan bisa datang mendadak. Pilih tenda double layer dengan flysheet penuh dan seam taping. Bahan polyster tahan lebih lama dibanding plastik biasa.</p><h3>3. Anggaran sewa</h3><p>Harga sewa tenda standar berkisar Rp60.000 sampai Rp120.000 per hari. Kalau harga jauh di bawah itu, cek kondisi tenda lebih rinci sebelum dibawa turun.</p><p>Terakhir, pastikan kamu simulasi mendirikan tenda di rumah dulu. Banyak kegagalan percobaan pertama karena pasak dan pole belum dipahami.</p>',
            ],
            [
                'title' => 'Checklist Alat Camping',
                'slug' => 'checklist-alat-camping',
                'excerpt' => 'Daftar alat wajib camping di gunung maupun camping ground. Tinggal centang sebelum berangkat.',
                'content' => '<p>Checklist berikut sudah cukup untuk camping dua hari satu malam yang aman dan nyaman.</p><h3>Perlindungan</h3><ul><li>Tenda sesuai kapasitas</li><li>Flysheet tambahan</li><li>Matras dan sleeping bag</li></ul><h3>Makan dan masak</h3><ul><li>Kompor portable plus gas cadangan</li><li>Nesting set atau peralatan masak ringan</li><li>Air minum minimal 2 liter per orang per hari</li></ul><h3>Penerangan dan keamanan</h3><ul><li>Lampu tenda rechargeable</li><li>Senter atau headlamp</li><li>Powerbank dan kabel data</li></ul><h3>Lainnya</h3><ul><li>Meja dan kursi lipat</li><li>Trash bag untuk atur sampah</li><li>P3K dan obat pribadi</li></ul><p>Screenshot daftar ini supaya tidak ada yang tertinggal di rumah, dan biasakan mengecek ulang 30 menit sebelum berangkat.</p>',
            ],
            [
                'title' => 'Panduan Merawat Alat Camping',
                'slug' => 'panduan-merawat-alat-camping',
                'excerpt' => 'Alat yang dirawat dengan baik bisa bertahan bertahun-tahun. Beginilah cara merawat tenda, sleeping bag, dan kompor sewaan.',
                'content' => '<p>Alat sewa tetap butuh perhatian pengguna. Berikut cara merawatnya supaya deposit penggantian tidak berpotensi hangus.</p><h3>Tenda</h3><p>Keringkan tenda sepenuhnya sebelum dikemas. Pasang tenda lembap membuat jamur berkembang dan lapisan poliuretan cepat rusak.</p><h3>Sleeping bag</h3><p>Bilas dengan deterjen ringan atau cukup diangin-anginkan setelah dipakai. Jangan digosok kasar karena bisa merusak serat pengisolasi.</p><h3>Kompor</h3><p>Pastikan gas sudah dilepas dan tutup rapat. Bersihkan bara atau sisa bahan makanan sebelum dikembalikan.</p><h3>Umum</h3><p>Lap semua alat dengan kain kering sebelum dikembalikan ke gudang. Kalau ada kerusakan kecil, laporkan saat penyerahan supaya bisa diperiksa bersama staff.</p>',
            ],
        ];

        foreach ($articles as $article) {
            // slug sebagai kunci: jika sudah ada, data diperbarui; jika belum, dibuat baru
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'],
                    'content' => $article['content'],
                    'is_published' => true,
                    'author_id' => $staffId,
                ]
            );
        }
    }
}
