<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\components\language-selector.blade.php -->
@props([
    'type' => 'desktop',
    'class' => ''
])

@php
    // ✅ Generate unique IDs to avoid conflicts
    $uniqueId = uniqid('lang_');
@endphp

@if($type === 'desktop')
    <!-- Desktop Language Dropdown -->
    <div class="language-dropdown {{ $class }}">
        <button id="{{ $uniqueId }}_toggle" class="flex items-center text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium transition duration-300 focus:outline-none">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
            </svg>
            {{ app()->getLocale() == 'id' ? 'ID' : 'EN' }}
            <svg class="ml-1 w-4 h-4 transition-transform duration-200" id="{{ $uniqueId }}_arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>
        
        <!-- Dropdown Menu -->
        <div id="{{ $uniqueId }}_menu" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
            <div class="py-1">
                <a href="{{ url('/lang/id') }}" 
                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition duration-150 {{ app()->getLocale() == 'id' ? 'bg-green-50 text-[#2D4F2B] font-medium' : '' }}">
                    <img src="https://flagcdn.com/w20/id.png" alt="Indonesia" class="w-4 h-3 mr-3 rounded-sm">
                    Bahasa Indonesia
                    @if(app()->getLocale() == 'id')
                        <svg class="ml-auto w-4 h-4 text-[#2D4F2B]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </a>
                <a href="{{ url('/lang/en') }}" 
                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition duration-150 {{ app()->getLocale() == 'en' ? 'bg-green-50 text-[#2D4F2B] font-medium' : '' }}">
                    <img src="https://flagcdn.com/w20/us.png" alt="English" class="w-4 h-3 mr-3 rounded-sm">
                    English
                    @if(app()->getLocale() == 'en')
                        <svg class="ml-auto w-4 h-4 text-[#2D4F2B]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </a>
            </div>
        </div>
    </div>

    <!-- ✅ Inline script with unique IDs -->
    <script>
    (function() {
        document.addEventListener('DOMContentLoaded', function() {
            const toggle = document.getElementById('{{ $uniqueId }}_toggle');
            const menu = document.getElementById('{{ $uniqueId }}_menu');
            const arrow = document.getElementById('{{ $uniqueId }}_arrow');

            if (toggle && menu && arrow) {
                toggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    menu.classList.toggle('hidden');
                    arrow.classList.toggle('rotate-180');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!toggle.contains(e.target) && !menu.contains(e.target)) {
                        menu.classList.add('hidden');
                        arrow.classList.remove('rotate-180');
                    }
                });
            }
        });
    })();
    </script>

@elseif($type === 'mobile')
    <!-- ✅ Mobile Language Selector - Aligned with other menu items -->
    <div class="border-t border-gray-200 pt-2 mt-2 {{ $class }}">
        <p class="px-3 py-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">
            {{ __('navbar.language') }}
        </p>
        <div class="space-y-1">
            <a href="{{ url('/lang/id') }}" 
               class="relative flex items-center px-3 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md transition duration-300 {{ app()->getLocale() == 'id' ? 'text-gray-900 bg-gray-50' : '' }}">
                <img src="https://flagcdn.com/w20/id.png" alt="Indonesia" class="w-5 h-4 mr-3 rounded-sm flex-shrink-0">
                <span class="flex-1">Bahasa Indonesia</span>
                @if(app()->getLocale() == 'id')
                    <svg class="w-5 h-5 text-[#2D4F2B] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="absolute left-0 top-0 bottom-0 w-1 bg-[#2D4F2B] rounded-r"></span>
                @endif
            </a>
            <a href="{{ url('/lang/en') }}" 
               class="relative flex items-center px-3 py-2 text-base font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md transition duration-300 {{ app()->getLocale() == 'en' ? 'text-gray-900 bg-gray-50' : '' }}">
                <img src="https://flagcdn.com/w20/us.png" alt="English" class="w-5 h-4 mr-3 rounded-sm flex-shrink-0">
                <span class="flex-1">English</span>
                @if(app()->getLocale() == 'en')
                    <svg class="w-5 h-5 text-[#2D4F2B] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="absolute left-0 top-0 bottom-0 w-1 bg-[#2D4F2B] rounded-r"></span>
                @endif
            </a>
        </div>
    </div>
@endif