<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\news.blade.php -->
@extends('layouts.app')

@section('title', 'Berita & Informasi - PT UGREEN')

@section('content')
    <!-- Hero Section -->
    <div class=" rounded-b-[60px] h-screen flex items-center bg-gradient-to-r from-gray-800 via-gray-900 to-black text-white text-center"
        style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('/images/nilam-field.png'); background-size: cover; background-position: center;">
        <div class="container mx-auto px-4 w-4/6">
            <h1 class="text-3xl md:text-4xl lg:text-5xl xl:text-[80px] font-[700] mb-6 drop-shadow-lg leading-tight">
                {{__('news.hero_title') }}
            </h1>
        </div>
    </div>

    <!-- News Page Content -->
    <div class="py-12 md:py-16 lg:py-20">
        <div class="container mx-auto px-4 max-w-6xl">
            <!-- Featured News -->

            <div class=" bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer mb-10"
                onclick="openNewsDetail('{{ $featured->translations[0]->slug }}')">
                <div class="relative">
                    <img src="{{ $featured->image_url }}" alt="{{ $featured->translations[0]->judul }}"
                        class="w-full h-48 md:h-72 object-cover">
                    <div
                        class="absolute top-4 left-4 bg-yellow-400 text-white px-3 py-1.5 rounded-lg text-xs font-bold z-10">
                        {{ __('news.featured_label') }}
                    </div>
                </div>
                <div class="p-6 md:p-8">
                    <div class="text-gray-600 text-sm mb-2">{{ $featured->created_at->translatedFormat('d F Y') }}</div>
                    <h2 class="text-xl md:text-2xl font-bold text-[#2D4F2B] mb-4 leading-tight">
                        {{ $featured->translations[0]->judul }}
                    </h2>
                    <p class="text-gray-700 text-base md:text-lg leading-relaxed mb-6">
                        {{ Str::limit($featured->translations[0]->deskripsi, 150) }}
                    </p>
                    <a href="{{ route('news.detail', $featured->id) }}"
                        class="bg-[#2D4F2B] hover:bg-[#256a23] text-white px-6 py-3 rounded-lg text-sm font-bold transition-all duration-300 transform hover:-translate-y-0.5 shadow-md hover:shadow-lg">
                        {{ __('news.read_more_button') }}
                    </a>
                </div>
            </div>



            <!-- Subtitle Banner -->
            <div
                class="bg-gradient-to-br from-white/90 to-gray-50/90 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 p-6 md:p-8 mb-8 text-center">
                <p class="text-[#2D4F2B] font-bold text-base md:text-lg leading-relaxed max-w-4xl mx-auto">
                    {{__('news.banner_text') }}
                </p>
            </div>

            <!-- News Grid Section -->

            <!-- News Grid -->
            @include('components.news')
        </div>
    </div>

    <script>
        function openNewsDetail(newsId) {
            // Navigasi menggunakan Laravel route dengan slug parameter
            window.location.href = `/berita/${newsId}`;
        }
    </script>
@endsection
