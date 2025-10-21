<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\berita\detail.blade.php -->
@extends('layouts.admin')

@section('title', 'Detail Berita')

@section('content')
    @php
        // Get translations for Indonesian and English
        $indonesianTranslation = $berita->translations->where('bahasa', 'id')->first();
        $englishTranslation = $berita->translations->where('bahasa', 'en')->first();
    @endphp

    {{-- ✅ Menggunakan create-form dengan mode='detail' --}}
    <x-admin.create-form :title="'Detail Berita'" :description="'Informasi lengkap artikel berita PT UGREEN'"
        :mode="'detail'" :edit-route="route('admin.berita.edit', $berita->id)" :back-route="route('admin.berita.index')"
        :form-sections="[
                [
                    'title' => 'Informasi Berita Bahasa Indonesia',
                    'fields' => [
                        [
                            'type' => 'text', 
                            'label' => 'Judul Berita (Indonesia)', 
                            'value' => $indonesianTranslation->judul ?? '-'
                        ],

                        [
                            'type' => 'text_justify', 
                            'label' => 'Deskripsi (Indonesia)', 
                            'value' => $indonesianTranslation->deskripsi ?? '-',
                            'justify' => true 
                        ],

                    ]
                ],
                [
                    'title' => 'Informasi Berita Bahasa Inggris',
                    'fields' => [
                        [
                            'type' => 'text', 
                            'label' => 'News Title (English)', 
                            'value' => $englishTranslation->judul ?? '-'
                        ],
                        [
                            'type' => 'text_justify', 
                            'label' => 'Description (English)', 
                            'value' => $englishTranslation->deskripsi ?? '-',
                            'justify' => true 
                        ],
                    ]
                ]
            ]" :sidebar-sections="[
                [
                    'title' => 'Informasi Publikasi',
                    'fields' => [
                        [
                            'type' => 'text', 
                            'label' => 'Tanggal Publikasi', 
                            'value' => $berita->created_at ? $berita->created_at->format('d M Y H:i') : '-'
                        ],
                        [
                            'type' => 'text', 
                            'label' => 'Penulis', 
                            'value' => $berita->penulis ?? 'Admin'
    ],
     [
                            'type' => 'file', 
                            'label' => 'Gambar Berita', 
                            'value' => $berita->image_url ?? '-'
                        ]
                    ]
                ],


            ]" />

@endsection