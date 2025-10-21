<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\produk\create.blade.php -->
@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
    @php
        // Generate dynamic kategori options dari database
        $kategoriOptions = [];
        if (isset($kategoriList)) {
            foreach ($kategoriList as $kategori) {
                $indonesianTranslation = $kategori->translations->where('bahasa', 'id')->first();
                $englishTranslation = $kategori->translations->where('bahasa', 'en')->first();

                $kategoriOptions[] = [
                    'name' => 'kategori_ids[]',
                    'value' => $kategori->id,
                    'label' => $indonesianTranslation ? $indonesianTranslation->nama : 'Kategori #' . $kategori->id,
                    'description' => $englishTranslation ? $englishTranslation->nama : '',
                ];
            }
        }

        // Fallback jika tidak ada kategori
        if (empty($kategoriOptions)) {
            $kategoriOptions = [
                [
                    'name' => 'kategori_ids[]',
                    'value' => '',
                    'label' => 'Belum ada kategori tersedia',
                    'description' => 'Silakan tambah kategori terlebih dahulu',
                    'disabled' => true
                ]
            ];
        }
    @endphp
    <x-admin.create-form :title="'Tambah Produk Baru'" :description="'Tambahkan produk organik ke katalog PT UGREEN'"
        :back-route="route('admin.produk.index')" :form-action="route('admin.produk.store')" :form-method="'POST'"
        :form-sections="[
                        [
                            'title' => 'Informasi Produk Bahasa Indonesia',
                            'fields' => [
                                [
                                    'type' => 'text',
                                    'name' => 'translations[id][nama]',
                                    'label' => 'Nama Produk (Indonesia)',
                                    'required' => true,
                                    'placeholder' => 'Contoh: Bayam Organik',
                                ],
                                [
                                    'type' => 'textarea',
                                    'name' => 'translations[id][deskripsi]',
                                    'label' => 'Deskripsi Produk (Indonesia)',
                                    'required' => true,
                                    'rows' => 4,
                                    'placeholder' => 'Tuliskan deskripsi lengkap produk dalam bahasa Indonesia...',
                                ],
                                [
                'type' => 'dynamic_list',
                'name' => 'translations[id][manfaat]',
                'label' => 'Manfaat Produk (Indonesia)',
                'required' => true,
                'placeholder' => 'Contoh: Tinggi zat besi',
                'hint' => 'Klik tanda + untuk menambah manfaat lainnya',
                'min_items' => 1,
                'max_items' => 10,
                'value' => [] // akan diisi dari old() atau existing data
            ],
                            ],
                        ],
                        [
                            'title' => 'Informasi Produk Bahasa Inggris',
                            'fields' => [
                                [
                                    'type' => 'text',
                                    'name' => 'translations[en][nama]',
                                    'label' => 'Nama Produk (English)',
                                    'required' => true,
                                    'placeholder' => 'Example: Organic Spinach',
                                ],
                                [
                                    'type' => 'textarea',
                                    'name' => 'translations[en][deskripsi]',
                                    'label' => 'Deskripsi Produk (English)',
                                    'required' => true,
                                    'rows' => 4,
                                    'placeholder' => 'Write detailed product description in English...',
                                ],
                               [
            'type' => 'dynamic_list',
            'name' => 'translations[en][manfaat]',
            'label' => 'Product Benefits (English)',
            'required' => true,
            'placeholder' => 'Example: High in iron',
            'hint' => 'Click + to add more benefits',
            'min_items' => 1,
            'max_items' => 10,
            'value' => []
        ],
                            ],
                        ],
                    ]" :sidebar-sections="[
                        [
                            'title' => 'Detail Produk & Harga',
                            'fields' => [
                                [
                                    'type' => 'number',
                                    'name' => 'harga',
                                    'label' => 'Harga (Rp)',
                                    'required' => true,
                                    'placeholder' => '25000',
                                    'min' => 0,
                                    'step' => 1000,
                                ],
                                [
                                    'type' => 'number',
                                    'name' => 'stok',
                                    'label' => 'Stok',
                                    'required' => true,
                                    'placeholder' => '100',
                                    'min' => 0,
                                ],
                                [
                                    'type' => 'select',
                                    'name' => 'satuan',
                                    'label' => 'Satuan',
                                    'required' => true,
                                    'options' => [
                                        'kg' => 'Kilogram (kg)',
                                        'gram' => 'Gram (g)',
                                        'ikat' => 'Ikat',
                                        'pack' => 'Pack',
                                        'botol' => 'Botol',
                                        'liter' => 'Liter (L)',
                                        'ml' => 'Mililiter (ml)',
                                        'pcs' => 'Pieces (pcs)',
                                    ],
                                ],
                                [
                                    'type' => 'file',
                                    'name' => 'image',
                                    'label' => 'Upload Gambar Produk',
                                    'required' => false,
                                    'accept' => 'image/*',
                                    'help_text' => 'Format: JPG, PNG, WEBP. Maksimal 2MB',
                                ],
                            ],
                        ],
                        [
                            'title' => 'Kategori Produk',
                            'fields' => [
                                [
                                    'type' => 'checkbox',
                                    'label' => 'Pilih Kategori yang Sesuai',
                                    'options' => $kategoriOptions,
                                    'help_text' => 'Pilih satu atau lebih kategori yang sesuai dengan produk'
                                ],
                            ],
                        ],
                    ]" :action-buttons="[
                        [
                            'type' => 'submit',
                            'text' => 'Simpan Produk',
                            'class' => 'bg-[#2D4F2B] text-white hover:bg-[#1E3A1C]',
                            'id' => 'submit-btn',
                        ],
                        [
                            'type' => 'link',
                            'text' => 'Batal',
                            'href' => route('admin.produk.index'),
                            'class' => 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50',
                        ],
                    ]" />

    <!-- Enhanced Error Display -->
    @if (session('error'))
        <div class="mt-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Server Error</h3>
                    <div class="mt-2 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <h4 class="text-red-800 font-semibold mb-2">🐛 Validation Errors:</h4>
            <div class="text-sm text-red-700">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                @if (old())
                    <details class="mt-3">
                        <summary class="cursor-pointer font-medium">Show Form Data</summary>
                        <pre
                            class="bg-red-100 p-2 rounded text-xs overflow-auto mt-2">{{ json_encode(old(), JSON_PRETTY_PRINT) }}</pre>
                    </details>
                @endif
            </div>
        </div>
    @endif

    <!-- Loading State Indicator -->
    <div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 max-w-sm mx-4">
            <div class="flex items-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-600"></div>
                <div class="ml-3">
                    <h3 class="font-semibold">Menyimpan Produk...</h3>
                    <p class="text-sm text-gray-600">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form');
            const submitBtn = document.getElementById('submit-btn');
            const loadingOverlay = document.getElementById('loading-overlay');
            let isSubmitting = false;

            if (form) {
                form.addEventListener('submit', function (e) {
                    // Prevent double submission
                    if (isSubmitting) {
                        e.preventDefault();
                        return false;
                    }

                    console.log('🚀 Form submitting...');
                    isSubmitting = true;

                    // Show loading toast
                    showToast.info('Menyimpan produk...');

                    // Show loading state
                    if (loadingOverlay) loadingOverlay.classList.remove('hidden');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Menyimpan...';
                    }

                    const formData = new FormData(this);
                    const dataObj = {};

                    console.log('📋 Raw form data:');
                    for (let [key, value] of formData.entries()) {
                        console.log(`${key}: ${value}`);

                        // Build nested object untuk better debugging
                        const keys = key.replace(/\]/g, '').split('[');
                        let current = dataObj;

                        for (let i = 0; i < keys.length - 1; i++) {
                            if (!current[keys[i]]) current[keys[i]] = {};
                            current = current[keys[i]];
                        }
                        current[keys[keys.length - 1]] = value;
                    }

                    console.log('📋 Structured data:', JSON.stringify(dataObj, null, 2));

                    // Validate critical fields
                    const requiredFields = [
                        'translations[id][nama]',
                        'translations[en][nama]',
                        'harga',
                        'stok',
                        'satuan'
                    ];

                    const missingFields = requiredFields.filter(field => {
                        const value = formData.get(field);
                        return !value || value.trim() === '';
                    });

                    if (missingFields.length > 0) {
                        console.error('❌ Missing required fields:', missingFields);
                        showToast.error('Field wajib belum diisi: ' + missingFields.join(', '));

                        // Reset submit state
                        isSubmitting = false;
                        if (loadingOverlay) loadingOverlay.classList.add('hidden');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Simpan Produk';
                        }

                        e.preventDefault();
                        return false;
                    }

                    // Additional validation for translations structure
                    if (!dataObj.translations || !dataObj.translations.id || !dataObj.translations.en) {
                        console.error('❌ Invalid translations structure');
                        showToast.error('Error: Struktur form tidak valid. Silakan refresh dan coba lagi.');

                        // Reset submit state
                        isSubmitting = false;
                        if (loadingOverlay) loadingOverlay.classList.add('hidden');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Simpan Produk';
                        }

                        e.preventDefault();
                        return false;
                    }

                    console.log('✅ All validations passed, submitting to server...');

                    // Auto-hide loading after timeout (fallback)
                    setTimeout(() => {
                        if (loadingOverlay) loadingOverlay.classList.add('hidden');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Simpan Produk';
                        }
                        isSubmitting = false;
                    }, 10000); // 10 seconds timeout
                });
            }

            // Handle form errors on page load
            @if ($errors->any() || session('error'))
                console.log('🚨 Form has errors on page load');
                if (loadingOverlay) loadingOverlay.classList.add('hidden');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Simpan Produk';
                }
                isSubmitting = false;
            @endif
                    });
    </script>
@endpush
