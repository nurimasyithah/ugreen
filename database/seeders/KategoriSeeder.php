<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\KategoriTranslation;
use Illuminate\Support\Str;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'id' => ['nama' => 'Fraksi Berat', 'slug' => 'fraksi-berat'],
                'en' => ['nama' => 'Heavy Fraction', 'slug' => 'heavy-fraction']
            ],
            [
                'id' => ['nama' => 'Fraksi Ringan', 'slug' => 'fraksi-ringan'],
                'en' => ['nama' => 'Light Fraction', 'slug' => 'light-fraction']
            ],
            [
                'id' => ['nama' => 'Crud Oil', 'slug' => 'crud-oil'],
                'en' => ['nama' => 'Crud Oil', 'slug' => 'crud-oil-en']
            ],
        ];

        foreach ($categories as $categoryData) {
            // Buat kategori utama
            $kategori = Kategori::create([]);

            // Buat translation untuk bahasa Indonesia
            KategoriTranslation::create([
                'kategori_id' => $kategori->id,
                'nama' => $categoryData['id']['nama'],
                'slug' => $categoryData['id']['slug'],
                'bahasa' => 'id'
            ]);

            // Buat translation untuk bahasa Inggris
            KategoriTranslation::create([
                'kategori_id' => $kategori->id,
                'nama' => $categoryData['en']['nama'],
                'slug' => $categoryData['en']['slug'],
                'bahasa' => 'en'
            ]);
        }
    }
}
