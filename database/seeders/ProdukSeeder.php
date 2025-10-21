<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use App\Models\ProdukTranslation;
use App\Models\Kategori;
use App\Models\KategoriTranslation;
use Illuminate\Support\Str;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            // Fraksi Berat (5 produk)
            [
                'harga' => 25000,
                'stok' => 100,
                'satuan' => 'kg',
                'image_url' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb',
                'translations' => [
                    'id' => [
                        'nama' => 'Bayam Organik',
                        'deskripsi' => 'Bayam organik segar yang ditanam tanpa pestisida kimia. Kaya akan zat besi dan vitamin A. Cocok untuk tumisan, sup, atau smoothie hijau.',
                        'manfaat' => ['Tinggi zat besi', 'Kaya vitamin A', 'Baik untuk mata', 'Meningkatkan hemoglobin', 'Sumber folat']
                    ],
                    'en' => [
                        'nama' => 'Organic Spinach',
                        'deskripsi' => 'Fresh organic spinach grown without chemical pesticides. Rich in iron and vitamin A. Perfect for stir-fries, soups, or green smoothies.',
                        'manfaat' => ['High in iron', 'Rich in vitamin A', 'Good for eyes', 'Boosts hemoglobin', 'Source of folate']
                    ]
                ],
                'categories' => ['Fraksi Berat']
            ],
            [
                'harga' => 18000,
                'stok' => 150,
                'satuan' => 'ikat',
                'image_url' => 'https://images.unsplash.com/photo-1551754655-cd27e38d2076',
                'translations' => [
                    'id' => [
                        'nama' => 'Kangkung Organik',
                        'deskripsi' => 'Kangkung organik segar yang renyah dan bergizi tinggi. Bebas pestisida, ditanam dengan metode hidroponik organik.',
                        'manfaat' => ['Kaya serat', 'Vitamin A tinggi', 'Baik untuk pencernaan', 'Rendah kalori', 'Mengandung antioksidan']
                    ],
                    'en' => [
                        'nama' => 'Organic Water Spinach',
                        'deskripsi' => 'Fresh organic water spinach that is crispy and highly nutritious. Pesticide-free, grown using organic hydroponic methods.',
                        'manfaat' => ['High fiber', 'Rich vitamin A', 'Good for digestion', 'Low calories', 'Contains antioxidants']
                    ]
                ],
                'categories' => ['Fraksi Berat']
            ],
            [
                'harga' => 35000,
                'stok' => 80,
                'satuan' => 'kg',
                'image_url' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea',
                'translations' => [
                    'id' => [
                        'nama' => 'Tomat Cherry Organik',
                        'deskripsi' => 'Tomat cherry organik yang manis dan segar, berukuran kecil dengan rasa yang kaya. Cocok untuk salad, garnish, atau dimakan langsung sebagai camilan sehat.',
                        'manfaat' => ['Tinggi vitamin C', 'Antioksidan alami', 'Baik untuk kulit', 'Rendah kalori', 'Mengandung likopen']
                    ],
                    'en' => [
                        'nama' => 'Organic Cherry Tomato',
                        'deskripsi' => 'Sweet and fresh organic cherry tomatoes, small in size with rich flavor. Perfect for salads, garnish, or eaten fresh as healthy snacks.',
                        'manfaat' => ['High vitamin C', 'Natural antioxidant', 'Good for skin', 'Low calories', 'Contains lycopene']
                    ]
                ],
                'categories' => ['Fraksi Berat']
            ],
            [
                'harga' => 28000,
                'stok' => 120,
                'satuan' => 'kg',
                'image_url' => 'https://images.unsplash.com/photo-1628773822503-930a7eaecf80',
                'translations' => [
                    'id' => [
                        'nama' => 'Selada Hijau Organik',
                        'deskripsi' => 'Selada hijau organik yang renyah dan segar, ideal untuk salad sehat. Ditanam tanpa bahan kimia berbahaya dan dipanen pada pagi hari.',
                        'manfaat' => ['Rendah kalori', 'Kaya vitamin K', 'Baik untuk tulang', 'Mengandung folat', 'Sumber serat']
                    ],
                    'en' => [
                        'nama' => 'Organic Green Lettuce',
                        'deskripsi' => 'Crispy and fresh organic green lettuce, ideal for healthy salads. Grown without harmful chemicals and harvested in the morning.',
                        'manfaat' => ['Low calories', 'Rich in vitamin K', 'Good for bones', 'Contains folate', 'Source of fiber']
                    ]
                ],
                'categories' => ['Fraksi Berat']
            ],
            [
                'harga' => 32000,
                'stok' => 90,
                'satuan' => 'kg',
                'image_url' => 'https://images.unsplash.com/photo-1583999015874-e4505253ae9e',
                'translations' => [
                    'id' => [
                        'nama' => 'Brokoli Organik',
                        'deskripsi' => 'Brokoli organik segar dengan bunga yang padat dan hijau. Superfood yang kaya nutrisi dan antioksidan alami untuk kesehatan optimal.',
                        'manfaat' => ['Tinggi vitamin C', 'Kaya serat', 'Antioksidan kuat', 'Baik untuk imunitas', 'Mengandung sulforaphane']
                    ],
                    'en' => [
                        'nama' => 'Organic Broccoli',
                        'deskripsi' => 'Fresh organic broccoli with dense, green florets. A superfood rich in nutrients and natural antioxidants for optimal health.',
                        'manfaat' => ['High vitamin C', 'Rich in fiber', 'Powerful antioxidants', 'Good for immunity', 'Contains sulforaphane']
                    ]
                ],
                'categories' => ['Fraksi Berat']
            ],

            // Fraksi Ringan (4 produk)
            [
                'harga' => 45000,
                'stok' => 60,
                'satuan' => 'kg',
                'image_url' => 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578',
                'translations' => [
                    'id' => [
                        'nama' => 'Alpukat Mentega',
                        'deskripsi' => 'Alpukat mentega premium dengan daging buah yang lembut dan creamy. Matang sempurna dengan tekstur yang kaya dan rasa yang lezat.',
                        'manfaat' => ['Lemak sehat omega-3', 'Vitamin E tinggi', 'Baik untuk jantung', 'Menyehatkan kulit', 'Mengandung kalium']
                    ],
                    'en' => [
                        'nama' => 'Butter Avocado',
                        'deskripsi' => 'Premium butter avocado with soft and creamy flesh. Perfectly ripe with rich texture and delicious taste.',
                        'manfaat' => ['Healthy omega-3 fats', 'High vitamin E', 'Good for heart', 'Healthy skin', 'Contains potassium']
                    ]
                ],
                'categories' => ['Fraksi Ringan']
            ],
            [
                'harga' => 38000,
                'stok' => 100,
                'satuan' => 'kg',
                'image_url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b',
                'translations' => [
                    'id' => [
                        'nama' => 'Pisang Cavendish Organik',
                        'deskripsi' => 'Pisang Cavendish organik yang manis dan bergizi. Cocok untuk sarapan, smoothie, atau camilan sehat untuk segala usia.',
                        'manfaat' => ['Tinggi kalium', 'Sumber energi alami', 'Baik untuk jantung', 'Mengandung vitamin B6', 'Membantu pencernaan']
                    ],
                    'en' => [
                        'nama' => 'Organic Cavendish Banana',
                        'deskripsi' => 'Sweet and nutritious organic Cavendish bananas. Perfect for breakfast, smoothies, or healthy snacks for all ages.',
                        'manfaat' => ['High in potassium', 'Natural energy source', 'Good for heart', 'Contains vitamin B6', 'Aids digestion']
                    ]
                ],
                'categories' => ['Fraksi Ringan']
            ],
            [
                'harga' => 55000,
                'stok' => 40,
                'satuan' => 'kg',
                'image_url' => 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b',
                'translations' => [
                    'id' => [
                        'nama' => 'Jeruk Nipis Organik',
                        'deskripsi' => 'Jeruk nipis organik dengan aroma segar dan rasa asam yang khas. Kaya vitamin C, cocok untuk minuman, masakan, atau pengobatan tradisional.',
                        'manfaat' => ['Vitamin C super tinggi', 'Antioksidan alami', 'Detox tubuh', 'Meningkatkan imunitas', 'Antibakteri alami']
                    ],
                    'en' => [
                        'nama' => 'Organic Lime',
                        'deskripsi' => 'Organic lime with fresh aroma and distinctive sour taste. Rich in vitamin C, perfect for drinks, cooking, or traditional medicine.',
                        'manfaat' => ['Super high vitamin C', 'Natural antioxidants', 'Body detox', 'Boosts immunity', 'Natural antibacterial']
                    ]
                ],
                'categories' => ['Fraksi Ringan']
            ],
            [
                'harga' => 42000,
                'stok' => 70,
                'satuan' => 'kg',
                'image_url' => 'https://images.unsplash.com/photo-1587132137056-bfbf0166836e',
                'translations' => [
                    'id' => [
                        'nama' => 'Mangga Harum Manis',
                        'deskripsi' => 'Mangga Harum Manis dengan tekstur daging yang lembut dan rasa manis yang khas. Buah tropis favorit yang kaya akan vitamin dan serat.',
                        'manfaat' => ['Vitamin A tinggi', 'Kaya vitamin C', 'Antioksidan alami', 'Baik untuk mata', 'Sumber beta karoten']
                    ],
                    'en' => [
                        'nama' => 'Sweet Fragrant Mango',
                        'deskripsi' => 'Sweet Fragrant Mango with soft flesh texture and distinctive sweet taste. Favorite tropical fruit rich in vitamins and fiber.',
                        'manfaat' => ['High vitamin A', 'Rich in vitamin C', 'Natural antioxidants', 'Good for eyes', 'Source of beta carotene']
                    ]
                ],
                'categories' => ['Fraksi Ringan']
            ],

            // Crud Oil (4 produk)
            [
                'harga' => 12000,
                'stok' => 150,
                'satuan' => 'ons',
                'image_url' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4',
                'translations' => [
                    'id' => [
                        'nama' => 'Bawang Merah Organik',
                        'deskripsi' => 'Bawang merah organik berkualitas premium dengan aroma harum dan rasa yang kuat. Bumbu dasar masakan Indonesia yang wajib ada di dapur.',
                        'manfaat' => ['Antioksidan tinggi', 'Anti inflamasi', 'Meningkatkan imunitas', 'Baik untuk jantung', 'Antibakteri alami']
                    ],
                    'en' => [
                        'nama' => 'Organic Shallots',
                        'deskripsi' => 'Premium quality organic shallots with fragrant aroma and strong flavor. Essential Indonesian cooking spice that must be in every kitchen.',
                        'manfaat' => ['High antioxidants', 'Anti-inflammatory', 'Boosts immunity', 'Good for heart', 'Natural antibacterial']
                    ]
                ],
                'categories' => ['Crud Oil']
            ],
            [
                'harga' => 15000,
                'stok' => 120,
                'satuan' => 'ons',
                'image_url' => 'https://images.unsplash.com/photo-1599909533265-6ee5cbaa45b6',
                'translations' => [
                    'id' => [
                        'nama' => 'Bawang Putih Organik',
                        'deskripsi' => 'Bawang putih organik dengan aroma tajam dan rasa yang khas. Bumbu utama yang memberikan cita rasa gurih pada masakan.',
                        'manfaat' => ['Allicin tinggi', 'Antibiotik alami', 'Menurunkan kolesterol', 'Antivirus', 'Meningkatkan metabolisme']
                    ],
                    'en' => [
                        'nama' => 'Organic Garlic',
                        'deskripsi' => 'Organic garlic with sharp aroma and distinctive taste. Main spice that gives savory flavor to dishes.',
                        'manfaat' => ['High allicin', 'Natural antibiotic', 'Lowers cholesterol', 'Antiviral', 'Boosts metabolism']
                    ]
                ],
                'categories' => ['Crud Oil']
            ],
            [
                'harga' => 85000,
                'stok' => 50,
                'satuan' => 'kg',
                'image_url' => 'https://images.unsplash.com/photo-1615485925600-97237c4fc1ec',
                'translations' => [
                    'id' => [
                        'nama' => 'Jahe Merah Organik',
                        'deskripsi' => 'Jahe merah organik dengan khasiat yang lebih kuat dari jahe biasa. Cocok untuk minuman hangat, jamu tradisional, atau bumbu masakan.',
                        'manfaat' => ['Anti inflamasi kuat', 'Menghangatkan tubuh', 'Baik untuk pencernaan', 'Meningkatkan imunitas', 'Antioksidan tinggi']
                    ],
                    'en' => [
                        'nama' => 'Organic Red Ginger',
                        'deskripsi' => 'Organic red ginger with stronger properties than regular ginger. Perfect for warm drinks, traditional herbal medicine, or cooking spices.',
                        'manfaat' => ['Strong anti-inflammatory', 'Warms the body', 'Good for digestion', 'Boosts immunity', 'High antioxidants']
                    ]
                ],
                'categories' => ['Crud Oil']
            ],
            [
                'harga' => 95000,
                'stok' => 30,
                'satuan' => 'kg',
                'image_url' => 'https://images.unsplash.com/photo-1615485932825-ee47e3937dda',
                'translations' => [
                    'id' => [
                        'nama' => 'Kunyit Organik',
                        'deskripsi' => 'Kunyit organik segar dengan kandungan curcumin tinggi. Rempah emas yang memiliki segudang manfaat untuk kesehatan dan kecantikan.',
                        'manfaat' => ['Curcumin tinggi', 'Anti inflamasi alami', 'Antioksidan kuat', 'Baik untuk liver', 'Mencerahkan kulit']
                    ],
                    'en' => [
                        'nama' => 'Organic Turmeric',
                        'deskripsi' => 'Fresh organic turmeric with high curcumin content. Golden spice that has numerous benefits for health and beauty.',
                        'manfaat' => ['High curcumin', 'Natural anti-inflammatory', 'Powerful antioxidants', 'Good for liver', 'Brightens skin']
                    ]
                ],
                'categories' => ['Crud Oil']
            ],


        ];

        foreach ($products as $productData) {
            $product = Produk::create([
                'harga' => $productData['harga'],
                'stok' => $productData['stok'],
                'satuan' => $productData['satuan'],
                'image_url' => $productData['image_url'],
            ]);

            // Create translations
            foreach ($productData['translations'] as $lang => $translation) {
                ProdukTranslation::create([
                    'produk_id' => $product->id,
                    'nama' => $translation['nama'],
                    'slug' => Str::slug($translation['nama']),
                    'deskripsi' => $translation['deskripsi'],
                    'manfaat' => $translation['manfaat'],
                    'bahasa' => $lang,
                ]);
            }

            // Attach categories - FIX: Cari kategori melalui translation
            foreach ($productData['categories'] as $categoryName) {
                $kategoriTranslation = KategoriTranslation::where('nama', $categoryName)
                    ->where('bahasa', 'id')
                    ->first();

                if ($kategoriTranslation) {
                    $product->kategori()->attach($kategoriTranslation->kategori_id);
                }
            }
        }
    }
}
