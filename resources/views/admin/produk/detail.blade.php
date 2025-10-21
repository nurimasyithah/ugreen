<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\produk\detail.blade.php -->
@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')
    @php
        $indonesianTranslation = $product->translations->where('bahasa', 'id')->first();
        $englishTranslation = $product->translations->where('bahasa', 'en')->first();
    @endphp

    {{-- ✅ Menggunakan create-form dengan mode='detail' --}}
    <x-admin.create-form :title="'Detail Produk'" :description="'Informasi lengkap produk PT UGREEN Essential Oil'"
        :mode="'detail'" :edit-route="route('admin.produk.edit', $product->id)" :back-route="route('admin.produk.index')"
        :form-sections="[
                        [
                            'title' => 'Informasi Produk Bahasa Indonesia',
                            'fields' => [
                                ['type' => 'text', 'label' => 'Nama Produk (Indonesia)', 'value' => $indonesianTranslation->nama ?? '-'],
                                ['type' => 'textarea', 'label' => 'Deskripsi (Indonesia)', 'rows' => 4, 'value' => $indonesianTranslation->deskripsi ?? '-'],
                                ['type' => 'list', 'label' => 'Manfaat (Indonesia)', 'value' => $indonesianTranslation->manfaat ?? []]
                            ]
                        ],
                        [
                            'title' => 'Informasi Produk Bahasa Inggris',
                            'fields' => [
                                ['type' => 'text', 'label' => 'Product Name (English)', 'value' => $englishTranslation->nama ?? '-'],
                                ['type' => 'textarea', 'label' => 'Description (English)', 'rows' => 4, 'value' => $englishTranslation->deskripsi ?? '-'],
                                ['type' => 'list', 'label' => 'Benefits (English)', 'value' => $englishTranslation->manfaat ?? []]
                            ]
                        ]
                    ]" :sidebar-sections="[
                        [
                            'title' => 'Harga & Stok',
                            'fields' => [
                                ['type' => 'currency', 'label' => 'Harga', 'value' => $product->harga ?? 0],
                                ['type' => 'number', 'label' => 'Stok', 'value' => $product->stok ?? 0],
                                ['type' => 'text', 'label' => 'Satuan', 'value' => $product->satuan ?? '-']
                            ]
                        ],
                        [
            'title' => 'Kategori Produk',
            'fields' => [
                [
                    'type' => 'checkbox',
                    'label' => 'Kategori Produk',
                    'selected_values' => $product->kategori->map(function($kategori) {
                        return [
                            'label' => $kategori->translations[1]->nama ?? 'Unknown',
                        ];
                    })->toArray()
                ],
            ],
        ],
                        [
                            'title' => 'Gambar Produk',
                            'fields' => [
                                ['type' => 'file', 'label' => 'Gambar Utama', 'value' => $product->image_url ?? null]
                            ]
            ],
                    ]" />

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add toast for edit button click
            const editButton = document.querySelector('a[href*="edit"]');
            if (editButton) {
                editButton.addEventListener('click', function() {
                    showToast.info('Membuka form edit produk...');
                });
            }

            // Add toast for back button click
            const backButton = document.querySelector('a[href*="admin/produk"]');
            if (backButton && !backButton.href.includes('edit')) {
                backButton.addEventListener('click', function() {
                    showToast.info('Kembali ke daftar produk...');
                });
            }
        });
    </script>

@endsection
