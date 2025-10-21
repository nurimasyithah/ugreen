@php
    use App\Helpers\TableFormatter;

    $processedTableData = TableFormatter::processTableData($rawTableData, $tableColumns);
@endphp

@props([
    'title' => 'Data Table',
    'description' => '',
    'createRoute' => '', // ✅ Default empty string
    'createButtonText' => 'Tambah Data',
    'searchPlaceholder' => 'Cari data...',
    'entityName' => 'data',
    'totalRecords' => 0,
    'paginationStart' => 1,
    'paginationEnd' => 10,
    'showDateFilter' => true,
    'showHeader' => true,
    'showSearch' => true,
    'showPagination' => true,
    'showCreateButton' => true, // ✅ NEW: Control create button visibility
    'statsCards' => [],
    'filters' => [],
    'tableHeaders' => [],
    'rawTableData' => [],
    'tableColumns' => [],
    'actions' => [],
    'paginationPages' => [],
])

<div class="space-y-6">
    <!-- Header Section -->
    @if ($showHeader)
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
                <p class="text-gray-600 mt-1">{{ $description }}</p>
            </div>

            <!-- ✅ Conditional Create Button -->
            @if ($showCreateButton && $createRoute && $createRoute !== '' && $createRoute !== '#')
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ $createRoute }}"
                        class="inline-flex items-center px-4 py-2 bg-[#2D4F2B] text-white rounded-lg hover:bg-[#1E3A1C] transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        {{ $createButtonText }}
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- ✅ Stats Cards Component -->
    @if (!empty($statsCards))
        <x-admin.stats-cards :cards="$statsCards" />
    @endif

    <!-- ✅ Data Table dengan Search Terintegrasi -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <!-- ✅ Search & Filter Section di dalam Table -->
        @if ($showSearch)
            <div class="flex-1 p-4">
                <form method="GET" class="flex gap-3" id="search-form">
                    <!-- Keep existing filters -->
                    @foreach (request()->except(['search', 'page']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach

                    <div class="flex-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <!-- Loading indicator -->
                        <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none"
                            id="search-loading" style="display: none;">
                            <svg class="animate-spin h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </div>
                        <input type="text" name="search" id="live-search-input"
                            value="{{ request()->get('search', '') }}" placeholder="{{ $searchPlaceholder }}"
                            class="outline-none block w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] text-sm"
                            autocomplete="off">
                    </div>

                    @if (request()->get('search'))
                        <a href="{{ url()->current() }}"
                            class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium flex items-center gap-2 text-sm"
                            title="Reset pencarian" id="reset-search">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        @endif

        <!-- ✅ Table Content -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="data-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-16">
                            No
                        </th>
                        @foreach ($tableHeaders as $header)
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $header }}
                            </th>
                        @endforeach
                        <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="table-body">
                    @forelse($processedTableData as $index => $row)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500 font-medium">
                                {{ $paginationStart + $index }}
                            </td>
                            @foreach ($row as $cellIndex => $value)
                                <td
                                    class="px-6 py-4 {{ in_array($tableColumns[$cellIndex]['type'] ?? 'text', ['truncated_text', 'news_description']) ? '' : 'whitespace-nowrap' }}">
                                    {!! $value !!}
                                </td>
                            @endforeach
                            <x-admin.table-action :item="$rawTableData[$index]" :actions="$actions" :entity-name="$entityName" />
                        </tr>
                    @empty
                        <tr id="no-data-row">
                            <td colspan="{{ count($tableHeaders) + 2 }}" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        @if (request()->get('search'))
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2-2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m12 0V9a2 2 0 00-2-2H8a2 2 0 00-2 2v4.01" />
                                        @endif
                                    </svg>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2" id="no-data-title">
                                        @if (request()->get('search'))
                                            Tidak ada hasil untuk "{{ request()->get('search') }}"
                                        @else
                                            Belum ada {{ $entityName }}
                                        @endif
                                    </h3>
                                    <p class="text-gray-500 mb-4" id="no-data-description">
                                        @if (request()->get('search'))
                                            Coba gunakan kata kunci yang berbeda atau hapus filter pencarian
                                        @else
                                            Mulai dengan menambah {{ $entityName }} pertama
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ✅ Pagination Component -->
    @if ($showPagination && !empty($paginationPages))
        <x-admin.pagination :start="$paginationStart" :end="$paginationEnd" :total="$totalRecords" :entity-name="$entityName" :pages="$paginationPages" />
    @endif
</div>

<!-- ✅ Include Alert Component -->
<x-confirm-alert />
