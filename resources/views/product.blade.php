<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\product.blade.php -->
@extends('layouts.app')

@section('title', 'Produk - PT UGREEN')

@section('content')
    <!-- Hero Section -->
    <div class="rounded-b-[60px] h-screen flex items-center bg-gradient-to-r from-gray-800 via-gray-900 to-black text-white text-center"
        style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('/images/nilam-field.png'); background-size: cover; background-position: center;">
        <div class="container mx-auto px-4 flex justify-center items-center">
            <div class="px-2 h-40 w-40">
                <img src="{{ asset('images/logo.png') }}" height="20" alt="PT UGREEN Logo">
            </div>
            <h1 class="text-3xl md:text-4xl lg:text-5xl xl:text-[80px] font-[700] mb-6 drop-shadow-lg leading-tight">
                {{ __('product.hero_title') }}
            </h1>
        </div>
    </div>

    <!-- Product Page Content -->
    <div class="py-12 md:py-16 lg:py-20">
        <div class="container mx-auto px-4 max-w-7xl">

            <!-- Header Section -->
            <div class="text-center mb-12">
                <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-[#2D4F2B] mb-4">
                    {{ __('product.catalog_title') }}
                </h2>
                <div class="w-24 h-1 bg-[#2D4F2B] mx-auto mb-6"></div>
                <p class="text-base md:text-lg text-[#2D4F2B] max-w-3xl mx-auto leading-relaxed">
                    {{ __('product.catalog_subtitle') }}
                </p>
            </div>

            <!-- Product Categories -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-800 text-center mb-6">
                    {{ __('product.filter_title') }}
                </h3>
                <div class="flex flex-wrap justify-center gap-3">
                    <button
                        class="category-btn px-6 py-3 bg-[#2D4F2B] text-white border-2 border-[#2D4F2B] rounded-full font-medium hover:bg-green-800 hover:border-green-800 transition-all duration-300 active text-sm md:text-base shadow-md"
                        data-category="all">
                        {{ __('product.all_products') }}
                    </button>

                    @foreach ($kategori as $kat)
                        <button
                            class="category-btn px-6 py-3 bg-white text-gray-700 border-2 border-gray-300 rounded-full font-medium hover:bg-[#2D4F2B] hover:text-white hover:border-[#2D4F2B] transition-all duration-300 text-sm md:text-base shadow-md"
                            data-category="{{ $kat->translations[0]->nama }}">
                            {{ $kat->translations[0]->nama }}
                        </button>
                    @endforeach
                </div>
            </div>


            <!-- Product Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 mb-12">
                @include('components.cardProduct')
            </div>


        </div>
    </div>
    <!-- Ganti bagian JavaScript dengan ini: -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categoryButtons = document.querySelectorAll('.category-btn');
            const productCards = document.querySelectorAll('.product-card');

            // Set initial state - tombol "All" aktif
            const allButton = document.querySelector('[data-category="all"]');
            if (allButton) {
                allButton.classList.add('bg-[#2D4F2B]', 'text-white', 'border-[#2D4F2B]');
                allButton.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
            }

            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    console.log('Selected category:', category); // Debug log

                    // Update active button state
                    categoryButtons.forEach(btn => {
                        btn.classList.remove('bg-[#2D4F2B]', 'text-white',
                            'border-[#2D4F2B]');
                        btn.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
                    });

                    // Set active button
                    this.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
                    this.classList.add('bg-[#2D4F2B]', 'text-white', 'border-[#2D4F2B]');

                    // Filter products
                    productCards.forEach((card, index) => {
                        const cardCategory = card.getAttribute('data-category');
                        console.log('Card category:', cardCategory); // Debug log

                        // Reset any inline styles and animations
                        card.style.animation = '';
                        card.style.display = '';
                        card.style.opacity = '';
                        card.style.transform = '';

                        setTimeout(() => {
                            if (category === 'all' || cardCategory === category) {
                                // Show card
                                card.style.display = 'block';
                                card.style.opacity = '0';
                                card.style.transform = 'translateY(20px)';

                                // Animate in
                                setTimeout(() => {
                                    card.style.transition = 'all 0.5s ease';
                                    card.style.opacity = '1';
                                    card.style.transform = 'translateY(0)';
                                }, 50);
                            } else {
                                // Hide card
                                card.style.transition = 'all 0.3s ease';
                                card.style.opacity = '0';
                                card.style.transform = 'translateY(-10px)';

                                setTimeout(() => {
                                    card.style.display = 'none';
                                }, 300);
                            }
                        }, index * 50);
                    });
                });
            });

            // Debug: Log all product categories
            console.log('Available products:');
            productCards.forEach(card => {
                console.log('- Category:', card.getAttribute('data-category'));
            });

            console.log('Available category buttons:');
            categoryButtons.forEach(btn => {
                console.log('- Button category:', btn.getAttribute('data-category'));
            });
        });
    </script>
    <style>
        .product-card {
            transition: all 0.3s ease !important;
        }

        .product-card.fade-out {
            opacity: 0;
            transform: translateY(-10px);
        }

        .product-card.fade-in {
            opacity: 1;
            transform: translateY(0);
        }

        /* Hover effects */
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        /* Category button transitions */
        .category-btn {
            transition: all 0.3s ease;
        }

        .category-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(45, 79, 43, 0.3);
        }
    </style>
@endsection
