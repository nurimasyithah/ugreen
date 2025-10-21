<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\produk\edit.blade.php -->
@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
    @php
        $indonesianTranslation = $product->translations->where('bahasa', 'id')->first();
        $englishTranslation = $product->translations->where('bahasa', 'en')->first();

        // Generate dynamic kategori options dari database
        $kategoriOptions = [];
        $selectedKategoriIds = $product->kategori->pluck('id')->toArray();

        if (isset($kategoriList) && $kategoriList->count() > 0) {
            foreach ($kategoriList as $kategori) {
                $indonesianKategori = $kategori->translations->where('bahasa', 'id')->first();
                $englishKategori = $kategori->translations->where('bahasa', 'en')->first();

                $kategoriOptions[] = [
                    'name' => 'kategori_ids[]',
                    'value' => $kategori->id,
                    'label' => $indonesianKategori ? $indonesianKategori->nama : 'Kategori #' . $kategori->id,
                    'description' => $englishKategori ? $englishKategori->nama : '',
                    'checked' => in_array($kategori->id, $selectedKategoriIds),
                ];
            }
        } else {
            // Fallback jika tidak ada kategori
            $kategoriOptions = [
                [
                    'name' => 'kategori_ids[]',
                    'value' => '',
                    'label' => 'Belum ada kategori tersedia',
                    'description' => 'Silakan tambah kategori terlebih dahulu',
                    'disabled' => true,
                ],
            ];
        }
    @endphp
    {{-- ✅ Menggunakan create-form dengan mode='edit' --}}
    <x-admin.create-form :title="'Edit Produk'" :description="'Perbarui informasi produk PT UGREEN Essential Oil'" :mode="'edit'" :method="'PUT'" :form-action="route('admin.produk.update', $product->id)"
        :form-sections="[
            [
                'title' => 'Informasi Produk Bahasa Indonesia',
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'translations[id][nama]',
                        'label' => 'Nama Produk (Indonesia)',
                        'required' => true,
                        'value' => $indonesianTranslation->nama ?? '',
                    ],
                    [
                        'type' => 'textarea',
                        'name' => 'translations[id][deskripsi]',
                        'label' => 'Deskripsi (Indonesia)',
                        'rows' => 4,
                        'required' => true,
                        'value' => $indonesianTranslation->deskripsi ?? '',
                    ],
                    [
                        'type' => 'dynamic_list',
                        'name' => 'translations[id][manfaat]',
                        'label' => 'Manfaat Produk (Indonesia)',
                        'required' => true,
                        'placeholder' => 'Contoh: Tinggi zat besi',
                        'hint' => 'Klik tanda + untuk menambah manfaat lainnya',
                        'min_items' => 1,
                        'max_items' => 10,
                        'value' => $indonesianTranslation->manfaat ?? [],
                    ],
                ],
            ],
            [
                'title' => 'Informasi Produk Bahasa Inggris',
                'fields' => [
                    [
                        'type' => 'text',
                        'name' => 'translations[en][nama]',
                        'label' => 'Product Name (English)',
                        'required' => true,
                        'value' => $englishTranslation->nama ?? '',
                    ],
                    [
                        'type' => 'textarea',
                        'name' => 'translations[en][deskripsi]',
                        'label' => 'Description (English)',
                        'rows' => 4,
                        'required' => true,
                        'value' => $englishTranslation->deskripsi ?? '',
                    ],
                    [
                        'type' => 'dynamic_list',
                        'name' => 'translations[en][manfaat]',
                        'label' => 'Product Benefits (English)',
                        'required' => true,
                        'placeholder' => 'Example: High in iron',
                        'hint' => 'Click + to add more benefits',
                        'min_items' => 1,
                        'max_items' => 10,
                        'value' => $englishTranslation->manfaat ?? [],
                    ],
                ],
            ],
        ]" :sidebar-sections="[
            [
                'title' => 'Harga & Stok',
                'fields' => [
                    [
                        'type' => 'number',
                        'name' => 'harga',
                        'label' => 'Harga (Rp)',
                        'required' => true,
                        'value' => $product->harga ?? '',
                    ],
                    [
                        'type' => 'number',
                        'name' => 'stok',
                        'label' => 'Stok',
                        'required' => true,
                        'value' => $product->stok ?? '',
                    ],
                    [
                        'type' => 'text',
                        'name' => 'satuan',
                        'label' => 'Satuan',
                        'required' => true,
                        'value' => $product->satuan ?? '',
                    ],
                ],
            ],
            [
                'title' => 'Kategori Produk',
                'fields' => [
                    [
                        'type' => 'checkbox',
                        'label' => 'Pilih Kategori yang Sesuai',
                        'selected' => $product->kategori->pluck('id')->toArray(), // ✅ Selected categories
                        'options' => $kategoriOptions,
                    ],
                ],
            ],
            [
                'title' => 'Gambar',
                'fields' => [
                    ['type' => 'file', 'name' => 'image', 'label' => 'Upload Gambar Baru', 'accept' => 'image/*'],
                ],
            ],
        ]" :action-buttons="[
            [
                'type' => 'submit',
                'text' => 'Update Produk',
                'value' => 'update',
                'class' => 'bg-[#2D4F2B] text-white hover:bg-[#1E3A1C]',
            ],
            [
                'type' => 'link',
                'text' => 'Batal',
                'href' => route('admin.produk.index'),
                'class' => 'bg-gray-100 text-gray-700 hover:bg-gray-200',
            ],
        ]" />

@endsection
