<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\partials\navbar.blade.php -->
@php
    // Helper function untuk pattern matching - sama seperti di sidebar
    function isNavMenuActive($patterns, $currentPath) {
        foreach ($patterns as $pattern) {
            // Handle wildcard patterns
            if (str_ends_with($pattern, '*')) {
                $basePattern = rtrim($pattern, '*');
                if (str_starts_with($currentPath, $basePattern)) {
                    return true;
                }
            }
            // Handle exact match
            elseif ($currentPath === $pattern) {
                return true;
            }
            // Handle dynamic routes with parameters
            elseif (str_contains($pattern, '*')) {
                $regex = str_replace('*', '[^/]+', $pattern);
                if (preg_match('#^' . $regex . '$#', $currentPath)) {
                    return true;
                }
            }
        }
        return false;
    }

    // Get current path
    $currentPath = '/' . ltrim(request()->path(), '/');
    if ($currentPath === '/') {
        $currentPath = '/';
    }

    // Navigation menu configuration
    $navMenuItems = [
        'home' => [
            'label' => __('navbar.home'),
            'url' => url('/'),
            'patterns' => ['/']
        ],
        'about' => [
            'label' => __('navbar.about'),
            'url' => url('/tentang-kami'),
            'patterns' => ['/tentang-kami*'] // Akan match /tentang-kami, /tentang-kami/detail, dll
        ],
        'products' => [
            'label' => __('navbar.products'),
            'url' => url('/produk'),
            'patterns' => ['/produk*'] // Akan match /produk, /produk/detail/*, dll
        ],
        'news' => [
            'label' => __('navbar.news'),
            'url' => url('/berita'),
            'patterns' => ['/berita*'] // Akan match /berita, /berita/detail/*, dll
        ],
        'contact' => [
            'label' => __('navbar.contact'),
            'url' => url('/kontak'),
            'patterns' => ['/kontak*']
        ]
    ];
@endphp

