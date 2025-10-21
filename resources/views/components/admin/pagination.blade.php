<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\components\admin\pagination.blade.php -->
<div class="bg-white px-6 py-4 flex items-center justify-between border-t border-gray-200 rounded-xl shadow-sm">
    <div class="flex items-center text-sm text-gray-700">
        <span>Menampilkan</span>
        <span class="mx-2 font-medium text-gray-900">{{ $start }}-{{ $end }}</span>
        <span>dari</span>
        <span class="mx-2 font-medium text-gray-900">{{ $total }}</span>
        <span>{{ $entityName }}</span>
    </div>

    <div class="flex items-center space-x-2">
        <button
            class="relative inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-500 bg-white hover:bg-gray-50 transition-colors duration-150">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Sebelumnya
        </button>

        <div class="flex items-center space-x-1">
            @foreach($pages as $page)
                <button
                    class="px-3 py-2 text-sm font-medium {{ $page['active'] ? 'text-white bg-[#2D4F2B] border border-[#2D4F2B]' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' }} rounded-lg transition-colors duration-150">
                    {{ $page['number'] }}
                </button>
            @endforeach
        </div>

        <button
            class="relative inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-150">
            Selanjutnya
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>
</div>