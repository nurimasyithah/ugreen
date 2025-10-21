<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\berita\edit.blade.php -->
@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')
    @php
        $indonesianTranslation = $berita->translations->where('bahasa', 'id')->first();
        $englishTranslation = $berita->translations->where('bahasa', 'en')->first();
    @endphp

    {{-- ✅ Menggunakan create-form dengan mode='edit' --}}
    <x-admin.create-form 
        :title="'Edit Berita'" 
        :description="'Perbarui informasi artikel berita PT UGREEN'"
        :mode="'edit'" 
        :method="'PUT'" 
        :form-action="route('admin.berita.update', $berita->id)"
        :form-sections="[
            [
                'title' => 'Informasi Berita Bahasa Indonesia',
                'fields' => [
                    [
                        'type' => 'text', 
                        'name' => 'translations[id][judul]', 
                        'label' => 'Judul Berita (Indonesia)', 
                        'required' => true, 
                        'value' => $indonesianTranslation->judul ?? ''
                    ],
                    [
                        'type' => 'textarea', 
                        'name' => 'translations[id][deskripsi]', 
                        'label' => 'Deskripsi Berita (Indonesia)', 
                        'required' => true, 
                        'value' => $indonesianTranslation->deskripsi ?? ''
                    ],
                ]
            ],
            [
                'title' => 'Informasi Berita Bahasa Inggris',
                'fields' => [
                    [
                        'type' => 'text', 
                        'name' => 'translations[en][judul]', 
                        'label' => 'News Title (English)', 
                        'required' => true, 
                        'value' => $englishTranslation->judul ?? ''
                    ],
                    [
                        'type' => 'textarea', 
                        'name' => 'translations[en][deskripsi]', 
                        'label' => 'Description (English)', 
                        'required' => true, 
                        'value' => $englishTranslation->deskripsi ?? ''
                    ],
                ]
            ]
        ]" 
        :sidebar-sections="[
            [
                'title' => 'Pengaturan Publikasi',
                'fields' => [
                    [
                        'type' => 'file', 
                        'name' => 'image',
                        'label' => 'Gambar Berita',
                        'required' => false,    
                    ],
                    [
                        'type' => 'text',
                        'name' => 'penulis',
                        'label' => 'Penulis',
                        'value' => $berita->penulis ?? 'Admin'
                    ]
                ]
            ],
            
        ]" 
        :action-buttons="[
            [
                'type' => 'submit',
                'text' => 'Update Berita',
                'value' => 'update',
                'class' => 'bg-[#2D4F2B] text-white hover:bg-[#1E3A1C]'
            ],
           
            [
                'type' => 'link',
                'text' => 'Batal',
                'href' => route('admin.berita.index'),
                'class' => 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            ]
        ]" />

@endsection