<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notifikasi;
use App\Models\User;

class NotifikasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = User::where('role', 'user')->get();

        $notifications = [
            // Welcome Messages
            'Selamat datang di UGreen! Nikmati pengalaman berbelanja produk organik terbaik dengan kualitas premium.',
            'Terima kasih telah bergabung dengan keluarga UGreen. Dapatkan akses ke produk organik berkualitas tinggi.',

            // Order Related
            'Pesanan #UG2025001 Anda sedang diproses. Estimasi waktu pengiriman 2-3 hari kerja.',
            'Pesanan Anda telah dikemas dengan baik dan siap dikirim. Cek nomor resi untuk tracking pengiriman.',
            'Pesanan #UG2025002 telah sampai di tujuan. Terima kasih atas kepercayaan Anda berbelanja di UGreen.',
            'Konfirmasi pembayaran Anda telah diterima. Pesanan akan segera diproses dalam 1x24 jam.',

            // Promotions
            'Flash Sale! Diskon hingga 30% untuk semua produk sayuran organik. Berlaku hingga akhir minggu.',
            'Promo Hari Raya: Beli 2 gratis 1 untuk kategori buah-buahan segar. Jangan sampai terlewat!',
            'Member VIP mendapat diskon khusus 25% untuk pembelian minimal Rp 200.000. Kode: VIP25',
            'Gratis ongkir se-Indonesia untuk pembelian produk tanaman hias di atas Rp 150.000.',

            // Product Updates
            'Stok terbatas! Alpukat Mentega premium hanya tersisa 10 kg. Pesan sekarang sebelum kehabisan.',
            'Produk baru telah tiba: Madu Organik Murni dari petani lokal Malang. Coba sekarang!',
            'Restock alert: Bayam Organik favorit Anda kembali tersedia dengan kualitas terbaik.',
            'Pre-order dibuka: Mangga Harum Manis musim ini. Dapatkan harga spesial untuk pemesanan awal.',

            // Educational Content
            'Artikel terbaru: "5 Tips Mudah Memulai Hidup Sehat dengan Makanan Organik". Baca sekarang!',
            'Video tutorial: Cara membuat kompos organik di rumah. Tonton di channel YouTube UGreen.',
            'Tips berkebun: Panduan lengkap menanam sayuran organik di lahan sempit. Download e-book gratis.',
            'Webinar gratis: "Smart Farming untuk Pemula" bersama ahli pertanian. Daftar sekarang!',

            // Community & Reviews
            'Terima kasih atas review 5 bintang untuk Tomat Cherry Organik. Cerita Anda menginspirasi banyak orang.',
            'Bergabunglah dengan komunitas UGreen Growers. Sharing pengalaman berkebun dan dapatkan tips eksklusif.',
            'Customer spotlight: Pak Budi berhasil panen 20 kg sayuran dari paket benih organik UGreen.',

            // Policy & Updates
            'Update kebijakan: Pengiriman express kini tersedia untuk wilayah Jabodetabek dengan biaya tambahan.',
            'Sistem pembayaran baru: Kini UGreen menerima pembayaran melalui e-wallet dan QRIS.',
            'Jam operasional customer service diperpanjang: Senin-Jumat 08:00-20:00, Sabtu-Minggu 09:00-17:00.',

            // Seasonal & Special Events
            'Peringatan Hari Lingkungan Hidup: Dapatkan totebag ramah lingkungan gratis untuk setiap pembelian.',
            'Program CSR UGreen: 1% dari keuntungan bulan ini akan disumbangkan untuk reboisasi hutan.',
            'Kompetisi foto: Bagikan foto hasil panen dari produk UGreen dan menangkan voucher belanja Rp 500.000.',

            // Loyalty Program
            'Selamat! Anda telah mencapai status Silver Member. Nikmati benefit eksklusif dan poin reward berlipat.',
            'Poin reward Anda sudah mencapai 1.500 poin. Tukarkan dengan produk gratis atau diskon menarik.',
            'Undang teman berbelanja di UGreen dan dapatkan cashback Rp 25.000 untuk setiap referral yang berhasil.'
        ];

        foreach ($users as $user) {
            // Setiap user mendapat 3-7 notifikasi dengan variasi yang berbeda
            $notificationCount = rand(3, 7);
            $userNotifications = collect($notifications)->random($notificationCount);

            foreach ($userNotifications as $index => $notification) {
                Notifikasi::create([
                    'user_id' => $user->id,
                    'judul' => $notification,
                    'is_read' => $index < ($notificationCount - rand(1, 3)) ? 1 : 0, // Beberapa notifikasi terbaru belum dibaca
                    'created_at' => now()->subDays(rand(0, 30))->subHours(rand(0, 23)), // Notifikasi dari 0-30 hari yang lalu
                ]);
            }
        }
    }
}
