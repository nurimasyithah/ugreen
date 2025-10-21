<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\layouts\app.blade.php -->
<!DOCTYPE html>
<html lang="id">

<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PT UGREEN')</title>

    {{-- Preload font untuk performa lebih baik --}}
    <link rel="preload" href="{{ asset('fonts/Poppins-Regular.ttf') }}" as="font" type="font/ttf" crossorigin>


    {{-- Custom CSS yang sudah ada (berisi font Poppins) --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="flex flex-col min-h-screen bg-gray-50">

    {{-- Header --}}
    @include('partials.navbar')

    {{-- Konten utama dengan padding top untuk fixed navbar --}}
    <main class="flex-1 w-full bg-gradient-to-b from-[#F1F1F1] to-[#6A8352]">
        {{-- Konten halaman akan dimuat di sini --}}
        @yield('content')
        {{-- Footer --}}
        @include('partials.footer')
    </main>


    {{-- Laravel Mix JS --}}
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="sweetalert2.all.min.js"></script>

</body>

</html>
