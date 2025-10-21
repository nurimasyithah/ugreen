@extends('layouts.admin')

@section('title', 'Daftar Transaksi')

@section('content')
    @php
        // ✅ Dynamic stats calculation dari data controller - update untuk status lunas
        $totalTransaksi = count($transactions);
        $pendingCount = collect($transactions)->where('status', 'pending')->count();
        $canceledCount = collect($transactions)->where('status', 'canceled')->count();
        $paidCount = collect($transactions)->where('status', 'paid')->count();
        $lunasCount = collect($transactions)->where('status', 'lunas')->count();
    @endphp

    <!-- ✅ Data Table dengan Search Terintegrasi -->
    <x-admin.data-table
        :title="'Daftar Transaksi'"
        :description="'Kelola semua transaksi produk PT UGREEN Essential Oil'"
        :create-route="''"
        :create-button-text="'Tambah Transaksi'"
        :search-placeholder="'Cari transaksi berdasarkan order ID, customer, atau produk...'"
        :entity-name="'transaksi'"
        :total-records="$totalTransaksi"
        :pagination-start="1"
        :pagination-end="min(10, $totalTransaksi)"
        :show-date-filter="true"
        :show-create-button="false"
        :show-header="true"
        :show-search="true"
        :show-pagination="false"
        :stats-cards="[
            [
                'label' => 'Total Transaksi',
                'value' => (string)$totalTransaksi,
                'iconBg' => 'bg-blue-100',
                'icon' => '<svg class=\'w-5 h-5 text-blue-600\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z\'/></svg>'
            ],
            [
                'label' => 'Menunggu Konfirmasi',
                'value' => (string)$pendingCount,
                'iconBg' => 'bg-yellow-100',
                'icon' => '<svg class=\'w-5 h-5 text-yellow-600\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\'/></svg>'
            ],
            [
                'label' => 'Lunas',
                'value' => (string)$lunasCount,
                'iconBg' => 'bg-green-100',
                'icon' => '<svg class=\'w-5 h-5 text-green-600\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\'/></svg>'
            ],
            [
                'label' => 'Dibatalkan',
                'value' => (string)$canceledCount,
                'iconBg' => 'bg-red-100',
                'icon' => '<svg class=\'w-5 h-5 text-red-600\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M6 18L18 6M6 6l12 12\'/></svg>'
            ]
        ]"
        :table-headers="['Order ID', 'Customer', 'Produk', 'Jumlah', 'Total Harga', 'Status', 'Tanggal']"
        :raw-table-data="$transactions"
        :table-columns="[
            [
                'key' => 'id',
                'type' => 'order_number'
            ],
            [
                'key' => 'user.nama',
                'type' => 'user',
                'subtitle_key' => 'user.email'
            ],
            [
                'key' => 'produk.translations.0.nama',
                'type' => 'product_with_qty',
                'qty_key' => 'jumlah'
            ],
            [
                'key' => 'jumlah',
                'type' => 'number'
            ],
            [
                'key' => 'total_harga',
                'type' => 'currency'
            ],
            [
                'key' => 'status',
                'type' => 'transaction_status'
            ],
            [
                'key' => 'created_at',
                'type' => 'date'
            ]
        ]"
        :actions="[
            [
                'title' => 'Tandai Lunas',
                'class' => 'text-green-600 hover:text-green-800 transition-colors duration-150',
                'icon' => '<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\'/></svg>',
                'type' => 'status_update',
                'status' => 'lunas'
            ],
            [
                'title' => 'Batalkan Transaksi',
                'class' => 'text-yellow-600 hover:text-yellow-800 transition-colors duration-150',
                'icon' => '<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M6 18L18 6M6 6l12 12\'/></svg>',
                'type' => 'status_update',
                'status' => 'canceled'
            ],
            [
                'title' => 'Hapus Transaksi',
                'class' => 'text-red-600 hover:text-red-800 transition-colors duration-150',
                'icon' => '<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16\'/></svg>',
                'type' => 'delete',
                'delete_route' => 'admin.transaksi.destroy'
            ]
        ]" />

@endsection

