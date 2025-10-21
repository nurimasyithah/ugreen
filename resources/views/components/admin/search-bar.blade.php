<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\components\admin\search-bar.blade.php -->
@props([
    'placeholder' => 'Cari data...',
    'value' => '',
    'action' => null,
    'showResults' => false,
    'resultsCount' => 0,
    'totalCount' => 0
])

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <form action="{{ $action }}" method="GET" class="flex gap-4">
        <div class="flex-1">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input
                    type="text"
                    name="search"
                    value="{{ $value }}"
                    placeholder="{{ $placeholder }}"
                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B]"
                    autocomplete="off"
                >
            </div>
        </div>
        
        <button
            type="submit"
            class="px-6 py-3 bg-[#2D4F2B] text-white rounded-lg hover:bg-green-800 transition-colors font-medium flex items-center gap-2"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            Cari
        </button>
        
        @if($value)
        <a
            href="{{ $action }}"
            class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium flex items-center gap-2"
            title="Reset pencarian"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Reset
        </a>
        @endif
    </form>
    
    @if($showResults)
    <div class="mt-4 flex items-center justify-between">
        @if($value)
        <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg flex-1">
            <p class="text-sm text-blue-800">
                Hasil pencarian untuk: <span class="font-semibold">"{{ $value }}"</span>
                @if($resultsCount !== null)
                    - Ditemukan {{ $resultsCount }} dari {{ $totalCount }} data
                @endif
            </p>
        </div>
        @else
        <div class="p-3 bg-gray-50 border border-gray-200 rounded-lg flex-1">
            <p class="text-sm text-gray-600">
                Menampilkan semua data ({{ $totalCount }} item)
            </p>
        </div>
        @endif
    </div>
    @endif
</div>