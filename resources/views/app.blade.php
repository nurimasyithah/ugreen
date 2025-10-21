<!DOCTYPE html>
<html lang="id">
<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Profil Nilam Aceh')</title>
  <meta name="description" content="Profil Nilam Aceh (Patchouli Oil) – informasi umum, karakteristik, keunggulan, dan sertifikasi Indikasi Geografis.">
  <link rel="icon" href="{{ asset('favicon.ico') }}">
  <!-- Tailwind via CDN (cukup untuk demo; produksi disarankan Vite build) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root { --ring: 0 0 #0000; }
    .container { max-width: 1100px; }

    /* Brand color */
    .brand-green { background-color: #118a3b; }
    .brand-green-hover:hover { background-color: #0e6f31; }
    .brand-text { color: #118a3b; }
    .brand-border { border-color: #118a3b; }
  </style>
  @stack('head')
</head>
<body class="text-slate-800 antialiased" style="background: linear-gradient(to bottom, #f5f9f4, #6A8353);">

  <!-- Header -->
  <header class="bg-white/80 backdrop-blur border-b border-slate-200 sticky top-0 z-30">
    <div class="container mx-auto px-4 py-4 flex items-center justify-between">
      <a href="{{ route('nilam.profile') }}" class="font-semibold text-lg brand-text">Nilam Aceh</a>
      <nav class="hidden sm:flex gap-6 text-sm">
        <a href="{{ route('nilam.profile') }}" class="hover:text-[#118a3b]">Profil</a>
        <a href="#keunggulan" class="hover:text-[#118a3b]">Keunggulan</a>
        <a href="#sertifikasi" class="hover:text-[#118a3b]">Sertifikasi IG</a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main class="container mx-auto px-4 py-10">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="border-t border-slate-200 py-8 text-sm">
    <div class="container mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p>© {{ date('Y') }} Nilam Aceh. All rights reserved.</p>
      <p class="text-slate-500">Dibangun dengan Laravel & Tailwind.</p>
    </div>
  </footer>

  @stack('scripts')
</body>
</html>
