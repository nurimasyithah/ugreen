<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\user\index.blade.php -->
@extends('layouts.admin')

@section('title', 'Kelola User')

@section('content')
    @php
        // ✅ Dynamic stats calculation dari data controller
        $totalUser = count($users ?? []);
        $activeUsers = collect($users ?? [])->filter(function ($user) {
            return isset($user->status) && $user->status === 'active';
        })->count();
        $blockedUsers = collect($users ?? [])->filter(function ($user) {
            return isset($user->status) && $user->status === 'blocked';
        })->count();
        $adminUsers = collect($users ?? [])->filter(function ($user) {
            return isset($user->role) && $user->role === 'admin';
        })->count();
    @endphp

    <!-- ✅ Data Table dengan Search Terintegrasi -->
    <x-admin.data-table
        :title="'Kelola User'"
        :description="'Kelola semua pengguna sistem PT UGREEN Essential Oil'"
        :create-route="route('admin.user.create')"
        :create-button-text="'Tambah User'"
        :search-placeholder="'Cari user berdasarkan nama, email, atau telepon...'"
        :entity-name="'user'"
        :total-records="$totalUser"
        :pagination-start="1"
        :pagination-end="min(10, $totalUser)"
        :show-date-filter="false"
        :show-header="true"
        :create-route="''"
        :show-create-button="false"
        :show-search="true"
        :show-pagination="false"
        :stats-cards="[
            [
                'label' => 'Total User',
                'value' => (string)$totalUser,
                'iconBg' => 'bg-blue-100',
                'icon' => '<svg class=\'w-5 h-5 text-blue-600\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z\'/></svg>'
            ],
            [
                'label' => 'Admin',
                'value' => (string)$adminUsers,
                'iconBg' => 'bg-purple-100',
                'icon' => '<svg class=\'w-5 h-5 text-purple-600\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z\'/></svg>'
            ]
        ]"
        :filters="[
            [
                'placeholder' => 'Semua Status',
                'options' => [
                    'active' => 'Aktif',
                    'blocked' => 'Terblokir',
                    'pending' => 'Menunggu Verifikasi',
                    'suspended' => 'Disuspend'
                ]
            ],
            [
                'placeholder' => 'Semua Role',
                'options' => [
                    'admin' => 'Administrator',
                    'customer' => 'Customer',
                    'manager' => 'Manager',
                    'staff' => 'Staff'
                ]
            ]
        ]"
        :table-headers="['User', 'Email', 'Telepon', 'Role', 'Bergabung']"
        :raw-table-data="$data ?? []"
        :table-columns="[
            [
                'key' => 'nama',
                'type' => 'user_with_avatar',
                'avatar_key' => 'avatar_url',
                'subtitle_key' => 'username'
            ],
            [
                'key' => 'email',
                'type' => 'email_with_verification'
            ],
            [
                'key' => 'no_hp',
                'type' => 'phone_number'
            ],
            [
                'key' => 'role',
                'type' => 'user_role'
            ],
            [
                'key' => 'created_at',
                'type' => 'date'
            ]
        ]"
        :actions="[
            [
                'title' => 'Hapus User',
                'class' => 'text-red-600 hover:text-red-800 transition-colors duration-150',
                'icon' => '<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16\'/></svg>',
                'type' => 'delete',
                'entity_type' => 'user',
                'delete_route_name' => 'admin.user.destroy',
                'route' => 'user',
                'action_type' => 'delete',
            ]
        ]" />

    <script>
    let searchTimeout;
    let isSearching = false;

    // ✅ Table column configuration - same as component props
    const tableColumns = [
        {
            key: 'nama',
            type: 'user_with_avatar',
            avatar_key: 'avatar_url',
            subtitle_key: 'username'
        },
        {
            key: 'email',
            type: 'email_with_verification'
        },
        {
            key: 'no_hp',
            type: 'phone_number'
        },
        {
            key: 'role',
            type: 'user_role'
        },
        {
            key: 'created_at',
            type: 'date'
        }
    ];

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

        // Handle filter changes
        const filterSelects = document.querySelectorAll('select[name^="filter"]');
        filterSelects.forEach(select => {
            select.addEventListener('change', function() {
                performSearch(searchInput?.value || '');
            });
        });
    });

    function performSearch(searchTerm) {
        if (isSearching) return;

        isSearching = true;
        const searchLoading = document.getElementById('search-loading');
        const tableBody = document.getElementById('table-body');

        // Show loading
        searchLoading.style.display = 'flex';

        // Prepare URL with search parameter and filters
        const url = new URL(window.location.href);
        if (searchTerm) {
            url.searchParams.set('search', searchTerm);
        } else {
            url.searchParams.delete('search');
        }

        // Add filter parameters
        const statusFilter = document.querySelector('select[name="filter_status"]');
        const roleFilter = document.querySelector('select[name="filter_role"]');

        if (statusFilter && statusFilter.value) {
            url.searchParams.set('status', statusFilter.value);
        } else {
            url.searchParams.delete('status');
        }

        if (roleFilter && roleFilter.value) {
            url.searchParams.set('role', roleFilter.value);
        } else {
            url.searchParams.delete('role');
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
                updateSearchInfo(data.count, searchTerm, data.filters);

                // Update URL without refreshing page
                window.history.replaceState(null, '', url.href);

                if (searchTerm) {
                    showToast.success(`Ditemukan ${data.count} user`);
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

    // ✅ Updated updateTable function to use TableFormatter logic
    function updateTable(users, searchTerm) {
        const tableBody = document.getElementById('table-body');

        if (users.length === 0) {
            // Show no results message
            tableBody.innerHTML = `
                <tr id="no-data-row">
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">
                                ${searchTerm ? `Tidak ada hasil untuk "${searchTerm}"` : 'Belum ada user'}
                            </h3>
                            <p class="text-gray-500 mb-4">
                                ${searchTerm ? 'Coba gunakan kata kunci yang berbeda atau ubah filter' : 'User akan muncul di sini'}
                            </p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        // ✅ Process data using same logic as TableFormatter
        let tableHtml = '';
        users.forEach((user, index) => {
            // Process each column using TableFormatter logic
            const processedRow = processUserData(user, tableColumns);

            tableHtml += `
                <tr class="hover:bg-gray-50 transition-colors duration-150">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" class="rounded border-gray-300 text-[#2D4F2B] focus:ring-[#2D4F2B] row-checkbox">
                    </td>
                    ${processedRow.map((cellValue, cellIndex) => {
                        const column = tableColumns[cellIndex];
                        const isWrappable = ['truncated_text', 'news_description'].includes(column.type);
                        return `<td class="px-6 py-4 ${!isWrappable ? 'whitespace-nowrap' : ''}">${cellValue}</td>`;
                    }).join('')}
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex items-center justify-center space-x-2">
                            <button onclick="deleteUser(${user.id})"
                                    class="text-red-600 hover:text-red-800 transition-colors duration-150"
                                    title="Hapus User">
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

    // ✅ Function to process user data similar to TableFormatter
    function processUserData(user, columns) {
        return columns.map(column => {
            const value = user[column.key];

            switch (column.type) {
                case 'user_with_avatar':
                    const nama = user[column.key] || 'Nama tidak tersedia';
                    const avatarUrl = user[column.avatar_key] || '';
                    const username = user[column.subtitle_key] || '';
                    const initial = nama.charAt(0).toUpperCase();
                    const status = user.status || 'active';

                    let statusBadge = '';
                    switch(status.toLowerCase()) {
                        case 'active':
                            statusBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">Aktif</span>';
                            break;
                        case 'blocked':
                            statusBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 mt-1">Terblokir</span>';
                            break;
                        case 'pending':
                            statusBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mt-1">Pending</span>';
                            break;
                        case 'suspended':
                            statusBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800 mt-1">Suspended</span>';
                            break;
                    }

                    return `
                        <div class="flex items-center">

                            <div>
                                <div class="text-sm font-medium text-gray-900">${nama}</div>
                                ${username ? `<div class="text-sm text-gray-500">@${username}</div>` : ''}
                            </div>
                        </div>
                    `;

                case 'email_with_verification':
                    const email = value || 'Email tidak tersedia';
                    const isVerified = user.email_verified_at;
                    return `
                        <div class="text-sm text-gray-900">${email}</div>

                    `;

                case 'phone_number':
                    return `<div class="text-sm text-gray-900">${value || 'Tidak ada'}</div>`;

                case 'user_role':
                    const role = value || 'customer';
                    let roleBadge = '';
                    switch(role.toLowerCase()) {
                        case 'admin':
                            roleBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ">Admin</span>';
                            break;
                        case 'manager':
                            roleBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ">Manager</span>';
                            break;
                        case 'staff':
                            roleBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ">Staff</span>';
                            break;
                        case 'customer':
                        default:
                            roleBadge = '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ">Customer</span>';
                    }
                    return roleBadge;

                case 'date':
                    const date = new Date(value);
                    return `<div class="text-sm text-gray-900">${date.toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    })}</div>`;

                default:
                    return `<div class="text-sm text-gray-900">${value || '-'}</div>`;
            }
        });
    }

    function updateSearchInfo(count, searchTerm, filters) {
        // Update search results info if exists
        const searchInfo = document.querySelector('.bg-blue-50');
        if (searchInfo && (searchTerm || filters.status || filters.role)) {
            let filterText = '';
            if (filters.status) filterText += ` • Status: ${filters.status}`;
            if (filters.role) filterText += ` • Role: ${filters.role}`;

            searchInfo.innerHTML = `
                <svg class="w-4 h-4 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm text-blue-800">
                    ${searchTerm ? `Hasil pencarian: <strong>"${searchTerm}"</strong>` : 'Filter diterapkan'}
                    ${filterText}
                    - Ditemukan ${count} user
                </div>
            `;
        }
    }

    function resetSearch() {
        const searchInput = document.getElementById('live-search-input');
        const statusFilter = document.querySelector('select[name="filter_status"]');
        const roleFilter = document.querySelector('select[name="filter_role"]');

        searchInput.value = '';
        if (statusFilter) statusFilter.value = '';
        if (roleFilter) roleFilter.value = '';

        performSearch('');
        showToast.success('Pencarian dan filter direset');
    }

    // Handle user actions
    function deleteUser(id) {
        Swal.fire({
            title: 'Hapus User?',
            text: 'Data user akan dihapus secara permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                showToast.info('Menghapus user...');

                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/user/${id}`;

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
</script>

@endsection
