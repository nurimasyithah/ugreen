<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\berandas.blade.php -->
@extends('layouts.app')

@section('title', 'Beranda - PT UGREEN')

@section('content')
    <!-- Hero Section -->
    <div class="rounded-b-[60px] min-h-screen h-screen flex items-center bg-gradient-to-r from-gray-800 via-gray-900 to-black text-white text-center"
        style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('/images/nilam-field.png'); background-size: cover; background-position: center; background-attachment: fixed;">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="w-5/6 flex flex-col items-center mx-auto">
                <h1 class="text-4xl md:text-4xl lg:text-5xl xl:text-[80px] font-extrabold mb-4 sm:mb-6 drop-shadow-lg leading-tight tracking-[-4px]">
                    {{ __('beranda.hero_title') }}
                </h1>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <div class="min-h-screen flex items-center py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl w-full">
            <div class="flex flex-col lg:flex-row items-center gap-8 sm:gap-10 lg:gap-12 xl:gap-16">
                <!-- Text Content -->
                <div class="w-full lg:w-1/2 space-y-4 sm:space-y-6 order-2 lg:order-1">
                    <h2 class="text-2xl sm:text-3xl md:text-3xl lg:text-4xl font-bold text-[#2D4F2B] mb-4 sm:mb-6 relative pb-4">
                        {{ __('beranda.about_title') }}
                        <span class="absolute bottom-0 left-0 w-12 sm:w-16 h-1 bg-[#2D4F2B]"></span>
                    </h2>
                    <p class="text-base sm:text-lg md:text-xl text-gray-700 leading-relaxed">
                        {{ __('beranda.about_description_1') }}
                    </p>
                    <p class="text-sm sm:text-base md:text-lg text-gray-600 leading-relaxed">
                        {{ __('beranda.about_description_2') }}
                    </p>
                    <div class="pt-2 sm:pt-4">
                        <a href="/tentang-kami"
                            class="inline-block bg-[#2D4F2B] hover:bg-green-800 text-[#FFB823] px-6 py-3 md:px-8 md:py-4 rounded-lg font-medium transition-all duration-300 transform hover:scale-105 text-sm md:text-base">
                            {{ __('beranda.learn_more') }}
                        </a>
                    </div>
                </div>

                <!-- Image Content -->
                <div class="w-full lg:w-1/2 order-1 lg:order-2">
                    <div class="relative max-w-sm sm:max-w-md md:max-w-lg lg:max-w-full mx-auto">
                        <img src="/images/beranda.jpg" alt="Tentang PT UGREEN"
                            class="w-full h-auto rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Section -->
    <div class="min-h-screen flex items-center py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl w-full">
            <div class="py-6 sm:py-8 lg:py-10">
                <div class="text-center mb-8 sm:mb-10 md:mb-12">
                    <h2 class="text-2xl sm:text-3xl md:text-3xl lg:text-4xl font-bold text-[#2D4F2B] mb-4 relative pb-4 inline-block">
                        {{ __('beranda.products_title') }}
                        <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-12 sm:w-16 h-1 bg-[#2D4F2B]"></span>
                    </h2>
                    <p class="text-sm sm:text-base md:text-lg text-gray-600 max-w-3xl mx-auto leading-relaxed mt-4 sm:mt-6 px-2 sm:px-0">
                        {{ __('beranda.products_description') }}
                    </p>
                </div>

                <!-- Products Component -->
                <div class="mb-8 sm:mb-10 md:mb-12">
                    @include('components.produkBeranda')
                </div>

                <div class="text-center">
                    <a href="/produk"
                        class="inline-block bg-[#2D4F2B] hover:bg-green-800 text-white px-6 py-3 md:px-8 md:py-4 rounded-lg font-medium transition-all duration-300 transform hover:scale-105 text-sm md:text-base">
                        {{ __('beranda.products_button') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- News Section -->
    <div class="min-h-screen flex items-center py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl w-full">
            <div class="py-6 sm:py-8 lg:py-10">
                <div class="mb-8 sm:mb-10 md:mb-12">
                    <h2 class="text-2xl sm:text-3xl md:text-3xl lg:text-4xl font-bold text-[#2D4F2B] relative pb-4 inline-block">
                        {{ __('beranda.news_title') }}
                        <span class="absolute bottom-0 left-0 w-12 sm:w-16 h-1 bg-[#2D4F2B]"></span>
                    </h2>
                </div>

                <!-- News Component -->
                <div class="mb-8 sm:mb-10 md:mb-12">
                    @include('components.newsBeranda')
                </div>

                <div class="text-center">
                    <a href="/berita"
                        class="inline-block bg-[#2D4F2B] hover:bg-green-800 text-white px-6 py-3 md:px-8 md:py-4 rounded-lg font-medium transition-all duration-300 transform hover:scale-105 text-sm md:text-base">
                        {{ __('beranda.news_button') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

<!-- ✅ Additional Mobile-specific CSS -->
<style>
    /* Ensure proper mobile viewport handling */
    @media (max-width: 640px) {
        /* Fix background attachment for mobile */
        .min-h-screen {
            background-attachment: scroll !important;
        }

        /* Prevent horizontal overflow */
        body {
            overflow-x: hidden;
        }

        /* Ensure images don't overflow */
        img {
            max-width: 100%;
            height: auto;
        }

        /* Better text wrapping on small screens */
        h1, h2, h3, p {
            word-wrap: break-word;
            hyphens: auto;
        }
    }

    /* Tablet adjustments */
    @media (min-width: 641px) and (max-width: 1023px) {
        .container {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
    }

    /* Ensure sections don't collapse */
    .min-h-screen {
        min-height: 100vh;
        min-height: 100dvh; /* Dynamic viewport height for mobile */
    }

    /* Better spacing on very small screens */
    @media (max-width: 375px) {
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .text-3xl {
            font-size: 1.75rem;
        }

        .text-2xl {
            font-size: 1.5rem;
        }
    }
</style>
