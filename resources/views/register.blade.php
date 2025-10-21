<!-- filepath: /home/fajry/Projects/project-ugreen/resources/views/register.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PT UGREEN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'ugreen': {
                            '50': '#f0f9f0',
                            '100': '#dcf2dc',
                            '200': '#bce5bc',
                            '300': '#8dd18d',
                            '400': '#5ab85a',
                            '500': '#2D4F2B',
                            '600': '#1E3A1C',
                            '700': '#172d15',
                            '800': '#132413',
                            '900': '#0f1e0f'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="h-screen bg-gray-50">
    <div class="flex h-screen">
        <!-- Left Side - Form -->
        <div class="flex-1 flex items-center justify-center px-8 py-12">
            <div class="w-full max-w-md">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="mx-auto w-16 h-16 bg-ugreen-500 rounded-xl flex items-center justify-center mb-4 shadow-lg">
                        <span class="text-white text-2xl font-bold">🌿</span>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-900">Daftar Akun</h1>
                    <p class="text-gray-600 mt-2">Bergabung dengan PT UGREEN Essential Oil</p>
                </div>

                <!-- ✅ Error/Success Messages -->
                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-red-600 text-sm">{{ session('error') }}</p>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-green-600 text-sm">{{ session('success') }}</p>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap"
                            value="{{ old('name') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ugreen-500 focus:border-ugreen-500 transition-all outline-none @error('nama') border-red-500 @enderror"
                            required>
                        @error('nama')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" id="email" name="email" placeholder="nama@example.com"
                            value="{{ old('email') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ugreen-500 focus:border-ugreen-500 transition-all outline-none @error('email') border-red-500 @enderror"
                            required>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                        <input type="text" id="phone" name="no_hp" placeholder="08123456789"
                            value="{{ old('no_hp') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ugreen-500 focus:border-ugreen-500 transition-all outline-none @error('no_hp') border-red-500 @enderror"
                            required>
                        @error('no_hp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ugreen-500 focus:border-ugreen-500 transition-all outline-none @error('password') border-red-500 @enderror"
                            required>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ugreen-500 focus:border-ugreen-500 transition-all outline-none"
                            required>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full bg-ugreen-500 text-white py-3 px-4 rounded-lg font-semibold hover:bg-ugreen-600 focus:ring-4 focus:ring-ugreen-200 transition-all duration-200 mt-6">
                        Daftar Sekarang
                    </button>
                </form>

                <!-- Footer -->
                <div class="text-center mt-6">
                    <p class="text-gray-600">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-ugreen-500 font-semibold hover:text-ugreen-600 transition-colors">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Side - Image -->
        <div class="flex-1 relative hidden lg:block">
            <div class="absolute inset-0 bg-gradient-to-br from-ugreen-500/20 to-ugreen-700/40"></div>
            <img src="/images/nilam.jpg" alt="Essential Oil" class="w-full h-full object-cover">

            <!-- Overlay Content -->
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center text-white px-8">
                    <h2 class="text-4xl font-bold mb-4">PT UGREEN</h2>
                    <p class="text-xl mb-2">Essential Oil Premium</p>
                    <p class="text-lg opacity-90">Kualitas terbaik dari alam Indonesia</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