{{-- Move all JavaScript to a separate section --}}
@push('scripts')
<script>
// ✅ Global functions for status update - make sure these are available
window.updateTransaksiStatus = function(id, status) {
    const statusText = status === 'lunas' ? 'lunas' : 'dibatalkan';
    const confirmText = status === 'lunas' ? 'Tandai Lunas?' : 'Batalkan Transaksi?';
    const actionText = status === 'lunas' ? 'Transaksi akan ditandai sebagai lunas' : 'Transaksi akan dibatalkan';

    Swal.fire({
        title: confirmText,
        text: actionText,
        icon: status === 'lunas' ? 'question' : 'warning',
        showCancelButton: true,
        confirmButtonColor: status === 'lunas' ? '#16a34a' : '#eab308',
        cancelButtonColor: '#6b7280',
        confirmButtonText: `Ya, ${statusText}!`,
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const endpoint = status === 'lunas' ? 'mark-paid' : 'cancel';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch(`/admin/transaksi/${id}/${endpoint}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire('Berhasil!', data.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Error!', data.message || 'Gagal mengubah status transaksi', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error!', 'Terjadi kesalahan saat mengubah status', 'error');
            });
        }
    });
};

// Live search functionality
let searchTimeout;
let isSearching = false;

const tableColumns = [
    { key: 'id', type: 'order_number' },
    { key: 'user.nama', type: 'user', subtitle_key: 'user.email' },
    { key: 'produk.translations.0.nama', type: 'product_with_qty', qty_key: 'jumlah' },
    { key: 'jumlah', type: 'number' },
    { key: 'total_harga', type: 'currency' },
    { key: 'status', type: 'transaction_status' },
    { key: 'created_at', type: 'date' }
];

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('live-search-input');
    const searchLoading = document.getElementById('search-loading');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.trim();

            if (searchTimeout) clearTimeout(searchTimeout);
            if (searchTerm.length > 0) searchLoading.style.display = 'flex';

            searchTimeout = setTimeout(() => performSearch(searchTerm), 500);
        });
    }

    const resetButton = document.getElementById('reset-search');
    if (resetButton) {
        resetButton.addEventListener('click', function(e) {
            e.preventDefault();
            searchInput.value = '';
            performSearch('');
        });
    }
});

function performSearch(searchTerm) {
    if (isSearching) return;

    isSearching = true;
    const searchLoading = document.getElementById('search-loading');
    searchLoading.style.display = 'flex';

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
            window.history.replaceState(null, '', url.href);
        }
    })
    .catch(error => console.error('Search error:', error))
    .finally(() => {
        searchLoading.style.display = 'none';
        isSearching = false;
    });
}

function updateTable(transactions, searchTerm) {
    const tableBody = document.getElementById('table-body');

    if (transactions.length === 0) {
        tableBody.innerHTML = `
            <tr><td colspan="8" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">
                        ${searchTerm ? `Tidak ada hasil untuk "${searchTerm}"` : 'Belum ada transaksi'}
                    </h3>
                </div>
            </td></tr>
        `;
        return;
    }

    let tableHtml = '';
    transactions.forEach(transaksi => {
        const processedRow = processTransaksiData(transaksi, tableColumns);

        tableHtml += `
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-6 py-4 whitespace-nowrap">
                    <input type="checkbox" class="rounded border-gray-300 text-[#2D4F2B] focus:ring-[#2D4F2B] row-checkbox">
                </td>
                ${processedRow.map((cellValue, cellIndex) => {
                    const column = tableColumns[cellIndex];
                    const isWrappable = ['truncated_text', 'product_with_qty'].includes(column.type);
                    return `<td class="px-6 py-4 ${!isWrappable ? 'whitespace-nowrap' : ''}">${cellValue}</td>`;
                }).join('')}
                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                    <div class="flex items-center justify-center space-x-2">
                        ${transaksi.status !== 'lunas' ? `
                            <button onclick="updateTransaksiStatus(${transaksi.id}, 'lunas')"
                                    class="text-green-600 hover:text-green-800 transition-colors duration-150 inline-flex items-center justify-center"
                                    title="Tandai Lunas">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </button>
                        ` : ''}
                        ${transaksi.status !== 'canceled' ? `
                            <button onclick="updateTransaksiStatus(${transaksi.id}, 'canceled')"
                                    class="text-yellow-600 hover:text-yellow-800 transition-colors duration-150 inline-flex items-center justify-center"
                                    title="Batalkan Transaksi">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        ` : ''}
                    </div>
                </td>
            </tr>
        `;
    });

    tableBody.innerHTML = tableHtml;
}

function processTransaksiData(transaksi, columns) {
    return columns.map(column => {
        switch (column.type) {
            case 'order_number':
                return `<div class="text-sm text-gray-900">TRX-${String(transaksi.id || '0').padStart(6, '0')}</div>`;

            case 'user':
                const nama = transaksi.user?.nama || 'Customer tidak tersedia';
                const email = transaksi.user?.email || '';
                const initial = nama.charAt(0).toUpperCase();
                return `
                    <div class="flex items-center">
                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center mr-4">
                            <span class="text-sm font-medium text-gray-600">${initial}</span>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-900">${nama}</div>
                            ${email ? `<div class="text-sm text-gray-500">${email}</div>` : ''}
                        </div>
                    </div>
                `;

            case 'product_with_qty':
                const produkNama = transaksi.produk?.translations?.[0]?.nama || 'Produk tidak tersedia';
                return `<div><div class="text-sm font-medium text-gray-900">${produkNama}</div></div>`;

            case 'number':
                return `<div class="text-sm text-gray-900 text-center">${transaksi.jumlah || 0}</div>`;

            case 'currency':
                const totalHarga = transaksi.total_harga || (transaksi.harga * transaksi.jumlah);
                return `<div class="text-sm font-medium text-gray-900">Rp ${new Intl.NumberFormat('id-ID').format(totalHarga)}</div>`;

            case 'transaction_status':
                const status = transaksi.status || 'pending';
                const statusMap = {
                    'lunas': '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Lunas</span>',
                    'paid': '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Dibayar</span>',
                    'pending': '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Menunggu</span>',
                    'canceled': '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Dibatalkan</span>'
                };
                return statusMap[status] || `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">${status}</span>`;

            case 'date':
                const date = new Date(transaksi.created_at);
                return `<div class="text-sm text-gray-900">${date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })}</div>`;

            default:
                return `<div class="text-sm text-gray-900">-</div>`;
        }
    });
}
</script>
@endpush
