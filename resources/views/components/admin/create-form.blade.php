<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\components\admin\create-form.blade.php -->
@props([
    'title' => 'Create Data',
    'description' => '',
    'formAction' => null,
    'method' => 'POST',
    'formSections' => [],
    'sidebarSections' => [],
    'actionButtons' => [],
    'mode' => 'create', // ✅ 'create', 'edit', 'detail'
    'editRoute' => null, // ✅ untuk mode detail
    'backRoute' => null
])

<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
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

    @if($mode !== 'detail')
    <!-- Form for Create/Edit Mode -->
    <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($method !== 'POST')
            @method($method)
        @endif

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
                                        @if($mode !== 'detail' && ($field['required'] ?? false))
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    @if($mode === 'detail')
                                        <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
                                            {{ $field['value'] ?? '-' }}
                                        </div>
                                    @else
                                        <input
                                            type="text"
                                            name="{{ $field['name'] }}"
                                            id="{{ $field['name'] }}"
                                            {{ ($field['required'] ?? false) ? 'required' : '' }}
                                            placeholder="{{ $field['placeholder'] ?? '' }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all @error($field['name']) border-red-500 @enderror"
                                            value="{{ old($field['name'], $field['value'] ?? '') }}"
                                            @if(isset($field['maxlength'])) maxlength="{{ $field['maxlength'] }}" @endif
                                        >
                                        @error($field['name'])
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    @endif
                                    @if(isset($field['hint']))
                                        <p class="mt-1 text-xs text-gray-500">{{ $field['hint'] }}</p>
                                    @endif
                                </div>

                            @elseif($field['type'] === 'textarea')
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ $field['label'] }}
                                        @if($mode !== 'detail' && ($field['required'] ?? false))
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    @if($mode === 'detail')
                                        <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
                                            {{ $field['value'] ?? '-' }}
                                        </div>
                                    @else
                                        <textarea
                                            name="{{ $field['name'] }}"
                                            id="{{ $field['name'] }}"
                                            rows="{{ $field['rows'] ?? 3 }}"
                                            {{ ($field['required'] ?? false) ? 'required' : '' }}
                                            placeholder="{{ $field['placeholder'] ?? '' }}"
                                            class="text-justify w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all resize-none @error($field['name']) border-red-500 @enderror"
                                            @if(isset($field['maxlength'])) maxlength="{{ $field['maxlength'] }}" @endif
                                        >{{ old($field['name'], $field['value'] ?? '') }}</textarea>
                                        @error($field['name'])
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    @endif
                                    @if(isset($field['hint']))
                                        <p class="mt-1 text-xs text-gray-500">{{ $field['hint'] }}</p>
                                    @endif
                                </div>

                            @elseif($field['type'] === 'number')
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ $field['label'] }}
                                        @if($mode !== 'detail' && ($field['required'] ?? false))
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    @if($mode === 'detail')
                                        <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
                                            {{ $field['value'] ?? '0' }}
                                        </div>
                                    @else
                                        <input
                                            type="number"
                                            name="{{ $field['name'] }}"
                                            id="{{ $field['name'] }}"
                                            {{ ($field['required'] ?? false) ? 'required' : '' }}
                                            placeholder="{{ $field['placeholder'] ?? '' }}"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all @error($field['name']) border-red-500 @enderror"
                                            value="{{ old($field['name'], $field['value'] ?? '') }}"
                                            @if(isset($field['min'])) min="{{ $field['min'] }}" @endif
                                            @if(isset($field['max'])) max="{{ $field['max'] }}" @endif
                                            @if(isset($field['step'])) step="{{ $field['step'] }}" @endif
                                        >
                                        @error($field['name'])
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    @endif
                                </div>

                            @elseif($field['type'] === 'select')
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ $field['label'] }}
                                        @if($mode !== 'detail' && ($field['required'] ?? false))
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    @if($mode === 'detail')
                                        <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
                                            {{ $field['display_value'] ?? $field['value'] ?? '-' }}
                                        </div>
                                    @else
                                        <select
                                            name="{{ $field['name'] }}"
                                            id="{{ $field['name'] }}"
                                            {{ ($field['required'] ?? false) ? 'required' : '' }}
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all @error($field['name']) border-red-500 @enderror"
                                        >
                                            <option value="">{{ $field['placeholder'] ?? 'Pilih...' }}</option>
                                            @if(isset($field['options']))
                                                @foreach($field['options'] as $value => $label)
                                                <option value="{{ $value }}" {{ old($field['name'], $field['value'] ?? '') == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error($field['name'])
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    @endif
                                </div>

                            @elseif($field['type'] === 'file')
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ $field['label'] }}
                                        @if($mode !== 'detail' && ($field['required'] ?? false))
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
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
                                        <!-- Show current image if exists (for edit mode) -->
                                        @if($field['value'] ?? false)
                                            <div class="mb-4">
                                                <p class="text-sm font-medium text-gray-700 mb-2">Gambar saat ini:</p>
                                                <div class="relative inline-block">
                                                    <img src="{{ $field['value'] }}" alt="Current Image" class="w-48 h-32 object-cover rounded-lg border shadow-sm">
                                                    <div class="absolute top-2 right-2">
                                                        <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                                            Current
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Upload Area -->
                                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#2D4F2B] transition-colors">
                                            <div id="{{ $field['name'] }}-preview" class="hidden">
                                                <img id="{{ $field['name'] }}-img" src="" alt="Preview" class="mx-auto h-32 w-full object-cover rounded-lg border mb-4">
                                                <button type="button" onclick="removeImage('{{ $field['name'] }}')" class="text-sm text-red-600 hover:text-red-800">
                                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                    Hapus Gambar
                                                </button>
                                            </div>
                                            <div id="{{ $field['name'] }}-placeholder">
                                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <div class="text-sm text-gray-600">
                                                    <label for="{{ $field['name'] }}" class="cursor-pointer">
                                                        <span class="text-[#2D4F2B] font-medium hover:text-[#1E3A1C]">Klik untuk upload</span>
                                                        <span> atau drag & drop</span>
                                                    </label>
                                                    @if(isset($field['hint']))
                                                        <p class="text-xs text-gray-500 mt-1">{{ $field['hint'] }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                            <input
                                                type="file"
                                                name="{{ $field['name'] }}"
                                                id="{{ $field['name'] }}"
                                                accept="{{ $field['accept'] ?? 'image/*' }}"
                                                {{ ($field['required'] ?? false) ? 'required' : '' }}
                                                class="hidden"
                                                onchange="previewImage(event, '{{ $field['name'] }}')"
                                            >
                                        </div>
                                        @error($field['name'])
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    @endif
                                </div>

                                <!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\components\admin\create-form.blade.php -->

<!-- Tambahkan setelah field type 'file' -->
@elseif($field['type'] === 'dynamic_list')
<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ $field['label'] }}
        @if($mode !== 'detail' && ($field['required'] ?? false))
            <span class="text-red-500">*</span>
        @endif
    </label>
    
    @if($mode === 'detail')
        <!-- Detail Mode - Show as list -->
        @if(is_array($field['value']) && count($field['value']) > 0)
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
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
            </div>
        @else
            <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-500">
                Tidak ada data
            </div>
        @endif
    @else
        <!-- Create/Edit Mode - Dynamic inputs -->
        <div id="{{ $field['name'] }}_container" class="space-y-3">
            @php
                $existingValues = old($field['name'], $field['value'] ?? []);
                $minItems = $field['min_items'] ?? 1;
                $maxItems = $field['max_items'] ?? 10;
                
                // Ensure we have at least min_items
                if (count($existingValues) < $minItems) {
                    $existingValues = array_pad($existingValues, $minItems, '');
                }
            @endphp
            
            @foreach($existingValues as $index => $value)
                <div class="dynamic-list-item flex items-center gap-3" data-index="{{ $index }}">
                    <div class="flex-1">
                        <input
                            type="text"
                            name="{{ $field['name'] }}[{{ $index }}]"
                            placeholder="{{ $field['placeholder'] ?? 'Masukkan ' . strtolower($field['label']) }}"
                            value="{{ $value }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all @error($field['name'].'.'.$index) border-red-500 @enderror"
                            {{ ($index === 0 && ($field['required'] ?? false)) ? 'required' : '' }}
                        >
                        @error($field['name'].'.'.$index)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        @if($index === 0)
                            <!-- Add Button (only on first item) -->
                            <button
                                type="button"
                                onclick="addDynamicListItem('{{ $field['name'] }}_container', '{{ $field['name'] }}', '{{ $field['placeholder'] ?? '' }}', {{ $maxItems }})"
                                class="p-2 bg-green-100 text-green-600 hover:bg-green-200 rounded-lg transition-colors"
                                title="Tambah item"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                            </button>
                        @endif
                        
                        @if($index >= $minItems)
                            <!-- Remove Button (only for items beyond minimum) -->
                            <button
                                type="button"
                                onclick="removeDynamicListItem(this)"
                                class="p-2 bg-red-100 text-red-600 hover:bg-red-200 rounded-lg transition-colors"
                                title="Hapus item"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
        @if(isset($field['hint']))
            <p class="mt-1 text-xs text-gray-500">{{ $field['hint'] }}</p>
        @endif
        
        <!-- General error for the field -->
        @error($field['name'])
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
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

                            @elseif($field['type'] === 'currency')
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $field['label'] }}</label>
                                    <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
                                        Rp {{ number_format($field['value'] ?? 0, 0, ',', '.') }}
                                    </div>
                                </div>
                            @elseif($field['type'] === 'text_justify')
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">
                                        {{ $field['label'] }}
                                    </label>
                                    <div class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-900 text-justify leading-relaxed">
                                        {!! nl2br(e($field['value'])) !!}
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
                            <!-- Reuse field types dari main content -->
                            @if($field['type'] === 'text')
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $field['label'] }} @if($mode !== 'detail' && ($field['required'] ?? false))<span class="text-red-500">*</span>@endif</label>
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
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $field['label'] }} @if($mode !== 'detail' && ($field['required'] ?? false))<span class="text-red-500">*</span>@endif</label>
                                    @if($mode === 'detail')
                                        <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">{{ number_format($field['value'] ?? 0) }}</div>
                                    @else
                                        <input type="number" name="{{ $field['name'] }}" {{ ($field['required'] ?? false) ? 'required' : '' }} placeholder="{{ $field['placeholder'] ?? '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] @error($field['name']) border-red-500 @enderror" value="{{ old($field['name'], $field['value'] ?? '') }}" @if(isset($field['min'])) min="{{ $field['min'] }}" @endif>
                                        @error($field['name'])<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                    @endif
                                </div>
 

