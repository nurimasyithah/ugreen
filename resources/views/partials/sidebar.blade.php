<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\partials\sidebar.blade.php -->
@php
    // Helper function - bisa di Service Provider atau Helper class
    function isMenuActive($patterns, $currentPath)
    {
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

    $currentPath = request()->path();
    // ✅ FIX: Normalize path - jangan tambah / di depan jika sudah ada
    if (!str_starts_with($currentPath, '/')) {
        $currentPath = '/' . $currentPath;
    }

    // Menu configuration - hanya 5 menu utama
    $menuItems = [
        'dashboard' => [
            'name' => 'Dashboard',
            'href' => '/admin/dashboard',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/></svg>',
            // ✅ FIX: Perbaiki pattern untuk dashboard
            'patterns' => ['/admin/dashboard', '/admin/dashboard*', 'admin/dashboard', 'admin/dashboard*']
        ],
        'produk' => [
            'name' => 'Produk',
            'href' => '/admin/produk',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>',
            'patterns' => ['/admin/produk', '/admin/produk*', 'admin/produk', 'admin/produk*']
        ],
        'pesanan' => [
            'name' => 'Transaksi',
            'href' => '/admin/transaksi',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>',
            'patterns' => ['/admin/transaksi', '/admin/transaksi*', 'admin/transaksi', 'admin/transaksi*'],
        ],
        'berita' => [
            'name' => 'Berita',
            'href' => '/admin/berita',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>',
            'patterns' => ['/admin/berita', '/admin/berita*', 'admin/berita', 'admin/berita*']
        ],
        'pengguna' => [
            'name' => 'Pengguna',
            'href' => '/admin/user',
            'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>',
            'patterns' => ['/admin/user', '/admin/user*', 'admin/user', 'admin/user*']
        ]
    ];
@endphp

<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden hidden"
    onclick="toggleMobileSidebar()"></div>

<!-- Sidebar -->
<div id="admin-sidebar"
    class="bg-[#2D4F2B] text-white w-64 min-h-screen flex flex-col shadow-xl fixed lg:relative top-0 left-0 z-30 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">

    <!-- Header -->
    <div class="p-6 bg-[#1E3A1C]">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-14 h-14 px-2 bg-white rounded-lg flex items-center justify-center">
                    <img src="{{ asset('images/logo.png') }}" height="60" alt="PT UGREEN Logo">
                </div>
                <div>
                    <h1 class="text-xl font-bold">PT UGREEN</h1>
                    <p class="text-green-200 text-sm">Admin Panel</p>
                </div>
            </div>
            <button class="lg:hidden text-green-200 hover:text-white transition-colors duration-200"
                onclick="toggleMobileSidebar()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 py-4 overflow-y-auto">
        <div class="space-y-2 px-4">
            @foreach($menuItems as $menuKey => $menu)
                @php
                    $isMenuActive = isMenuActive($menu['patterns'], $currentPath);
                @endphp

                <!-- Single Menu Item (No Dropdown) -->
                <a href="{{ $menu['href'] }}"
                    class="relative flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 group
                               {{ $isMenuActive ? 'bg-white/10 text-white border-l-4 border-green-400 shadow-lg' : 'text-green-100 hover:bg-white/5 hover:text-white hover:border-l-4 hover:border-green-300' }}"
                    onclick="closeMobileSidebar()">

                    <!-- Active indicator background glow -->
                    @if($isMenuActive)
                        <div class="absolute inset-0 bg-gradient-to-r from-green-400/20 to-transparent rounded-lg"></div>
                    @endif

                    <div class="relative z-10 {{ $isMenuActive ? 'text-green-400' : '' }}">
                        {!! $menu['icon'] !!}
                    </div>

                    <span class="font-medium relative z-10">{{ $menu['name'] }}</span>

                    <!-- ✅ Badge untuk notification -->
                    @if(isset($menu['badge']) && $menu['badge'] > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 min-w-[20px] text-center">
                            {{ $menu['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </nav>
</div>

<script>
    // Mobile sidebar functionality
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        if (sidebar.classList.contains('-translate-x-full')) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        } else {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }

    function closeMobileSidebar() {
        if (window.innerWidth < 1024) {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }

    // Handle window resize
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024) {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.remove('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    });

    // ✅ Add visual feedback for active menu
    document.addEventListener('DOMContentLoaded', function() {
        const currentPath = window.location.pathname;
        const menuLinks = document.querySelectorAll('nav a[href]');

        menuLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (currentPath === href || currentPath.startsWith(href + '/')) {
                console.log('Active menu found:', href); // Debug log
            }
        });
    });
</script>
