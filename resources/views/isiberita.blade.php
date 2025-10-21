<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\isiberita.blade.php -->
@extends('layouts.app')

@section('title', 'Aceh kembali Ekspor Minyak Nilam ke Prancis - PT UGREEN')

@section('content')
    <!-- Breadcrumb Section -->
    {{-- <div class="bg-white pt-6">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="flex items-center gap-4">
                <button onclick="history.back()"
                    class="text-[#2D4F2B] hover:text-[#256a23] font-bold text-xl transition-all duration-300 hover:-translate-x-1">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <nav class="text-sm mt-2 border-b border-gray-200 pb-2">
                    <ol class="flex items-center space-x-2">
                        <li><a href="/" class="text-[#2D4F2B] hover:underline font-medium">Beranda</a></li>
                        <li class="text-gray-400">/</li>
                        <li><a href="/berita" class="text-[#2D4F2B] hover:underline font-medium">Berita</a></li>
                        <li class="text-gray-400">/</li>
                        <li class="text-gray-600">{{ $berita->translations[0]->judul }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div> --}}

    <!-- Main Content -->
    <div class="bg-white py-28 md:py-32">
        <div class="container mx-auto px-4 max-w-4xl">
            <article class="bg-white">

                <!-- Article Header -->
                <div class="text-center mb-8">
                    <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-[#2D4F2B] mb-6 leading-tight">
                        {{ $berita->translations[0]->judul }}
                    </h1>
                    <div class="w-24 h-1 bg-[#2D4F2B] mx-auto mb-6"></div>

                    <!-- Article Meta -->
                    <div class="flex items-center justify-center gap-6 text-sm text-gray-600 border-t border-gray-200 pt-4">
                        <span class="flex items-center gap-2">
                            <i class="far fa-calendar-alt"></i>
                            {{ $berita->created_at->format('d M Y') }}
                        </span>
                        <span class="text-gray-400">|</span>
                        <span class="flex items-center gap-2">
                            <i class="far fa-user"></i>
                            {{$berita->author->nama}}
                        </span>
                    </div>
                </div>

                <!-- Article Image -->
                <div class="mb-8">
                    <img src="{{ asset($berita->image_url) }}" alt="{{ $berita->translations[0]->judul }}"
                        class="w-full rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                </div>

                <!-- Article Content -->
                <div class="prose prose-lg max-w-none">
                    <div class="text-gray-700 leading-relaxed space-y-6 text-justify">
        <p>
            {!! nl2br(e($berita->translations[0]->deskripsi)) !!}
        </p>
                    </div>
                </div>

                <!-- Share Section -->
                {{-- <div class="bg-gray-50 rounded-2xl p-6 my-8 text-center">
                    <h4 class="text-lg font-bold text-[#2D4F2B] mb-4">Bagikan Artikel Ini</h4>
                    <div class="flex justify-center gap-3 flex-wrap">
                        <a href="#"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105 hover:-translate-y-1 shadow-md hover:shadow-lg">
                            <i class="fab fa-facebook-f mr-2"></i>Facebook
                        </a>
                        <a href="#"
                            class="bg-blue-400 hover:bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105 hover:-translate-y-1 shadow-md hover:shadow-lg">
                            <i class="fab fa-twitter mr-2"></i>Twitter
                        </a>
                        <a href="#"
                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105 hover:-translate-y-1 shadow-md hover:shadow-lg">
                            <i class="fab fa-whatsapp mr-2"></i>WhatsApp
                        </a>
                        <a href="#"
                            class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105 hover:-translate-y-1 shadow-md hover:shadow-lg">
                            <i class="fab fa-linkedin-in mr-2"></i>LinkedIn
                        </a>
                    </div>
                </div> --}}

                <!-- Article Navigation -->
                <div class="border-t-2 border-gray-200 pt-8 mt-12">
                    <div class="flex md:flex-row justify-center items-center gap-4">
                        <a href="/berita"
                            class="bg-[#2D4F2B] hover:bg-[#256a23] text-white px-6 py-3 rounded-full font-medium transition-all duration-300 transform hover:scale-105 hover:-translate-y-1 shadow-lg hover:shadow-xl flex items-center gap-2">
                            <i class="fas fa-list"></i>
                            Semua Berita
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </div>

    <!-- Related Articles Section -->
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4 max-w-6xl">
            <h3 class="text-2xl md:text-3xl font-bold text-[#2D4F2B] mb-8 text-center">
                Artikel Terbaru
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Related Article 1 -->
                @foreach ($beritaAll as $data)
                    <a href="{{ route('news.detail', $data->id) }}">
                        <div class="bg-white rounded-xl shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300 overflow-hidden cursor-pointer"
                            onclick="navigateToNews()">
                            <img src="{{ asset($data->image_url) }}" alt="{{ $data->translations[0]->judul }}"
                                class="w-full h-48 object-cover">
                            <div class="p-5">
                                <div class="text-gray-500 text-xs mb-2">{{ $data->created_at->format('d F Y') }}</div>
                                <h4 class="text-[#2D4F2B] text-lg font-bold leading-tight mb-3">
                                    {{ $data->translations[0]->judul }}
                                </h4>
                                <p class="text-gray-600 text-sm">
                                    {{ Str::limit($data->translations[0]->deskripsi, 50, '...') }}
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        function navigateToNews() {
            window.location.href = '/berita';
        }
    </script>
@endsection
