<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\dashboard.blade.php -->
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <!-- ✅ Statistics Cards with Real Data -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Total Orders -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl shadow-lg flex items-center justify-center p-6 text-white">
            <div class="flex items-center justify-between w-full">
                <div>
                    <p class="text-green-100 text-sm font-medium">Total Pesanan</p>
                    <p class="text-3xl font-bold">{{ $total_transaksi ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-green-400 bg-opacity-30 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Products -->
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white flex items-center justify-center">
            <div class="flex items-center justify-between w-full">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Total Produk</p>
                    <p class="text-3xl font-bold">{{ $total_produk ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-400 bg-opacity-30 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total News -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl shadow-lg p-6 text-white flex items-center justify-center">
            <div class="flex items-center justify-between w-full">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Total Berita</p>
                    <p class="text-3xl font-bold">{{ $total_berita ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-400 bg-opacity-30 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <!-- Quick Actions dengan Real Links -->
    <div class="bg-white rounded-2xl shadow-lg my-4 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Aksi Cepat</h3>
        <div class="grid grid-cols-1  lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.produk.create') }}"
                class="flex items-center gap-3 p-4 rounded-xl border border-gray-200 hover:border-green-300 hover:bg-green-50 transition-all duration-300 group">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 group-hover:text-green-700">Tambah Produk</p>
                    <p class="text-sm text-gray-600">Produk essential oil baru</p>
                </div>
            </a>
              <a href="{{ route('admin.berita.create') }}"
                class="flex items-center gap-3 p-4 rounded-xl border border-gray-200 hover:border-orange-300 hover:bg-orange-50 transition-all duration-300 group">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center group-hover:bg-orange-200">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 group-hover:text-orange-700">Tulis Berita</p>
                    <p class="text-sm text-gray-600">{{ $berita_draft ?? 0 }} draft perlu diselesaikan</p>
                </div>
            </a>

            <a href="{{ route('admin.transaksi.index') }}"
                class="flex items-center gap-3 p-4 rounded-xl border border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-all duration-300 group">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 group-hover:text-blue-700">Kelola Pesanan</p>
                    <p class="text-sm text-gray-600">{{ $transaksi_pending ?? 0 }} pesanan perlu diproses</p>
                </div>
            </a>

            <a href="{{ route('admin.produk.index') }}"
                class="flex items-center gap-3 p-4 rounded-xl border border-gray-200 hover:border-purple-300 hover:bg-purple-50 transition-all duration-300 group">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 group-hover:text-purple-700">Kelola User</p>
                    <p class="text-sm text-gray-600">Periksa pengguna terdaftar</p>
                </div>
            </a>
        </div>
    </div>

    <!-- ✅ Recent Activity with Real Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <!-- Recent Transactions - Enhanced Version -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Transaksi Terbaru</h3>
                    <p class="text-sm text-gray-600">5 Pesanan Terbaru</p>
                </div>
                <a href="{{ route('admin.transaksi.index') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-500 flex items-center">
                    Lihat Semua
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            @if(!empty($recent_transaksi))
                <div class="space-y-3">
                    @foreach($recent_transaksi as $transaksi)
                        <div
                            class="group relative bg-gray-50 hover:bg-blue-50 rounded-xl p-4 transition-all duration-300 cursor-pointer border border-transparent hover:border-blue-200">
                            <div class="flex items-start gap-4">
                                <!-- Customer Avatar -->
                                <div class="flex-shrink-0 w-12 h-12">
                                    <div
                                        class="w-12 h-12 bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow duration-300">
                                        <span class="text-sm font-bold text-blue-700">
                                            {{ strtoupper(substr($transaksi->user->nama, 0, 2)) }}
                                        </span>
                                    </div>
                                </div>
                                <!-- Transaction Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h4
                                                class="font-semibold text-gray-900 group-hover:text-blue-700 transition-colors duration-200 mb-1 line-clamp-2">
                                                {{ $transaksi->user->nama }}
                                            </h4>
                                            <div class="flex items-center gap-3 mb-2">
                                                <!-- Order Number -->
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-700">
                                                     <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                    </svg>
                                                    #{{ str_pad($transaksi->id, 4, '0', STR_PAD_LEFT) }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Amount Section -->
                                        <div class="text-right ml-4">
                                            <p
                                                class="font-bold text-sm text-gray-900 group-hover:text-blue-600 transition-colors duration-200">
                                                Rp {{ number_format($transaksi->harga, 0, ',', '.') }}
                                            </p>
                                            <!-- Time Ago -->
                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $transaksi['tanggal'] ? \Carbon\Carbon::parse($transaksi['tanggal'])->diffForHumans() : '' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    class="text-center py-12 bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl border-2 border-dashed border-gray-300">
                    <div class="text-6xl mb-4">💳</div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Transaksi</h4>
                    <p class="text-gray-600 mb-4">Transaksi akan muncul setelah pelanggan melakukan pemesanan</p>
                    <div class="flex items-center justify-center gap-3">
                        <a href="{{ route('admin.produk.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            Kelola Produk
                        </a>
                        <a href="{{ route('admin.transaksi.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-white text-gray-700 border border-gray-300 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                            Lihat Riwayat
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Recent News -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Berita Terbaru</h3>
                    <p class="text-sm text-gray-600">Artikel dalam 7 hari terakhir</p>
                </div>
                <a href="{{ route('admin.berita.index') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-500 flex items-center">
                    Lihat Semua
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            @if(!empty($recent_berita))
                <div class="space-y-3">
                    @foreach($recent_berita as $berita)
                        <div
                            class="group relative bg-gray-50 hover:bg-orange-50 rounded-xl p-4 transition-all duration-300 cursor-pointer border border-transparent hover:border-orange-200">


                            <div class="flex items-start gap-4">
                                <!-- Article Thumbnail/Icon -->
                                <div class="flex-shrink-0 w-12 h-12">
                                    <div
                                        class="w-12 h-12 bg-gradient-to-br from-orange-100 to-orange-200 rounded-xl flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow duration-300">
                                        <span class="text-sm font-bold text-orange-700">
                                            {{ strtoupper(substr($berita->translations[0]->judul, 0, 2)) }}
                                        </span>
                                    </div>
                                </div>
                                <!-- Article Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h4
                                                class="font-semibold text-gray-900 group-hover:text-orange-700 transition-colors duration-200 mb-1 line-clamp-2">
                                                {{ $berita->translations[0]->judul }}
                                            </h4>
                                            <div class="flex items-center gap-3 mb-2">
                                                <!-- Article Number -->
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-700">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                                    </svg>
                                                    #{{ str_pad($berita->id, 3, '0', STR_PAD_LEFT) }}
                                                </span>

                                                <!-- Author -->
                                                <span class="text-xs text-gray-500 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                    {{ $berita->author ->nama}}
                                                </span>
                                            </div>

                                        </div>

                                        <!-- Date Section -->
                                        <div class="text-right ml-4">
                                            <p
                                                class="font-bold text-sm text-gray-900 group-hover:text-orange-600 transition-colors duration-200">
                                                {{ $berita->created_at ? \Carbon\Carbon::parse($berita->created_at)->format('d M Y') : 'N/A' }}
                                            </p>
                                            <!-- Time Ago -->
                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $berita->created_at ? \Carbon\Carbon::parse($berita->created_at)->diffForHumans() : '' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    class="text-center py-12 bg-gradient-to-br from-gray-50 to-orange-50 rounded-xl border-2 border-dashed border-gray-300">
                    <div class="text-6xl mb-4">📰</div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Berita</h4>
                    <p class="text-gray-600 mb-4">Mulai menulis artikel pertama untuk berbagi informasi menarik</p>
                    <div class="flex items-center justify-center gap-3">
                        <a href="{{ route('admin.berita.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Tulis Artikel
                        </a>
                        <a href="{{ route('admin.berita.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-white text-gray-700 border border-gray-300 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                            Kelola Berita
                        </a>
                    </div>
                </div>
            @endif
        </div>

    </div>



@endsection