<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\produk\index.blade.php -->
@extends('layouts.admin')

@section('title', 'Daftar Produk')

@section('content')
    @php
        // ✅ Dynamic stats calculation dari data controller
        $totalProduk = count($products);
        $kategori = collect($products)->filter(function ($produk) {
            return ($produk->kategori[0]->id ?? null) !== null;
        })->count();
        $stokRendah = collect($products)->filter(function ($produk) {
            $stok = $produk->stok ?? 0;
            return $stok > 0 && $stok <= 25;
        })->count();
    @endphp

    <!-- ✅ Data Table dengan Search Terintegrasi -->
    <x-admin.data-table
        :title="'Daftar Produk'"
        :description="'Kelola semua produk PT UGREEN Essential Oil'"
        :create-route="route('admin.produk.create')"
        :create-button-text="'Tambah Produk'"
        :search-placeholder="'Cari produk berdasarkan nama, deskripsi, atau harga...'"
        :entity-name="'produk'"
        :total-records="$totalProduk"
        :pagination-start="1"
        :pagination-end="min(10, $totalProduk)"
        :show-date-filter="false"
        :show-header="true"
        :show-search="true"
        :show-pagination="false"
        :stats-cards="[
                [
                    'label' => 'Total Produk',
                    'value' => (string)$totalProduk,
                    'iconBg' => 'bg-blue-100',
                    'icon' => '<svg class=\'w-5 h-5 text-blue-600\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4\'/></svg>'
                ],
                [
                    'label' => 'Kategori',
                    'value' => (string)$kategori,
                    'iconBg' => 'bg-green-100',
                    'icon' => '<svg class=\'w-5 h-5 text-green-600\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\'/></svg>'
                ],
            ]"
        :filters="[
            [
                'placeholder' => 'Semua Kategori',
                'options' => [
                    'essential-oil' => 'Essential Oil',
                    'aromatherapy' => 'Aromatherapy',
                    'diffuser' => 'Diffuser',
                    'skincare' => 'Skincare'
                ]
            ],
            [
                'placeholder' => 'Semua Status',
                'options' => [
                    'aktif' => 'Aktif',
                    'tidak-aktif' => 'Tidak Aktif',
                    'stok-habis' => 'Stok Habis'
                ]
            ]
        ]"
        :table-headers="['Produk', 'Kategori', 'Harga', 'Stok', 'Satuan']"
        :raw-table-data="$products"
        :table-columns="[
                [
                    'key' => 'translations.0.nama',
                    'type' => 'product_with_image',
                    'image_key' => 'image_url',
                    'subtitle_key' => 'translations.0.deskripsi'
                ],
                [
                    'key' => 'kategori.0.translations.0.nama',
                    'type' => 'badge',
                    'badge_color' => 'bg-blue-100 text-blue-800'
                ],
                [
                    'key' => 'harga',
                    'type' => 'currency'
                ],
                [
                    'key' => 'stok',
                    'type' => 'stock_status'
                ],
                [
                    'key' => 'satuan',
                    'type' => 'text'
                ]
            ]"
        :actions="[
            [
                'title' => 'Lihat Detail',
                'type' => 'view',
                'class' => 'text-blue-600 hover:text-blue-800 transition-colors duration-150',
                'icon' => '<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M15 12a3 3 0 11-6 0 3 3 0 016 0z\'/><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\'/></svg>',
                'onclick' => 'viewProduk'
            ],
            [
                'title' => 'Hapus Produk',
                'class' => 'text-red-600 hover:text-red-800 transition-colors duration-150',
                'icon' => '<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16\'/></svg>',
                'type' => 'delete',
                'entity_type' => 'produk',
                'delete_route_name' => 'admin.produk.destroy',
                'route' => 'produk',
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
                    showToast.success(`Ditemukan ${data.count} produk`);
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

    function updateTable(products, searchTerm) {
        const tableBody = document.getElementById('table-body');

        if (products.length === 0) {
            // Show no results message
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">
                                ${searchTerm ? `Tidak ada hasil untuk "${searchTerm}"` : 'Belum ada produk'}
                            </h3>
                            <p class="text-gray-500 mb-4">
                                ${searchTerm ? 'Coba gunakan kata kunci yang berbeda' : 'Mulai dengan menambah produk pertama'}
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
        products.forEach((product, index) => {
            const nama = product.translations?.[0]?.nama || 'Nama tidak tersedia';
            const deskripsi = product.translations?.[0]?.deskripsi || 'Deskripsi tidak tersedia';
            const kategori = product.kategori?.[0]?.translations?.[0]?.nama || 'Tidak ada kategori';
            const harga = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(product.harga || 0);

            const stok = product.stok || 0;
            let stockStatus = '';
            if (stok <= 0) {
                stockStatus = '<span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Habis</span>';
            } else if (stok <= 25) {
                stockStatus = `<span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">${stok}</span>`;
            } else {
                stockStatus = `<span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">${stok}</span>`;
            }

            tableHtml += `
                <tr class="hover:bg-gray-50 transition-colors duration-150">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" class="rounded border-gray-300 text-[#2D4F2B] focus:ring-[#2D4F2B] row-checkbox">
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <img class="h-12 w-12 rounded-lg object-cover mr-4"
                                 src="${product.image_url || '/images/default-product.jpg'}"
                                 alt="${nama}">
                            <div>
                                <div class="text-sm font-medium text-gray-900">${nama}</div>
                                <div class="text-sm text-gray-500 truncate max-w-xs">${deskripsi}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">${kategori}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${harga}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${stockStatus}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${product.satuan || ''}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex items-center justify-center space-x-2">
                            <button onclick="viewProduk(${product.id})"
                                    class="text-blue-600 hover:text-blue-800 transition-colors duration-150"
                                    title="Lihat Detail">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                            <button onclick="deleteProduk(${product.id})"
                                    class="text-red-600 hover:text-red-800 transition-colors duration-150"
                                    title="Hapus Produk">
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
                    - Ditemukan ${count} produk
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
    function deleteProduk(id) {
        Swal.fire({
            title: 'Hapus Produk?',
            text: 'Data produk akan dihapus secara permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                showToast.info('Menghapus produk...');

                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/produk/${id}`;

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

    function viewProduk(id) {
        showToast.info('Membuka detail produk...');
        window.location.href = `/admin/produk/${id}`;
    }
</script>

@endsection
