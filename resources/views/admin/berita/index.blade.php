<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\berita\index.blade.php -->
@extends('layouts.admin')

@section('title', 'Daftar Berita')

@section('content')
    @php
        // ✅ Dynamic stats calculation dari data controller
        $totalBerita = count($berita);
        $terpublikasi = collect($berita)
            ->filter(function ($item) {
                return isset($item->status) && $item->status === 'published';
            })
            ->count();
        $draft = collect($berita)
            ->filter(function ($item) {
                return isset($item->status) && $item->status === 'draft';
            })
            ->count();
        $terjadwal = collect($berita)
            ->filter(function ($item) {
                return isset($item->tanggal_publikasi) && strtotime($item->tanggal_publikasi) > time();
            })
            ->count();
    @endphp

    <!-- ✅ Data Table dengan Search Terintegrasi -->
    <x-admin.data-table :title="'Daftar Berita'" :description="'Kelola semua berita dan artikel PT UGREEN Essential Oil'" :create-route="route('admin.berita.create')" :create-button-text="'Tambah Berita'" :search-placeholder="'Cari berita berdasarkan judul, konten, atau penulis...'"
        :entity-name="'berita'" :total-records="$totalBerita" :pagination-start="1" :pagination-end="min(10, $totalBerita)" :show-date-filter="true" :show-header="true"
        :show-search="true" :show-pagination="false" :stats-cards="[
            [
                'label' => 'Total Berita',
                'value' => (string) $totalBerita,
                'iconBg' => 'bg-blue-100',
                'icon' =>
                    '<svg class=\'w-5 h-5 text-blue-600\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z\'/></svg>',
            ],
        ]"
        :filters="[
            [
                'placeholder' => 'Semua Status',
                'options' => [
                    'published' => 'Terpublikasi',
                    'draft' => 'Draft',
                    'scheduled' => 'Terjadwal',
                    'archived' => 'Arsip'
                ]
            ],
            [
                'placeholder' => 'Semua Kategori',
                'options' => [
                    'produk-baru' => 'Produk Baru',
                    'pengumuman' => 'Pengumuman',
                    'event' => 'Event & Workshop',
                    'achievement' => 'Prestasi',
                    'kerjasama' => 'Kerjasama',
                    'edukasi' => 'Edukasi'
                ]
            ]
        ]"
        :table-headers="['Judul', 'Deskripsi', 'Tanggal Terbit', 'Penerbit']" :raw-table-data="$berita"
        :table-columns="[
            [
                'key' => 'translations.0.judul',
                'type' => 'news_with_image',
                'image_key' => 'image_url',
            ],
            [
                'key' => 'translations.0.deskripsi',
                'type' => 'news_description',
                'limit' => 20
            ],
            [
                'key' => 'created_at',
                'type' => 'date'
            ],
            [
                'key' => 'author.nama',
                'type' => 'author_info'
            ],
        ]"
        :actions="[
            [
                'title' => 'Lihat Detail',
                'type' => 'view',
                'class' => 'text-blue-600 hover:text-blue-800 transition-colors duration-150',
                'icon' =>
                '<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M15 12a3 3 0 11-6 0 3 3 0 016 0z\'/><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\'/></svg>',
                'onclick' => 'viewBerita'
            ],
            [
                'title' => 'Hapus Berita',
                'class' => 'text-red-600 hover:text-red-800 transition-colors duration-150',
                'icon' =>
                '<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16\'/></svg>',
                'type' => 'delete',
                'entity_type' => 'berita',
                'delete_route_name' => 'admin.berita.destroy',
                'route' => 'berita',
                'action_type' => 'delete',
            ]
        ]" />

    <script>
        let searchTimeout;
        let isSearching = false;

        // Live search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('live-search-input');
            const searchLoading = document.getElementById('search-loading');
            const tableBody = document.getElementById('table-body');
            const searchForm = document.getElementById('search-form');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.trim();

                    // Clear previous timeout
                    if (searchTimeout) {
                        clearTimeout(searchTimeout);
                    }

                    // Show loading indicator
                    if (searchTerm.length > 0) {
                        searchLoading.style.display = 'flex';
                    }

                    // Debounce search (wait 500ms after user stops typing)
                    searchTimeout = setTimeout(() => {
                        performSearch(searchTerm);
                    }, 500);
                });
            }

            // Reset search
            const resetButton = document.getElementById('reset-search');
            if (resetButton) {
                resetButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    searchInput.value = '';
                    performSearch('');
                    showToast.success('Pencarian direset');
                });
            }
        });

        function performSearch(searchTerm) {
            if (isSearching) return;

            isSearching = true;
            const searchLoading = document.getElementById('search-loading');
            const tableBody = document.getElementById('table-body');

            // Show loading
            searchLoading.style.display = 'flex';

            // Prepare URL with search parameter
            const url = new URL(window.location.href);
            if (searchTerm) {
                url.searchParams.set('search', searchTerm);
            } else {
                url.searchParams.delete('search');
            }

            fetch(url.href, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateTable(data.data, searchTerm);
                        updateSearchInfo(data.count, searchTerm);

                        // Update URL without refreshing page
                        window.history.replaceState(null, '', url.href);

                        if (searchTerm) {
                            showToast.success(`Ditemukan ${data.count} berita`);
                        }
                    } else {
                        showToast.error('Gagal melakukan pencarian');
                    }
                })
                .catch(error => {
                    console.error('Search error:', error);
                    showToast.error('Terjadi kesalahan saat mencari');
                })
                .finally(() => {
                    searchLoading.style.display = 'none';
                    isSearching = false;
                });
        }

        function updateTable(beritaList, searchTerm) {
            const tableBody = document.getElementById('table-body');

            if (beritaList.length === 0) {
                // Show no results message
                tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">
                                ${searchTerm ? `Tidak ada hasil untuk "${searchTerm}"` : 'Belum ada berita'}
                            </h3>
                            <p class="text-gray-500 mb-4">
                                ${searchTerm ? 'Coba gunakan kata kunci yang berbeda' : 'Mulai dengan menambah berita pertama'}
                            </p>
                            ${searchTerm ? `
                                    <button onclick="resetSearch()" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Reset Pencarian
                                    </button>
                                ` : ''}
                        </div>
                    </td>
                </tr>
            `;
                return;
            }

            // Build table rows
            let tableHtml = '';
            beritaList.forEach((berita, index) => {
                const judul = berita.translations?.[0]?.judul || 'Judul tidak tersedia';
                const deskripsi = berita.translations?.[0]?.deskripsi || 'Deskripsi tidak tersedia';
                const authorName = berita.author?.nama || 'Penulis tidak diketahui';

                // Format tanggal
                const tanggalTerbit = new Date(berita.created_at).toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });

                // Truncate deskripsi untuk table
                const truncatedDeskripsi = deskripsi.length > 100 ?
                    deskripsi.substring(0, 100) + '...' : deskripsi;

                tableHtml += `
                <tr class="hover:bg-gray-50 transition-colors duration-150">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" class="rounded border-gray-300 text-[#2D4F2B] focus:ring-[#2D4F2B] row-checkbox">
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-start space-x-4">
                            <img class="h-16 w-24 rounded-lg object-cover flex-shrink-0"
                                 src="${berita.image_url || '/images/default-news.jpg'}"
                                 alt="${judul}">
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-900 truncate">
                                    ${judul}
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    ${tanggalTerbit}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">
                            ${truncatedDeskripsi}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${tanggalTerbit}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                <span class="text-xs font-medium text-gray-600">
                                    ${authorName.charAt(0).toUpperCase()}
                                </span>
                            </div>
                            <div class="text-sm font-medium text-gray-900">${authorName}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex items-center justify-center space-x-2">
                            <button onclick="viewBerita(${berita.id})"
                                    class="text-blue-600 hover:text-blue-800 transition-colors duration-150"
                                    title="Lihat Detail">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                            <button onclick="editBerita(${berita.id})"
                                    class="text-green-600 hover:text-green-800 transition-colors duration-150"
                                    title="Edit Berita">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button onclick="deleteBerita(${berita.id})"
                                    class="text-red-600 hover:text-red-800 transition-colors duration-150"
                                    title="Hapus Berita">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            });

            tableBody.innerHTML = tableHtml;
        }

        function updateSearchInfo(count, searchTerm) {
            // Update search results info if exists
            const searchInfo = document.querySelector('.bg-blue-50');
            if (searchInfo && searchTerm) {
                searchInfo.innerHTML = `
                <svg class="w-4 h-4 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm text-blue-800">
                    Hasil pencarian: <strong>"${searchTerm}"</strong>
                    - Ditemukan ${count} berita
                </span>
            `;
            }
        }

        function resetSearch() {
            const searchInput = document.getElementById('live-search-input');
            searchInput.value = '';
            performSearch('');
            showToast.success('Pencarian direset');
        }

        // Existing functions...
        function deleteBerita(id) {
            Swal.fire({
                title: 'Hapus Berita?',
                text: 'Data berita akan dihapus secara permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    showToast.info('Menghapus berita...');

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/admin/berita/${id}`;

                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    if (csrfToken) {
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = csrfToken;
                        form.appendChild(csrfInput);
                    }

                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    form.appendChild(methodInput);

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        function viewBerita(id) {
            showToast.info('Membuka detail berita...');
            window.location.href = `/admin/berita/${id}`;
        }

        function editBerita(id) {
            showToast.info('Membuka form edit berita...');
            window.location.href = `/admin/berita/${id}/edit`;
        }
    </script>

@endsection
