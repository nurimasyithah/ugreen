<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\berita\create.blade.php -->
@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')
    <x-admin.create-form :title="'Tambah Berita Baru'" :description="'Buat artikel berita atau pengumuman untuk PT UGREEN'"
        :form-action="route('admin.berita.store')" :form-sections="[
                            [
                                'title' => 'Informasi Berita Bahasa Indonesia',
                                'fields' => [
                                    [
                                        'type' => 'text',
                                        'name' => 'translations[id][judul]',  // ✅ Match seeder structure
                                        'label' => 'Judul Berita (Indonesia)',
                                        'required' => true,
                                        'placeholder' => 'Contoh: Manfaat Bercocok Tanam Organik untuk Kesehatan',
                                        'maxlength' => 200,
                                        'hint' => 'Maksimal 200 karakter'
                                    ],
                                    [
                                        'type' => 'textarea',
                                        'name' => 'translations[id][deskripsi]',  // ✅ Match seeder structure
                                        'label' => 'Deskripsi Berita (Indonesia)',
                                        'required' => true,
                                        'rows' => 8,
                                        'placeholder' => 'Bercocok tanam organik tidak hanya baik untuk lingkungan, tetapi juga memberikan manfaat kesehatan yang luar biasa...',
                                        'hint' => 'Tuliskan deskripsi lengkap dalam bahasa Indonesia'
                                    ]
                                ]
                            ],
                            [
                                'title' => 'Informasi Berita Bahasa Inggris',
                                'fields' => [
                                    [
                                        'type' => 'text',
                                        'name' => 'translations[en][judul]',  // ✅ Match seeder structure
                                        'label' => 'News Title (English)',
                                        'required' => true,
                                        'placeholder' => 'Example: Benefits of Organic Farming for Health',
                                        'maxlength' => 200,
                                        'hint' => 'Maximum 200 characters'
                                    ],
                                    [
                                        'type' => 'textarea',
                                        'name' => 'translations[en][deskripsi]',  // ✅ Match seeder structure
                                        'label' => 'News Description (English)',
                                        'required' => true,
                                        'rows' => 8,
                                        'placeholder' => 'Organic farming is not only good for the environment, but also provides extraordinary health benefits...',
                                        'hint' => 'Write complete description in English'
                                    ]
                                ]
                            ]
                        ]" :sidebar-sections="[
                            [
                                'title' => 'Gambar Berita',
                                'fields' => [
                                    [
                                        'type' => 'file',
                                        'name' => 'image',  // ✅ Match seeder structure
                                        'label' => 'Gambar Berita',
                                        'required' => true,
                                        'placeholder' => 'https://example.com/images/organic-farming.jpg',
                                        'hint' => 'Masukkan URL gambar atau upload gambar'
                                    ],
                                
                                ]
                            ],

                        ]" :action-buttons="[
                            [
                                'type' => 'submit',
                                'text' => 'Publikasi Berita',
                                'value' => 'publish',
                                'class' => 'bg-[#2D4F2B] text-white hover:bg-[#1E3A1C] focus:ring-4 focus:ring-[#2D4F2B]/20'
                            ],
                            [
                                'type' => 'link',
                                'text' => 'Batal',
                                'href' => route('admin.berita.index'),
                                'class' => 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'
                            ]
                        ]" />
@endsection