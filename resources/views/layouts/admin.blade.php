<!DOCTYPE html>
<html lang="id">

<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - PT UGREEN Admin</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Custom SweetAlert Toast Configuration --}}
    <script>
        // Configure SweetAlert Toast for all admin pages
        const Toast = Swal.mixin({
            toast: true,
            position: 'bottom-end',
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Global toast functions
        window.showToast = {
            success: (message) => Toast.fire({ icon: 'success', title: message }),
            error: (message) => Toast.fire({ icon: 'error', title: message }),
            warning: (message) => Toast.fire({ icon: 'warning', title: message }),
            info: (message) => Toast.fire({ icon: 'info', title: message })
        };
    </script>
</head>

<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        @include('partials.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-3 sm:px-4 md:px-6 py-3 sm:py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-4 min-w-0 flex-1">
                        <button class="lg:hidden text-gray-600 hover:text-gray-900 p-1" onclick="toggleMobileSidebar()">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <!-- Welcome Section -->
                        <div class="min-w-0 flex-1">
                            <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 mb-1 sm:mb-2 truncate">
                                Selamat Datang, Admin! 👋
                            </h2>
                            <p class="text-xs sm:text-sm md:text-base text-gray-600 hidden sm:block">
                                Berikut ringkasan aktivitas bisnis PT UGREEN hari ini.
                            </p>
                            <p class="text-xs text-gray-600 sm:hidden truncate">
                                Ringkasan aktivitas hari ini
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-4 flex-shrink-0">
                        <!-- User Menu Dropdown -->
                        <div class="relative" id="user-menu">
                            <button
                                class="flex items-center gap-2 sm:gap-3 px-2 sm:px-3 md:px-4 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all duration-200"
                                onclick="toggleUserMenu()">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-white font-semibold text-xs sm:text-sm">AD</span>
                                </div>
                                <div class="hidden md:block min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 truncate">Admin User</p>
                                    <p class="text-xs text-gray-600 truncate">Super Admin</p>
                                </div>
                                <!-- Dropdown Arrow -->
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 text-gray-500 transform transition-transform duration-200 flex-shrink-0"
                                    id="user-menu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="user-dropdown"
                                class="hidden absolute right-0 mt-2 w-56 sm:w-64 bg-white rounded-xl shadow-lg border border-gray-200 py-2 z-50">
                                <!-- User Info Header -->
                                <div class="px-3 sm:px-4 py-3 border-b border-gray-200">
                                    <div class="flex items-center gap-2 sm:gap-3">
                                        <div
                                            class="w-8 h-8 sm:w-10 sm:h-10 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="text-white font-semibold text-sm">AD</span>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-semibold text-gray-900 truncate">Admin User</p>
                                            <p class="text-xs text-gray-600 truncate">admin@ugreen.com</p>
                                            <span
                                                class="inline-block bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium mt-1">
                                                Super Admin
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Menu Items -->
                                <div class="py-2">
                                    <!-- Profile/Settings -->
                                    <a href="/admin/profile"
                                        class="flex items-center gap-2 sm:gap-3 px-3 sm:px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-green-600 transition-all duration-200">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span class="font-medium text-sm">Profil Saya</span>
                                    </a>

                                    <!-- View Website -->
                                    <a href="/" target="_blank"
                                        class="flex items-center gap-2 sm:gap-3 px-3 sm:px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-all duration-200">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                        <span class="font-medium text-sm flex-1 min-w-0 truncate">Lihat Website</span>
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>

                                    <!-- Divider -->
                                    <div class="border-t border-gray-200 my-2"></div>

                                    <!-- Logout -->
                                    <button type="button" onclick="handleLogout()"
                                        class="flex items-center gap-2 sm:gap-3 px-3 sm:px-4 py-2 text-red-600 hover:bg-red-50 hover:text-red-700 transition-all duration-200 w-full text-left">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        <span class="font-medium text-sm">Logout</span>
                                    </button>
                                    <!-- Hidden Logout Form -->
                                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-auto p-3 sm:p-4 md:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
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

        // User menu dropdown toggle
        function toggleUserMenu() {
            const dropdown = document.getElementById('user-dropdown');
            const arrow = document.getElementById('user-menu-arrow');

            if (dropdown.classList.contains('hidden')) {
                dropdown.classList.remove('hidden');
                arrow.style.transform = 'rotate(180deg)';
            } else {
                dropdown.classList.add('hidden');
                arrow.style.transform = 'rotate(0deg)';
            }
        }

        function handleLogout() {
            // Close dropdown menu first
            const dropdown = document.getElementById('user-dropdown');
            const arrow = document.getElementById('user-menu-arrow');
            dropdown.classList.add('hidden');
            arrow.style.transform = 'rotate(0deg)';

            // Show confirmation alert
            window.confirmAlert.show({
                type: 'logout',
                title: 'Konfirmasi Logout',
                message: 'Apakah Anda yakin ingin keluar dari sistem admin PT UGREEN?',
                confirmText: 'Ya, Logout',
                cancelText: 'Batal',
                onConfirm: function () {
                    // Submit the hidden logout form
                    document.getElementById('logout-form').submit();
                },
                onCancel: function () {
                    // Optional: Add any cancel logic here
                    console.log('Logout cancelled');
                }
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function (event) {
            const userMenu = document.getElementById('user-menu');
            const dropdown = document.getElementById('user-dropdown');
            const arrow = document.getElementById('user-menu-arrow');

            if (!userMenu.contains(event.target)) {
                dropdown.classList.add('hidden');
                arrow.style.transform = 'rotate(0deg)';
            }
        });

        // Close dropdown on escape key
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                const dropdown = document.getElementById('user-dropdown');
                const arrow = document.getElementById('user-menu-arrow');
                dropdown.classList.add('hidden');
                arrow.style.transform = 'rotate(0deg)';
            }
        });
    </script>

    {{-- Show toast notifications based on session --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                showToast.success('{{ session('success') }}');
            @endif

            @if(session('error'))
                showToast.error('{{ session('error') }}');
            @endif

            @if(session('warning'))
                showToast.warning('{{ session('warning') }}');
            @endif

            @if(session('info'))
                showToast.info('{{ session('info') }}');
            @endif

            @if($errors->any())
                showToast.error('{{ $errors->first() }}');
            @endif
        });
    </script>

    @stack('scripts')
    <x-confirm-alert />

    <!-- ✅ Additional Mobile-specific CSS -->
    <style>
        /* Ensure proper mobile admin layout */
        @media (max-width: 1023px) {
            /* Prevent horizontal overflow */
            body {
                overflow-x: hidden;
            }

            /* Better sidebar positioning on mobile */
            #admin-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                z-index: 40;
            }

            /* Ensure main content doesn't get under sidebar on mobile */
            .flex-1 {
                width: 100%;
                min-width: 0;
            }
        }

        /* Very small mobile optimization */
        @media (max-width: 375px) {
            /* Reduce padding on very small screens */
            .px-3 {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }

            /* Smaller font sizes for very small screens */
            .text-lg {
                font-size: 1rem;
            }

            /* Adjust dropdown width for small screens */
            #user-dropdown {
                width: calc(100vw - 2rem);
                max-width: 14rem;
            }
        }

        /* Tablet adjustments */
        @media (min-width: 768px) and (max-width: 1023px) {
            /* Better spacing for tablet */
            .gap-2 {
                gap: 0.75rem;
            }

            .gap-4 {
                gap: 1rem;
            }
        }

        /* Ensure text doesn't break awkwardly */
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Better touch targets for mobile */
        @media (max-width: 1023px) {
            button, a {
                min-height: 40px;
            }
        }

        /* Prevent content shift when sidebar opens */
        .flex.min-h-screen {
            position: relative;
        }

        /* Smooth transitions for responsive elements */
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }
    </style>
</body>

</html>