<nav class="bg-white shadow-sm border-b fixed top-0 left-0 right-0 z-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 sm:h-20">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/logo.png') }}" class="w-10 sm:w-12 md:w-14" alt="PT UGREEN Logo">
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex md:items-center md:space-x-6 lg:space-x-8">
                <ul class="flex items-center space-x-6 lg:space-x-8">
                    @foreach($navMenuItems as $menuKey => $menu)
                        @php
                            $isActive = isNavMenuActive($menu['patterns'], $currentPath);
                        @endphp
                        <li>
                            <a href="{{ $menu['url'] }}"
                               class="relative text-gray-600 hover:text-gray-900 px-2 lg:px-3 py-2 text-sm font-medium transition duration-300
                                      {{ $isActive ? 'text-gray-900' : '' }}
                                      group">
                                {{ $menu['label'] }}
                                <span class="absolute bottom-0 left-0 w-full h-0.5 transition-all duration-300
                                             {{ $isActive ? 'bg-[#2D4F2B] scale-x-100' : 'bg-[#2D4F2B] scale-x-0 group-hover:scale-x-50' }}
                                             origin-left"></span>
                            </a>
                        </li>
                    @endforeach

                    <!-- Language Selector -->
                    <li class="relative flex items-center border-l border-gray-300 pl-4 lg:pl-6">
                        <x-language-selector type="desktop" />
                    </li>
                </ul>

                <!-- ✅ Auth Section - Desktop (unchanged) -->
                @auth
                    <div class="flex items-center space-x-3 lg:space-x-4 ml-4 lg:ml-6">
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                               class="text-gray-600 hover:text-gray-900 px-2 lg:px-3 py-2 text-sm font-medium transition duration-300 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                <span class="hidden lg:inline">Dashboard</span>
                            </a>
                        @endif

                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false"
                                    class="flex items-center space-x-2 text-gray-600 hover:text-gray-900 px-2 lg:px-3 py-2 text-sm font-medium transition duration-300">
                                <div class="w-7 h-7 lg:w-8 lg:h-8 bg-[#2D4F2B] rounded-full flex items-center justify-center text-white text-xs lg:text-sm font-semibold">
                                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                                </div>
                                <span class="hidden lg:inline max-w-24 xl:max-w-none truncate">{{ auth()->user()->nama }}</span>
                                <svg class="w-4 h-4 flex-shrink-0" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" x-transition
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm text-gray-500">Signed in as</p>
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->email }}</p>
                                </div>

                                <a href="{{ route('profile') }}"
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Profile
                                </a>

                                <div class="border-t border-gray-100"></div>

                                <form action="{{ route('logout') }}" method="POST" class="block">
                                    @csrf
                                    <button type="submit"
                                            class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 text-left">
                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex items-center ml-4 lg:ml-6">
                        <a href="{{ route('login') }}"
                           class="bg-[#2D4F2B] hover:bg-green-800 text-white px-3 lg:px-4 py-2 rounded-lg text-sm font-medium transition duration-300 flex items-center">
                            <svg class="w-4 h-4 mr-1 lg:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            <span class="hidden sm:inline">{{ __('navbar.login') }}</span>
                            <span class="sm:hidden">Login</span>
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-600 hover:text-gray-900 focus:outline-none focus:text-gray-900 p-2">
                    <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- ✅ Mobile Menu - Better Responsive Layout -->
        <div id="mobile-menu" class="md:hidden hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 bg-white border-t shadow-lg">
                <!-- Navigation Links -->
                @foreach($navMenuItems as $menuKey => $menu)
                    @php
                        $isActive = isNavMenuActive($menu['patterns'], $currentPath);
                    @endphp
                    <a href="{{ $menu['url'] }}"
                       class="relative block px-3 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md transition duration-300
                              {{ $isActive ? 'text-gray-900 bg-gray-50' : '' }}">
                        {{ $menu['label'] }}
                        @if($isActive)
                            <span class="absolute left-0 top-0 bottom-0 w-1 bg-[#2D4F2B] rounded-r"></span>
                        @endif
                    </a>
                @endforeach

                <!-- ✅ Language Selector - Properly Aligned -->
                <x-language-selector type="mobile" />

                <!-- ✅ Mobile Auth Section -->
                @auth
                    <div class="border-t border-gray-200 pt-3 mt-3">
                        <div class="flex items-center px-3 py-2">
                            <div class="w-10 h-10 bg-[#2D4F2B] rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                            </div>
                            <div class="ml-3 min-w-0 flex-1">
                                <p class="text-base font-medium text-gray-900 truncate">{{ auth()->user()->nama }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                        </div>

                        <div class="space-y-1 mt-2">
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                   class="relative flex items-center px-3 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md transition duration-300">
                                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    <span class="flex-1">Admin Dashboard</span>
                                </a>
                            @endif

                            <a href="{{ route('profile') }}"
                               class="relative flex items-center px-3 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md transition duration-300">
                                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span class="flex-1">Profile</span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="block">
                                @csrf
                                <button type="submit"
                                        class="relative flex items-center w-full px-3 py-2 text-base font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md transition duration-300 text-left">
                                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                    </svg>
                                    <span class="flex-1">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="border-t border-gray-200 pt-3 mt-3">
                        <a href="{{ route('login') }}"
                           class="block mx-3 my-2 px-4 py-2 bg-[#2D4F2B] text-white text-center rounded-lg text-base font-medium hover:bg-green-800 transition duration-300">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013 3v1"/>
                            </svg>
                            {{ __('navbar.login') }}
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileMenuButton.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!mobileMenuButton.contains(e.target) && !mobileMenu.contains(e.target)) {
            mobileMenu.classList.add('hidden');
        }
    });

    // Close mobile menu when window is resized to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) { // md breakpoint
            mobileMenu.classList.add('hidden');
        }
    });
});
</script>

<!-- ✅ Additional Mobile-specific CSS -->
<style>
    /* Ensure proper mobile navbar handling */
    @media (max-width: 767px) {
        /* Prevent horizontal overflow */
        body {
            overflow-x: hidden;
        }
        
        /* Better touch targets on mobile */
        button, a {
            min-height: 44px;
        }
        
        /* Ensure text doesn't break awkwardly */
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    }
    
    /* Tablet adjustments */
    @media (min-width: 768px) and (max-width: 1023px) {
        /* Adjust spacing for tablet */
        .space-x-6 > * + * {
            margin-left: 1rem;
        }
    }
    
    /* Very small mobile optimization */
    @media (max-width: 375px) {
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        /* Reduce logo size on very small screens */
        .w-10 {
            width: 2rem;
        }
    }
</style>