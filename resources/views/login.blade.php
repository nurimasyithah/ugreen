<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\login.blade.php -->
<!DOCTYPE html>
<html lang="id">

<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PT UGREEN</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body class="bg-gray-50 h-screen overflow-hidden">
    <div class="flex h-screen">
        <!-- Left Side - Image -->
        <div class="hidden lg:flex lg:w-1/2 relative">
            <div class="absolute inset-0 bg-gradient-to-br from-green-600/20 to-green-900/40"></div>
            <img src="{{ asset('images/nilam.jpg') }}" alt="PT UGREEN Essential Oil" class="w-full h-full object-cover">

            <!-- Logo dan Info di atas gambar -->
            <div class="absolute inset-0 flex flex-col justify-center items-center p-8 text-white text-center">
                <!-- Logo/Brand -->
                <div class="mb-8">
                    <div class="w-24 h-24 bg-white rounded-2xl flex items-center justify-center p-3 mx-auto mb-2">
                        <img src="{{ asset('images/logo.png') }}" height="40" alt="PT UGREEN Logo">
                    </div>
                    <h1 class="text-3xl font-bold mb-2">PT UGREEN</h1>
                    <p class="text-green-100">Essential Oil Premium</p>
                </div>

                <!-- Welcome Message -->
                <div class="max-w-sm">
                    <h2 class="text-2xl font-bold mb-4">Selamat Datang!</h2>
                    <p class="text-green-100 mb-8">
                        Masuk ke dalam sistem untuk mengelola bisnis essential oil terbaik Anda.
                    </p>
                </div>

                <!-- Key Features (Simplified) -->
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span>Dashboard Analytics Lengkap</span>
                    </div>
                    <div class="flex items-center justify-center gap-2">
                        <div class="w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span>Manajemen Inventory</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 flex flex-col">
            <!-- Mobile Header (Compact) -->
            <div class="lg:hidden bg-white border-b border-gray-200 p-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <span class="text-green-600 font-bold">🌿</span>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">PT UGREEN</h1>
                        <p class="text-gray-600 text-xs">Essential Oil Premium</p>
                    </div>
                </div>
            </div>

            <!-- Login Form (Centered and Compact) -->
            <div class="flex-1 flex items-center justify-center p-6">
                <div class="w-full max-w-sm">
                    <!-- Header -->
                    <div class="text-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-1">Masuk ke Akun</h2>
                        <p class="text-gray-600 text-sm">Silakan masukkan detail Anda</p>
                    </div>

                    <!-- Login Form -->
                    <form action="{{ route('login') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                Email
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                    </svg>
                                </div>
                                <input type="email" name="email" id="email" placeholder="admin@ugreen.com" required
                                    class="w-full pl-9 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all bg-gray-50 focus:bg-white text-sm"
                                    value="{{ old('email') }}">
                            </div>
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                Password
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input type="password" name="password" id="password" placeholder="••••••••" required
                                    class="w-full pl-9 pr-10 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all bg-gray-50 focus:bg-white text-sm">
                                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center"
                                    onclick="togglePassword()">
                                    <svg id="eye-icon" class="h-4 w-4 text-gray-400 hover:text-gray-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input type="checkbox" name="remember" id="remember"
                                    class="h-3 w-3 text-green-600 border-gray-300 rounded focus:ring-green-500">
                                <label for="remember" class="ml-2 text-xs text-gray-700">
                                    Ingat saya
                                </label>
                            </div>
                            <a href="/forgot-password" class="text-xs font-medium text-green-600 hover:text-green-700">
                                Lupa password?
                            </a>
                        </div>

                        <!-- Login Button -->
                        <button type="submit"
                            class="w-full bg-[#2D4F2B] text-white py-2.5 px-4 rounded-lg font-medium hover:from-green-700 hover:to-green-800 focus:ring-2 focus:ring-green-300 transition-all duration-200 shadow-lg text-sm">
                            Masuk ke Dashboard
                        </button>


                        <!-- Error Messages (Compact) -->
                        @if(session('error'))
                            <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                <div class="flex items-center">
                                    <svg class="h-4 w-4 text-red-400 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="text-xs text-red-700">
                                        {{ session('error') }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                <div class="flex items-center">
                                    <svg class="h-4 w-4 text-red-400 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="text-xs text-red-700">
                                        @foreach($errors->all() as $error)
                                            {{ $error }}@if(!$loop->last)<br>@endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Success Messages -->
                        @if(session('success'))
                            <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                <div class="flex items-center">
                                    <svg class="h-4 w-4 text-green-400 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="text-xs text-green-700">
                                        {{ session('success') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </form>

                    <!-- Register Link -->
                    <div class="mt-4 text-center">
                        <p class="text-xs text-gray-600">
                            Belum punya akun?
                            <a href="/register" class="font-medium text-green-600 hover:text-green-700 ml-1">
                                Daftar →
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer (Minimal) -->
            <div class="p-3 bg-white border-t border-gray-200">
                <div class="text-center">
                    <p class="text-xs text-gray-500">&copy; 2024 PT UGREEN. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"/>
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                `;
            }
        }
    </script>
</body>

</html>