@elseif($field['type'] === 'select')
<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ $field['label'] }}
        @if($mode !== 'detail' && ($field['required'] ?? false))
            <span class="text-red-500">*</span>
        @endif
    </label>
    @if($mode === 'detail')
        <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900">
            {{ $field['display_value'] ?? $field['value'] ?? '-' }}
        </div>
    @else
        <select
            name="{{ $field['name'] }}"
            id="{{ $field['name'] }}"
            {{ ($field['required'] ?? false) ? 'required' : '' }}
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all @error($field['name']) border-red-500 @enderror"
        >
            <option value="">{{ $field['placeholder'] ?? 'Pilih...' }}</option>
            @if(isset($field['options']))
                @foreach($field['options'] as $value => $label)
                <option value="{{ $value }}" {{ old($field['name'], $field['value'] ?? '') == $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
                @endforeach
            @endif
        </select>
        @error($field['name'])
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    @endif
    @if(isset($field['hint']))
        <p class="mt-1 text-xs text-gray-500">{{ $field['hint'] }}</p>
    @endif
</div>

@elseif($field['type'] === 'checkbox')
<div>
    @if($mode === 'detail')
        <!-- Detail Mode - Show selected categories -->
        @if(isset($field['selected_values']) && count($field['selected_values']) > 0)
            <div class="space-y-2">
                @foreach($field['selected_values'] as $selectedValue)
                    <div class="flex items-center p-3 bg-green-50 border border-green-200 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-green-800">{{ $selectedValue['label'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-500">
                Tidak ada kategori dipilih
            </div>
        @endif
    @else
        <!-- Create/Edit Mode - Show checkboxes -->
        <div class="space-y-3">
            @if(isset($field['options']))
                @foreach($field['options'] as $option)
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input
                                id="{{ $option['name'] }}_{{ $option['value'] }}"
                                name="{{ $option['name'] }}"
                                type="checkbox"
                                value="{{ $option['value'] }}"
                                {{ in_array($option['value'], old(str_replace('[]', '', $option['name']), $field['selected'] ?? [])) ? 'checked' : '' }}
                                class="focus:ring-[#2D4F2B] h-4 w-4 text-[#2D4F2B] border-gray-300 rounded"
                            >
                        </div>
                        <div class="ml-3">
                            <label for="{{ $option['name'] }}_{{ $option['value'] }}" class="text-sm font-medium text-gray-700 cursor-pointer">
                                {{ $option['label'] }}
                            </label>
                            @if(isset($option['description']))
                                <p class="text-xs text-gray-500 mt-1">{{ $option['description'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        @error(str_replace('[]', '', $field['options'][0]['name'] ?? 'checkbox'))
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    @endif

    @if(isset($field['hint']))
        <p class="mt-1 text-xs text-gray-500">{{ $field['hint'] }}</p>
    @endif
</div>
                           @elseif($field['type'] === 'file')
<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">
        {{ $field['label'] }}
        @if($mode !== 'detail' && ($field['required'] ?? false))
            <span class="text-red-500">*</span>
        @endif
    </label>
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
        <!-- Show current image if exists (for edit mode) -->
        @if($field['value'] ?? false)
            <div class="mb-4">
                <p class="text-sm font-medium text-gray-700 mb-2">Gambar saat ini:</p>
                <div class="relative inline-block">
                    <img src="{{ $field['value'] }}" alt="Current Image" class="w-48 h-32 object-cover rounded-lg border shadow-sm">
                    <div class="absolute top-2 right-2">
                        <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                            Current
                        </span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Upload Area -->
        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#2D4F2B] transition-colors">
            <div id="{{ $field['name'] }}-preview" class="hidden">
                <img id="{{ $field['name'] }}-img" src="" alt="Preview" class="mx-auto h-32 w-full object-cover rounded-lg border mb-4">
                <button type="button" onclick="removeImage('{{ $field['name'] }}')" class="text-sm text-red-600 hover:text-red-800">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus Gambar
                </button>
            </div>
            <div id="{{ $field['name'] }}-placeholder">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="text-sm text-gray-600">
                    <label for="{{ $field['name'] }}" class="cursor-pointer">
                        <span class="text-[#2D4F2B] font-medium hover:text-[#1E3A1C]">Klik untuk upload</span>
                        <span> atau drag & drop</span>
                    </label>
                    @if(isset($field['hint']))
                        <p class="text-xs text-gray-500 mt-1">{{ $field['hint'] }}</p>
                    @endif
                </div>
            </div>
            <input
                type="file"
                name="{{ $field['name'] }}"
                id="{{ $field['name'] }}"
                accept="{{ $field['accept'] ?? 'image/*' }}"
                {{ ($field['required'] ?? false) ? 'required' : '' }}
                class="hidden"
                onchange="previewImage(event, '{{ $field['name'] }}')"
            >
        </div>
        @error($field['name'])
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    @endif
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

                @if($mode !== 'detail')
                <!-- Action Buttons untuk Create/Edit Mode -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <div class="space-y-3">
                        @foreach($actionButtons as $button)
                        @if($button['type'] === 'submit')
                        <button
                            type="submit"
                            name="action"
                            value="{{ $button['value'] ?? '' }}"
                            class="w-full {{ $button['class'] }} py-3 px-4 rounded-lg font-medium transition-all duration-200"
                        >
                            {{ $button['text'] }}
                        </button>
                        @elseif($button['type'] === 'link')
                        <a href="{{ $button['href'] }}" class="block w-full text-center {{ $button['class'] }} py-3 px-4 rounded-lg font-medium">{{ $button['text'] }}</a>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

    @if($mode !== 'detail')
    </form>
    @endif
</div>

<!-- Update bagian JavaScript di bawah component: -->

<script>
// Image Preview Function
function previewImage(event, fieldName) {
    const file = event.target.files[0];
    if (file) {
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('File yang dipilih bukan gambar');
            event.target.value = '';
            return;
        }

        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file terlalu besar. Maksimal 2MB');
            event.target.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(fieldName + '-img').src = e.target.result;
            document.getElementById(fieldName + '-preview').classList.remove('hidden');
            document.getElementById(fieldName + '-placeholder').classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
}

// Remove Image Function
function removeImage(fieldName) {
    document.getElementById(fieldName).value = '';
    document.getElementById(fieldName + '-preview').classList.add('hidden');
    document.getElementById(fieldName + '-placeholder').classList.remove('hidden');
}

// Sidebar Image Preview Function
function previewSidebarImage(event, fieldName) {
    const file = event.target.files[0];
    if (file) {
        if (!file.type.startsWith('image/')) {
            alert('File yang dipilih bukan gambar');
            event.target.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file terlalu besar. Maksimal 2MB');
            event.target.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(fieldName + '_sidebar-img').src = e.target.result;
            document.getElementById(fieldName + '_sidebar-preview').classList.remove('hidden');
            document.getElementById(fieldName + '_sidebar-placeholder').classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
}

// Remove Sidebar Image Function
function removeSidebarImage(fieldName) {
    document.getElementById(fieldName).value = '';
    document.getElementById(fieldName + '_sidebar-preview').classList.add('hidden');
    document.getElementById(fieldName + '_sidebar-placeholder').classList.remove('hidden');
}

// Text Formatting Functions
function formatText(fieldName, command) {
    const textarea = document.getElementById(fieldName);
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const selectedText = textarea.value.substring(start, end);

    let formattedText = '';
    switch(command) {
        case 'bold':
            formattedText = `**${selectedText}**`;
            break;
        case 'italic':
            formattedText = `*${selectedText}*`;
            break;
        case 'underline':
            formattedText = `__${selectedText}__`;
            break;
    }

    textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
    textarea.focus();
    textarea.setSelectionRange(start + formattedText.length, start + formattedText.length);
}

function insertList(fieldName) {
    const textarea = document.getElementById(fieldName);
    const start = textarea.selectionStart;
    const listText = '\n• Item 1\n• Item 2\n• Item 3\n';

    textarea.value = textarea.value.substring(0, start) + listText + textarea.value.substring(start);
    textarea.focus();
}

// Auto resize textareas
document.addEventListener('DOMContentLoaded', function() {
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    });

    // Drag & Drop functionality
    const uploadAreas = document.querySelectorAll('[id$="-placeholder"]');

    uploadAreas.forEach(area => {
        const fieldId = area.id.replace('-placeholder', '');
        const fileInput = document.getElementById(fieldId);
        const uploadContainer = area.parentElement;

        if (fileInput && uploadContainer) {
            // Prevent default drag behaviors
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                uploadContainer.addEventListener(eventName, preventDefaults, false);
                document.body.addEventListener(eventName, preventDefaults, false);
            });

            // Highlight drop area when item is dragged over it
            ['dragenter', 'dragover'].forEach(eventName => {
                uploadContainer.addEventListener(eventName, () => {
                    uploadContainer.classList.add('border-[#2D4F2B]', 'bg-green-50');
                });
            });

            ['dragleave', 'drop'].forEach(eventName => {
                uploadContainer.addEventListener(eventName, () => {
                    uploadContainer.classList.remove('border-[#2D4F2B]', 'bg-green-50');
                });
            });

            // Handle dropped files
            uploadContainer.addEventListener('drop', (e) => {
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    previewImage({ target: fileInput }, fieldId);
                }
            });
        }
    });
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

// Dynamic List Functions
function addDynamicListItem(containerId, fieldName, placeholder, maxItems) {
    const container = document.getElementById(containerId);
    const items = container.querySelectorAll('.dynamic-list-item');
    
    if (items.length >= maxItems) {
        alert(`Maksimal ${maxItems} item yang dapat ditambahkan`);
        return;
    }
    
    const newIndex = items.length;
    const newItem = createDynamicListItem(fieldName, newIndex, placeholder, true);
    
    container.appendChild(newItem);
    
    // Focus on new input
    const newInput = newItem.querySelector('input');
    if (newInput) {
        newInput.focus();
    }
    
    // Update add button visibility
    updateAddButtonVisibility(containerId, maxItems);
}

function removeDynamicListItem(button) {
    const item = button.closest('.dynamic-list-item');
    const container = item.parentElement;
    const containerId = container.id;
    const maxItems = parseInt(container.getAttribute('data-max-items') || '10');
    
    item.remove();
    
    // Re-index remaining items
    reindexDynamicListItems(container);
    
    // Update add button visibility
    updateAddButtonVisibility(containerId, maxItems);
}

function createDynamicListItem(fieldName, index, placeholder, showRemove = true) {
    const div = document.createElement('div');
    div.className = 'dynamic-list-item flex items-center gap-3';
    div.setAttribute('data-index', index);
    
    div.innerHTML = `
        <div class="flex-1">
            <input
                type="text"
                name="${fieldName}[${index}]"
                placeholder="${placeholder}"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#2D4F2B] focus:border-[#2D4F2B] transition-all"
            >
        </div>
        <div class="flex gap-2">
            ${index === 0 ? `
                <button
                    type="button"
                    onclick="addDynamicListItem('${fieldName}_container', '${fieldName}', '${placeholder}', 10)"
                    class="p-2 bg-green-100 text-green-600 hover:bg-green-200 rounded-lg transition-colors"
                    title="Tambah item"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </button>
            ` : ''}
            ${showRemove ? `
                <button
                    type="button"
                    onclick="removeDynamicListItem(this)"
                    class="p-2 bg-red-100 text-red-600 hover:bg-red-200 rounded-lg transition-colors"
                    title="Hapus item"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            ` : ''}
        </div>
    `;
    
    return div;
}

function reindexDynamicListItems(container) {
    const items = container.querySelectorAll('.dynamic-list-item');
    const fieldNameMatch = container.id.match(/(.+)_container$/);
    if (!fieldNameMatch) return;
    
    const fieldName = fieldNameMatch[1];
    
    items.forEach((item, index) => {
        item.setAttribute('data-index', index);
        
        const input = item.querySelector('input');
        if (input) {
            input.name = `${fieldName}[${index}]`;
            
            // Update required attribute
            if (index === 0) {
                input.setAttribute('required', '');
            } else {
                input.removeAttribute('required');
            }
        }
        
        // Update add button onclick (only on first item)
        const addButton = item.querySelector('button[onclick*="addDynamicListItem"]');
        if (addButton && index === 0) {
            const placeholder = input.placeholder || '';
            addButton.setAttribute('onclick', `addDynamicListItem('${fieldName}_container', '${fieldName}', '${placeholder}', 10)`);
        }
    });
}

function updateAddButtonVisibility(containerId, maxItems) {
    const container = document.getElementById(containerId);
    const items = container.querySelectorAll('.dynamic-list-item');
    const addButton = container.querySelector('button[onclick*="addDynamicListItem"]');
    
    if (addButton) {
        if (items.length >= maxItems) {
            addButton.style.display = 'none';
        } else {
            addButton.style.display = 'block';
        }
    }
}

// Initialize dynamic lists on page load
document.addEventListener('DOMContentLoaded', function() {
    // Set max-items attribute for containers
    const containers = document.querySelectorAll('[id$="_container"]');
    containers.forEach(container => {
        // Try to extract max items from add button onclick
        const addButton = container.querySelector('button[onclick*="addDynamicListItem"]');
        if (addButton) {
            const onclickAttr = addButton.getAttribute('onclick');
            const maxItemsMatch = onclickAttr.match(/,\s*(\d+)\s*\)/);
            if (maxItemsMatch) {
                container.setAttribute('data-max-items', maxItemsMatch[1]);
            }
        }
    });
});
</script>
