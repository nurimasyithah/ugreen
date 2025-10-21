@extends('layouts.app')

@section('title', 'Tentang Kami - PT UGREEN')

@section('content')
    <!-- Hero Section -->
    <div class="rounded-b-[60px] min-h-screen h-screen flex items-center bg-gradient-to-r from-gray-800 via-gray-900 to-black text-white text-center"
        style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('images/nilam-field.png') }}'); background-size: cover; background-position: center; background-attachment: fixed;">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl w-full">
            <div class="py-8 sm:py-12 lg:py-0 flex justify-center items-center">
        
                <h1
                    class="text-3xl md:text-4xl lg:text-5xl xl:text-[80px] font-[700] mb-4 sm:mb-6 drop-shadow-lg leading-tight">
                    {{ __('about.hero_title') }}
                </h1>
            </div>
        </div>
    </div>

    <!-- Company Overview -->
    <div class="min-h-screen flex items-center py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl w-full">
            <div class="flex flex-col lg:flex-row items-center gap-6 sm:gap-8 lg:gap-16">
                <div class="w-full lg:w-1/2 order-2 lg:order-1">
                    <h2
                        class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-[#2D4F2B] mb-4 sm:mb-6 relative pb-3 sm:pb-4">
                        {{ __('about.profile_title') }}
                        <span class="absolute bottom-0 left-0 w-12 sm:w-16 h-1 bg-[#2D4F2B]"></span>
                    </h2>
                    <div class="space-y-4 sm:space-y-6 text-gray-700">
                        <p class="text-base sm:text-lg md:text-xl leading-relaxed">
                            {{ __('about.profile_desc_1') }}
                        </p>
                        <p class="text-sm sm:text-base leading-relaxed">
                            {{ __('about.profile_desc_2') }}
                        </p>
                        <p class="text-sm sm:text-base leading-relaxed">
                            {{ __('about.profile_desc_3') }}
                        </p>
                        <!-- Button Selengkapnya -->
                        <div class="mt-6">
                            <a href="https://drive.google.com/file/d/1wxTY7i4CUTIYSiyJkjPswxKLEUy7Rx7U/view?usp=drive_link"
                                target="_blank"
                                class="inline-flex items-center px-6 py-3 bg-[#2D4F2B] text-white font-semibold rounded-lg hover:bg-green-700 transition-colors duration-300 shadow-lg hover:shadow-xl">
                                <span>{{ __('about.selengkapnya') }}</span>
                                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 order-1 lg:order-2">
                    <!-- YouTube Video Embed -->
                    <div class="relative w-full h-0 pb-[56.25%] rounded-xl overflow-hidden shadow-lg">
                        <iframe class="absolute top-0 left-0 w-full h-full"
                            src="https://www.youtube.com/embed/3VRJuyl1tvQ?si=xmLIU3uLkCYXgsaN"
                            title="PT UGREEN Company Profile" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- About Aceh Section -->
    <div class="min-h-screen/20 flex items-center py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl w-full">
            <div class="flex flex-col lg:flex-row items-center gap-6 sm:gap-8 lg:gap-16">
                <div class="w-full lg:w-1/2 order-1 lg:order-1">
                    <!-- YouTube Video Embed -->
                    <div class="relative w-full h-0 pb-[56.25%] rounded-xl overflow-hidden shadow-lg">
                        <iframe class="absolute top-0 left-0 w-full h-full"
                            src="https://www.youtube.com/embed/H9fAPXXgwV4?si=NjKRs8llVjSwQPjM" title="Tentang Aceh"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 order-2 lg:order-2">
                    <h2
                        class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-[#2D4F2B] mb-4 sm:mb-6 relative pb-3 sm:pb-4">
                        {{ __('about.about_aceh_title') }}
                        <span class="absolute bottom-0 left-0 w-12 sm:w-16 h-1 bg-[#2D4F2B]"></span>
                    </h2>
                    <div class="space-y-4 sm:space-y-6 text-gray-700">
                        <p class="text-base sm:text-lg md:text-xl leading-relaxed">
                            {{ __('about.about_aceh_desc_1') }}
                        </p>
                        <p class="text-sm sm:text-base leading-relaxed">
                            {{ __('about.about_aceh_desc_2') }}
                        </p>
                        <p class="text-sm sm:text-base leading-relaxed">
                            {{ __('about.about_aceh_desc_3') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vision & Mission -->
    <div class="min-h-screen flex items-center py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl w-full">
            <div class="text-center mb-8 sm:mb-10 md:mb-12">
                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-[#2D4F2B] mb-3 sm:mb-4">
                    {{ __('about.vision_mission_title') }}
                </h2>
                <div class="w-16 sm:w-24 h-1 bg-[#2D4F2B] mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
                <!-- Visi -->
                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-lg hover:shadow-xl transition-all duration-300">
                    <div class="text-center mb-4 sm:mb-6">
                        <div
                            class="w-12 h-12 sm:w-16 sm:h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4">
                            <span class="text-xl sm:text-2xl">👁️</span>
                        </div>
                        <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-[#2D4F2B]">{{ __('about.vision_title') }}
                        </h3>
                    </div>
                    <p class="text-gray-700 text-center leading-relaxed text-sm sm:text-base md:text-lg">
                        {{ __('about.vision_text') }}
                    </p>
                </div>

                <!-- Misi -->
                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-lg hover:shadow-xl transition-all duration-300">
                    <div class="text-center mb-4 sm:mb-6">
                        <div
                            class="w-12 h-12 sm:w-16 sm:h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4">
                            <span class="text-xl sm:text-2xl">🎯</span>
                        </div>
                        <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-[#2D4F2B]">{{ __('about.mission_title') }}
                        </h3>
                    </div>
                    <ul class="space-y-2 sm:space-y-3 text-gray-700">
                        <li class="flex items-start gap-2 sm:gap-3">
                            <span class="text-green-600 mt-1 text-sm sm:text-base">✓</span>
                            <span class="text-sm sm:text-base">{{ __('about.mission_1') }}</span>
                        </li>
                        <li class="flex items-start gap-2 sm:gap-3">
                            <span class="text-green-600 mt-1 text-sm sm:text-base">✓</span>
                            <span class="text-sm sm:text-base">{{ __('about.mission_2') }}</span>
                        </li>
                        <li class="flex items-start gap-2 sm:gap-3">
                            <span class="text-green-600 mt-1 text-sm sm:text-base">✓</span>
                            <span class="text-sm sm:text-base">{{ __('about.mission_3') }}</span>
                        </li>
                        <li class="flex items-start gap-2 sm:gap-3">
                            <span class="text-green-600 mt-1 text-sm sm:text-base">✓</span>
                            <span class="text-sm sm:text-base">{{ __('about.mission_4') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Company History -->
    <div class="min-h-screen flex items-center py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl w-full">
            <div class="text-center mb-8 sm:mb-10 md:mb-12">
                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-[#2D4F2B] mb-3 sm:mb-4">
                    {{ __('about.history_title') }}
                </h2>
            </div>

            <div class="relative">
                <!-- Timeline Line -->
                <div
                    class="absolute left-1/2 transform -translate-x-1/2 w-1 h-full bg-gradient-to-b from-green-600 to-green-400 rounded-full hidden lg:block">
                </div>

                <div class="space-y-8 sm:space-y-12">
                    <!-- Timeline Item 1 -->
                    <div class="flex flex-col lg:flex-row items-center gap-6 sm:gap-8">
                        <div class="w-full lg:w-1/2 lg:text-right">
                            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-lg border border-gray-200">
                                <h3 class="text-lg sm:text-xl font-bold text-[#2D4F2B] mb-2">
                                    {{ __('about.history_2020_title') }}</h3>
                                <p class="text-gray-700 text-sm sm:text-base">{{ __('about.history_2020_desc') }}</p>
                            </div>
                        </div>
                        <div
                            class="hidden lg:block w-3 h-3 sm:w-4 sm:h-4 bg-green-600 rounded-full border-4 border-white shadow-lg flex-shrink-0">
                        </div>
                        <div class="w-full lg:w-1/2"></div>
                    </div>

                    <!-- Timeline Item 2 -->
                    <div class="flex flex-col lg:flex-row items-center gap-6 sm:gap-8">
                        <div class="w-full lg:w-1/2"></div>
                        <div
                            class="hidden lg:block w-3 h-3 sm:w-4 sm:h-4 bg-green-600 rounded-full border-4 border-white shadow-lg flex-shrink-0">
                        </div>
                        <div class="w-full lg:w-1/2">
                            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-lg border border-gray-200">
                                <h3 class="text-lg sm:text-xl font-bold text-[#2D4F2B] mb-2">
                                    {{ __('about.history_2021_title') }}</h3>
                                <p class="text-gray-700 text-sm sm:text-base">{{ __('about.history_2021_desc') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline Item 3 -->
                    <div class="flex flex-col lg:flex-row items-center gap-6 sm:gap-8">
                        <div class="w-full lg:w-1/2 lg:text-right">
                            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-lg border border-gray-200">
                                <h3 class="text-lg sm:text-xl font-bold text-[#2D4F2B] mb-2">
                                    {{ __('about.history_2022_title') }}</h3>
                                <p class="text-gray-700 text-sm sm:text-base">{{ __('about.history_2022_desc') }}</p>
                            </div>
                        </div>
                        <div
                            class="hidden lg:block w-3 h-3 sm:w-4 sm:h-4 bg-green-600 rounded-full border-4 border-white shadow-lg flex-shrink-0">
                        </div>
                        <div class="w-full lg:w-1/2"></div>
                    </div>

                    <!-- Timeline Item 4 -->
                    <div class="flex flex-col lg:flex-row items-center gap-6 sm:gap-8">
                        <div class="w-full lg:w-1/2"></div>
                        <div
                            class="hidden lg:block w-3 h-3 sm:w-4 sm:h-4 bg-green-600 rounded-full border-4 border-white shadow-lg flex-shrink-0">
                        </div>
                        <div class="w-full lg:w-1/2">
                            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-lg border border-gray-200">
                                <h3 class="text-lg sm:text-xl font-bold text-[#2D4F2B] mb-2">
                                    {{ __('about.history_2023_title') }}</h3>
                                <p class="text-gray-700 text-sm sm:text-base">{{ __('about.history_2023_desc') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline Item 5 -->
                    <div class="flex flex-col lg:flex-row items-center gap-6 sm:gap-8">
                        <div class="w-full lg:w-1/2 lg:text-right">
                            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-lg border border-gray-200">
                                <h3 class="text-lg sm:text-xl font-bold text-[#2D4F2B] mb-2">
                                    {{ __('about.history_2025_title') }}</h3>
                                <p class="text-gray-700 text-sm sm:text-base">{{ __('about.history_2025_desc') }}</p>
                            </div>
                        </div>
                        <div
                            class="hidden lg:block w-3 h-3 sm:w-4 sm:h-4 bg-green-600 rounded-full border-4 border-white shadow-lg flex-shrink-0">
                        </div>
                        <div class="w-full lg:w-1/2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Partnership -->
    <div class="min-h-screen flex items-center py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl w-full">
            <div class="text-center mb-8 sm:mb-10 md:mb-12">
                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-[#2D4F2B] mb-3 sm:mb-4">
                    {{ __('about.partnership_title_footer') }}
                </h2>
                <div class="w-16 sm:w-24 h-1 bg-[#2D4F2B] mx-auto mb-4 sm:mb-6"></div>
                <p class="text-[#2D4F2B] max-w-2xl mx-auto text-sm sm:text-base px-2 sm:px-0">
                    {{ __('about.partnership_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 items-center justify-center">
                <div
                    class="bg-white p-4 sm:p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 text-center">
                    <img src="{{ asset('images/collab/usk.png') }}" alt="USK"
                        class="h-12 sm:h-16 mx-auto mb-2 sm:mb-3 object-contain">
                    <h4 class="font-semibold text-gray-700 text-xs sm:text-sm md:text-base">Universitas Syiah Kuala</h4>
                </div>
                <div
                    class="bg-white p-4 sm:p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 text-center">
                    <img src="{{ asset('images/collab/arc.jpg') }}" alt="ARC"
                        class="h-12 sm:h-16 mx-auto mb-2 sm:mb-3 object-contain">
                    <h4 class="font-semibold text-gray-700 text-xs sm:text-sm md:text-base">Atsiri Research Center</h4>
                </div>
                <div
                    class="bg-white p-4 sm:p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 text-center">
                    <img src="{{ asset('images/collab/inovac.jpg') }}" alt="inovac"
                        class="h-24 sm:h-16 mx-auto mb-2 sm:mb-3 object-contain">
                    <h4 class="font-semibold text-gray-700 text-xs sm:text-sm md:text-base">Koperasi Inovac</h4>
                </div>
                <div
                    class="bg-white p-4 sm:p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 text-center">
                    <img src="{{ asset('images/collab/nat-green.png') }}" alt="Nat Green"
                        class="h-12 sm:h-16 mx-auto mb-2 sm:mb-3 object-contain">
                    <h4 class="font-semibold text-gray-700 text-xs sm:text-sm md:text-base">Nat'Green</h4>
                </div>
                 <div
                    class="bg-white p-4 sm:p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 text-center">
                    <img src="{{ asset('images/collab/ilo.png') }}" alt="ILO"
                        class="h-12 sm:h-16 mx-auto mb-2 sm:mb-3 object-contain">
                    <h4 class="font-semibold text-gray-700 text-xs sm:text-sm md:text-base">ILO</h4>
                </div>
                 <div
                    class="bg-white p-4 sm:p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 text-center">
                    <img src="{{ asset('images/collab/bsi_logo.png') }}" alt="BSI"
                        class="h-12 sm:h-16 mx-auto mb-2 sm:mb-3 object-contain">
                    <h4 class="font-semibold text-gray-700 text-xs sm:text-sm md:text-base">BSI</h4>
                </div>
                 <div
                    class="bg-white p-4 sm:p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 text-center">
                    <img src="{{ asset('images/collab/bank-indonesia-logo.png') }}" alt="BI"
                        class="h-12 sm:h-16 mx-auto mb-2 sm:mb-3 object-contain">
                    <h4 class="font-semibold text-gray-700 text-xs sm:text-sm md:text-base">Bank Indonesia</h4>
                </div>
                 <div
                    class="bg-white p-4 sm:p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 text-center">
                    <img src="{{ asset('images/collab/pemdaaceh_logo.png') }}" alt="PA"
                        class="h-12 sm:h-16 mx-auto mb-2 sm:mb-3 object-contain">
                    <h4 class="font-semibold text-gray-700 text-xs sm:text-sm md:text-base">Pemda Aceh</h4>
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
        h1,
        h2,
        h3,
        h4,
        p,
        li {
            word-wrap: break-word;
            hyphens: auto;
        }

        /* Timeline adjustments for mobile */
        .space-y-12>div {
            margin-bottom: 2rem !important;
        }

        /* YouTube iframe responsive adjustments */
        .pb-\[56\.25\%\] {
            padding-bottom: 56.25%;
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
        min-height: 100dvh;
        /* Dynamic viewport height for mobile */
    }

    /* Better spacing on very small screens */
    @media (max-width: 375px) {
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        /* Reduce font sizes further on very small screens */
        .text-2xl {
            font-size: 1.25rem;
        }

        .text-xl {
            font-size: 1.125rem;
        }

        /* Adjust grid gaps */
        .grid {
            gap: 0.75rem;
        }

        /* Reduce padding on cards */
        .p-6 {
            padding: 1rem;
        }

        .p-4 {
            padding: 0.75rem;
        }
    }

    /* Timeline mobile optimization */
    @media (max-width: 1023px) {
        .relative .absolute {
            display: none !important;
        }

        .lg\\:text-right {
            text-align: left !important;
        }
    }

    /* YouTube video responsive styling */
    iframe {
        border-radius: 0.75rem;
    }

    /* Button hover effects */
    .inline-flex:hover {
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }
</style>
