<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Produk;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = User::where('role', 'user')->get();
        $products = Produk::all();

        $statusList = ['pending', 'paid', 'shipped', 'delivered', 'canceled'];
        $statusWeights = [10, 40, 20, 25, 5]; // Bobot untuk setiap status (dalam persen)

        // Generate 50-80 transaksi
        $transactionCount = rand(1, 5);

        for ($i = 0; $i < $transactionCount; $i++) {
            $user = $users->random();
            $product = $products->random();

            // Quantity realistis berdasarkan jenis produk
            $quantity = rand(1, 5);
            if ($product->satuan === 'kg') {
                $quantity = rand(1, 3); // Untuk produk dalam kg, biasanya beli 1-3 kg
            } elseif ($product->satuan === 'ikat') {
                $quantity = rand(2, 8); // Untuk produk per ikat, bisa beli lebih banyak
            } elseif ($product->satuan === 'pot') {
                $quantity = rand(1, 2); // Tanaman hias biasanya beli sedikit
            }

            // Hitung harga total
            $totalPrice = $product->harga * $quantity;

            // Pilih status berdasarkan bobot
            $randomStatus = $this->getWeightedRandomStatus($statusList, $statusWeights);

            // Buat tanggal transaksi yang realistis (1-60 hari yang lalu)
            $createdAt = now()->subDays(rand(1, 60))->subHours(rand(0, 23))->subMinutes(rand(0, 59));

            Transaksi::create([
                'user_id' => $user->id,
                'produk_id' => $product->id,
                'jumlah' => $quantity,
                'harga' => $totalPrice,
                'no_hp' => $user->no_hp,
                'status' => 'pending',
                'created_at' => $createdAt,
                'updated_at' => $createdAt->copy()->addHours(rand(1, 48)), // Update 1-48 jam setelah dibuat
            ]);
        }
    }

    /**
     * Get weighted random status
     */
    private function getWeightedRandomStatus($statuses, $weights)
    {
        $totalWeight = array_sum($weights);
        $random = rand(1, $totalWeight);

        $currentWeight = 0;
        foreach ($statuses as $index => $status) {
            $currentWeight += $weights[$index];
            if ($random <= $currentWeight) {
                return $status;
            }
        }

        return $statuses[0]; // fallback
    }
}
