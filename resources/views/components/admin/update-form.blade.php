<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\components\admin\update-form.blade.php -->
@props([
    'title' => 'Update Data',
    'description' => '',
    'formAction' => null,
    'formSections' => [],
    'sidebarSections' => [],
    'actionButtons' => [],
    'mode' => 'edit', // ✅ 'edit' or 'detail'
    'editRoute' => null, // ✅ untuk mode detail
    'backRoute' => null
])

<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
            <p class="text-gray-600 mt-1">{{ $description }}</p>
        </div>
        
        @if($mode === 'detail')
        <!-- Action Buttons untuk Detail Mode -->
        <div class="flex gap-3">
            @if($backRoute)
            <a href="{{ $backRoute }}" 
               class="px-4 py-2 bg-gray-100 text-gray-700 hover:bg-gray-200 rounded-lg font-medium transition duration-200 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>
            @endif
            
            @if($editRoute)
            <a href="{{ $editRoute }}" 
               class="px-4 py-2 bg-[#2D4F2B] text-white hover:bg-[#1E3A1C] rounded-lg font-medium transition duration-200 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Data
            </a>
            @endif
        </div>
        @endif
    </div>

    @if($mode === 'edit')
    <!-- Form for Edit Mode -->
    <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Success/Error Messages -->
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
        </div>
        @endif
    @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                @foreach($formSections as $section)
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900 mb-6">{{ $section['title'] }}</h2>
                    
                    <div class="space-y-4">
                        @foreach($section['fields'] as $field)
                            @if($field['type'] === 'text')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ $field['label'] }} 
                                    @if($mode === 'edit' && ($field['required'] ?? false))<span class="text-red-500">*</span>@endif
                                </label>
                                @if($mode === 'detail')
                                    <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
                                        {{ $field['value'] ?? '-' }}
                                    </div>
                                @else
                                    <input 
                                        type="text" 
                                        name="{{ $field['name'] }}" 
                                        {{ ($field['required'] ?? false) ? 'required' : '' }}
                                        placeholder="{{ $field['placeholder'] ?? '' }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] @error($field['name']) border-red-500 @enderror"
                                        value="{{ old($field['name'], $field['value'] ?? '') }}"
                                    >
                                    @error($field['name'])<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                @endif
                            </div>

                            @elseif($field['type'] === 'textarea')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ $field['label'] }} 
                                    @if($mode === 'edit' && ($field['required'] ?? false))<span class="text-red-500">*</span>@endif
                                </label>
                                @if($mode === 'detail')
                                    <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
                                        {{ $field['value'] ?? '-' }}
                                    </div>
                                @else
                                    <textarea 
                                        name="{{ $field['name'] }}" 
                                        rows="{{ $field['rows'] ?? 3 }}" 
                                        {{ ($field['required'] ?? false) ? 'required' : '' }}
                                        placeholder="{{ $field['placeholder'] ?? '' }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] @error($field['name']) border-red-500 @enderror"
                                    >{{ old($field['name'], $field['value'] ?? '') }}</textarea>
                                    @error($field['name'])<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                @endif
                            </div>

                            @elseif($field['type'] === 'number')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ $field['label'] }} 
                                    @if($mode === 'edit' && ($field['required'] ?? false))<span class="text-red-500">*</span>@endif
                                </label>
                                @if($mode === 'detail')
                                    <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
                                        {{ $field['value'] ?? '0' }}
                                    </div>
                                @else
                                    <input 
                                        type="number" 
                                        name="{{ $field['name'] }}" 
                                        {{ ($field['required'] ?? false) ? 'required' : '' }}
                                        placeholder="{{ $field['placeholder'] ?? '' }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] @error($field['name']) border-red-500 @enderror"
                                        value="{{ old($field['name'], $field['value'] ?? '') }}"
                                        @if(isset($field['min'])) min="{{ $field['min'] }}" @endif
                                    >
                                    @error($field['name'])<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                @endif
                            </div>

                            @elseif($field['type'] === 'file')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ $field['label'] }}</label>
                                @if($mode === 'detail')
                                    @if($field['value'] ?? false)
                                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                                            <img src="{{ $field['value'] }}" alt="Image" class="max-w-full h-auto max-h-64 rounded-lg">
                                        </div>
                                    @else
                                        <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-500">
                                            Tidak ada file
                                        </div>
                                    @endif
                                @else
                                    @if($field['value'] ?? false)
                                        <div class="mb-3">
                                            <p class="text-sm text-gray-600 mb-2">File saat ini:</p>
                                            <img src="{{ $field['value'] }}" alt="Current Image" class="max-w-48 h-auto rounded border">
                                        </div>
                                    @endif
                                    <input 
                                        type="file" 
                                        name="{{ $field['name'] }}" 
                                        accept="{{ $field['accept'] ?? 'image/*' }}" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B]"
                                    >
                                    @if(isset($field['hint']))
                                        <p class="mt-1 text-xs text-gray-500">{{ $field['hint'] }}</p>
                                    @endif
                                    @error($field['name'])<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                @endif
                            </div>

                            @elseif($field['type'] === 'select')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ $field['label'] }} 
                                    @if($mode === 'edit' && ($field['required'] ?? false))<span class="text-red-500">*</span>@endif
                                </label>
                                @if($mode === 'detail')
                                    <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
                                        {{ $field['display_value'] ?? $field['value'] ?? '-' }}
                                    </div>
                                @else
                                    <select 
                                        name="{{ $field['name'] }}" 
                                        {{ ($field['required'] ?? false) ? 'required' : '' }}
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] @error($field['name']) border-red-500 @enderror"
                                    >
                                        @if(isset($field['options']))
                                            @foreach($field['options'] as $value => $label)
                                                <option value="{{ $value }}" {{ old($field['name'], $field['value'] ?? '') == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error($field['name'])<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                @endif
                            </div>

                            @elseif($field['type'] === 'list')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ $field['label'] }}</label>
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                    @if(is_array($field['value']) && count($field['value']) > 0)
                                        <ul class="space-y-2">
                                            @foreach($field['value'] as $index => $item)
                                                @if($item)
                                                <li class="flex items-start">
                                                    <span class="inline-block w-2 h-2 bg-[#2D4F2B] rounded-full mt-2 mr-3 flex-shrink-0"></span>
                                                    <span class="text-gray-900">{{ $item }}</span>
                                                </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-gray-500">Tidak ada data</p>
                                    @endif
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                @foreach($sidebarSections as $section)
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ $section['title'] }}</h2>
                    
                    <div class="space-y-4">
                        @foreach($section['fields'] as $field)
                            @if($field['type'] === 'text')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ $field['label'] }} @if($mode === 'edit' && ($field['required'] ?? false))<span class="text-red-500">*</span>@endif</label>
                                @if($mode === 'detail')
                                    <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ $field['value'] ?? '-' }}</div>
                                @else
                                    <input type="text" name="{{ $field['name'] }}" {{ ($field['required'] ?? false) ? 'required' : '' }} placeholder="{{ $field['placeholder'] ?? '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] @error($field['name']) border-red-500 @enderror" value="{{ old($field['name'], $field['value'] ?? '') }}">
                                    @error($field['name'])<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                @endif
                                @if(isset($field['hint']))<p class="mt-1 text-xs text-gray-500">{{ $field['hint'] }}</p>@endif
                            </div>
                            @elseif($field['type'] === 'number')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ $field['label'] }} @if($mode === 'edit' && ($field['required'] ?? false))<span class="text-red-500">*</span>@endif</label>
                                @if($mode === 'detail')
                                    <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ number_format($field['value'] ?? 0) }}</div>
                                @else
                                    <input type="number" name="{{ $field['name'] }}" {{ ($field['required'] ?? false) ? 'required' : '' }} placeholder="{{ $field['placeholder'] ?? '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] @error($field['name']) border-red-500 @enderror" value="{{ old($field['name'], $field['value'] ?? '') }}" @if(isset($field['min'])) min="{{ $field['min'] }}" @endif>
                                    @error($field['name'])<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                @endif
                            </div>
                            @elseif($field['type'] === 'file')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ $field['label'] }}</label>
                                @if($mode === 'detail')
                                    @if($field['value'] ?? false)
                                        <div class="border border-gray-200 rounded-lg p-2 bg-gray-50">
                                            <img src="{{ $field['value'] }}" alt="Image" class="w-full h-auto max-h-48 rounded object-cover">
                                        </div>
                                    @else
                                        <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-500">Tidak ada gambar</div>
                                    @endif
                                @else
                                    @if($field['value'] ?? false)
                                        <div class="mb-3">
                                            <img src="{{ $field['value'] }}" alt="Current" class="w-full h-auto max-h-32 rounded border object-cover">
                                        </div>
                                    @endif
                                    <input type="file" name="{{ $field['name'] }}" accept="{{ $field['accept'] ?? 'image/*' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                                    @error($field['name'])<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                @endif
                                @if(isset($field['hint']))<p class="mt-1 text-xs text-gray-500">{{ $field['hint'] }}</p>@endif
                            </div>
                            @elseif($field['type'] === 'currency')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ $field['label'] }}</label>
                                <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
                                    Rp {{ number_format($field['value'] ?? 0, 0, ',', '.') }}
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endforeach

                @if($mode === 'edit')
                <!-- Action Buttons untuk Edit Mode -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <div class="space-y-3">
                        @foreach($actionButtons as $button)
                        @if($button['type'] === 'submit')
                        <button 
                            type="submit"
                            name="action"
                            value="{{ $button['value'] ?? 'update' }}"
                            class="w-full {{ $button['class'] }} py-3 px-4 rounded-lg font-medium transition-all duration-200"
                        >
                            {{ $button['text'] }}
                        </button>
                        @elseif($button['type'] === 'link')
                        <a href="{{ $button['href'] }}" class="block w-full text-center {{ $button['class'] }} py-3 px-4 rounded-lg font-medium">
                            {{ $button['text'] }}
                        </a>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

    @if($mode === 'edit')
    </form>
    @endif
</div>