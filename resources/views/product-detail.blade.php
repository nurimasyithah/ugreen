<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\product-detail.blade.php -->
@extends('layouts.app')

@section('title', 'Essential Oil Premium Nilam - PT UGREEN')

@section('content')
    <!-- Product Detail Section -->
    <div class="mt-28 bg-gray-50">
        <div class="container mx-auto px-4 max-w-6xl">

            <!-- Product Main Info -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8">

                    <!-- Product Image -->
                    <div class="space-y-4">
                        <div class="aspect-square bg-gray-100 h-fit rounded-xl overflow-hidden">
                            <img src="{{ asset($produk->image_url) }}" alt="Essential Oil Premium Nilam"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="space-y-6">
                        <!-- Category Badge -->
                        <div>

                            <span
                                class="inline-block bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-sm font-semibold ml-2">
                                {{ $produk->kategori[0]->translations[0]->nama}}
                            </span>

                        </div>

                        <!-- Product Title -->
                        <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-900">
                            {{ $produk->translations[0]->nama ?? __('product.product_detail.name_not_available') }}
                        </h1>

                        <!-- Price -->
                        <div class="flex items-baseline gap-4">
                            <span class="text-lg font-medium text-gray-600">{{ __('product.product_detail.price_label') }}</span>
                            <span class="text-3xl md:text-4xl font-bold text-red-600">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Description -->
                        <div class="prose prose-gray max-w-none">
                            <p class="text-gray-700 leading-relaxed">
                                {{ $produk->translations[0]->deskripsi ?? __('product.product_detail.description_not_available') }}
                            </p>
                        </div>

                        <!-- Key Features -->
                        <div class="bg-green-50 rounded-xl p-6">
                            <h3 class="text-lg font-bold text-green-800 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ __('product.product_detail.benefits_title') }}
                            </h3>
                            <div class="space-y-3">
                                @php
                                    $manfaat = $produk->translations[0]->manfaat ?? null;
                                    $manfaatArray = is_array($manfaat) ? $manfaat : explode(', ', $manfaat ?? '');
                                    $manfaatArray = array_filter($manfaatArray); // Remove empty values
                                @endphp

                                @if(!empty($manfaatArray))
                                    @foreach($manfaatArray as $item)
                                        <div class="flex items-start gap-3">
                                            <div class="flex-shrink-0 w-2 h-2 bg-green-600 rounded-full mt-2"></div>
                                            <span class="text-green-700 leading-relaxed">{{ trim($item) }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="flex items-start gap-3">
                                        <div class="flex-shrink-0">
                                            <svg class="w-5 h-5 text-green-600 mt-0.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <span class="text-green-700 italic">{{ __('product.product_detail.benefits_not_available') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>


                        <!-- Quantity & Purchase -->
                        <div class="border-t pt-6">
                            <div class="flex items-center gap-4 mb-6">
                                <label class="text-sm font-medium text-gray-700">{{ __('product.product_detail.quantity_ordered') }}:</label>
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button type="button" class="px-3 py-2 hover:bg-gray-100 transition-colors duration-300"
                                        onclick="decreaseQty()">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 12H4" />
                                        </svg>
                                    </button>
                                    <input type="number" id="quantity" value="1" min="1" max="25"
                                        class="w-16 px-3 py-2 text-center border-x border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <button type="button" class="px-3 py-2 hover:bg-gray-100 transition-colors duration-300"
                                        onclick="increaseQty()">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>
                                <span class="text-sm text-gray-500">{{__('product.product_detail.stock_label')}} <span class="font-semibold text-green-600">{{
                                        $produk->stok }} </span> {{__('product.product_detail.in_stock')}}</span>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col sm:flex-row gap-4">
                            <button onclick="beliSekarang()"
                                class="flex-1 bg-green-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-green-700 transition-colors duration-300 flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.595"/>
                                </svg>
                                {{ __('product.product_detail.buy_now_button') }}
                            </button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Related Products -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-16">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">{{ __('product.product_detail.related_products_title') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($produkTerbaru as $data)
                        <div
                            class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-lg transition-all duration-300 cursor-pointer group">
                            <div class="relative">
                                <img src="{{ asset($data->image_url) }}" alt="{{ $data->translations[0]->nama ?? 'Produk' }}"
                                    class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">

                            </div>
                            <div class="p-4">
                                <h4 class="font-semibold text-gray-900">{{ $data->translations[0]->nama }}</h4>
                                <div class="flex justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="text-red-600 font-bold"> Rp
                                            {{ number_format($data->harga, 0, ',', '.') }}</span>
                                    </div>
                                    <a href="{{ route('produk.show', $data->id) }}"
                                        class="block p-4 text-center text-green-600 rounded-xl">
                                        {{__('product.product_detail.view_detail_button')}}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        function decreaseQty() {
            const input = document.getElementById('quantity');
            const currentValue = parseInt(input.value);
            if (currentValue > 1) {
                input.value = currentValue - 1;
            }
        }

        function increaseQty() {
            const input = document.getElementById('quantity');
            const currentValue = parseInt(input.value);
            const maxStock = 25; // Static stock limit
            if (currentValue < maxStock) {
                input.value = currentValue + 1;
            }
        }

        function updateTotal() {
            const quantity = parseInt(document.getElementById('quantity').value);
            const basePrice = {{ $produk->harga }};
            const total = quantity * basePrice;

            // Update total jika ada display total price
            const totalElement = document.getElementById('totalPrice');
            if (totalElement) {
                totalElement.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }
        }

        // Allow manual input but validate
        document.getElementById('quantity').addEventListener('input', function() {
            const input = this;
            const value = parseInt(input.value);
            const maxStock = {{ $produk->stok ?? 25 }};

            if (value < 1 || isNaN(value)) {
                input.value = 1;
            } else if (value > maxStock) {
                input.value = maxStock;
            }

            updateTotal();
        });

        async function beliSekarang() {
            const quantity = parseInt(document.getElementById('quantity').value);
            const produkId = {{ $produk->id }};
            const harga = {{ $produk->harga }};
            const totalHarga = quantity * harga;

            // Show loading state
            const button = event.target;
            const originalText = button.innerHTML;
            button.disabled = true;
            button.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ __('product.product_detail.processing_text') }}
            `;

            try {
                // Buat transaksi terlebih dahulu
                const response = await fetch('{{ route("transaksi.create") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        produk_id: produkId,
                        jumlah: quantity,
                        harga: totalHarga
                    })
                });

                const result = await response.json();

                if (result.success) {
                    // Jika transaksi berhasil, redirect ke WhatsApp
                    const namaProduk = '{{ $produk->translations[0]->nama ?? "Produk" }}';
                    const nomorWA = '6281366662725';

                    const message = `Halo, saya ingin memesan:\n\n` +
              `*${namaProduk}*\n` +
              `{{ __('product.product_detail.quantity_ordered') }}: ${quantity} \n` +
              `{{ __('product.product_detail.price_label') }}: Rp ${harga.toLocaleString('id-ID')}\n` +
              `{{ __('product.product_detail.total_label') }}: Rp ${totalHarga.toLocaleString('id-ID')}\n` +
              `ID : ${result.transaksi_id}\n\n` +
              `{{ __('product.product_detail.whatsapp_closing') }}`;

                    const whatsappUrl = `https://wa.me/${nomorWA}?text=${encodeURIComponent(message)}`;
                    // Tampilkan SweetAlert success
                    Swal.fire({
                        title: '{{ __('product.product_detail.transaction_success_title') }}',
                        html: `
                            <div class="text-left">
                                <div class="bg-gray-50 p-4 rounded-lg mb-4">
                                    <p><strong>{{ __('product.product_detail.product_label') }}</strong> ${namaProduk}</p>
                                    <p><strong>{{ __('product.product_detail.quantity_ordered') }}</strong> ${quantity} </p>
                                    <p><strong>{{ __('product.product_detail.total_label') }}</strong> Rp ${totalHarga.toLocaleString('id-ID')}</p>
                                </div>
                                <p class="text-sm text-gray-600">{{ __('product.product_detail.whatsapp_redirect_message') }}</p>
                            </div>
                        `,
                        icon: 'success',
                        confirmButtonText: '{{ __('product.product_detail.continue_whatsapp_button') }}',
                        confirmButtonColor: '#25D366',
                        cancelButtonText: '{{ __('product.product_detail.close_button') }}',
                        showCancelButton: true,
                        cancelButtonColor: '#6b7280',
                        width: '500px',
                        customClass: {
                            confirmButton: 'swal-whatsapp-btn',
                            cancelButton: 'swal-cancel-btn'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Buka WhatsApp jika user klik "Lanjut ke WhatsApp"
                            window.open(whatsappUrl, '_blank');
                        }
                    });


                    // Reset button
                    button.disabled = false;
                    button.innerHTML = originalText;
                } else {
                    throw new Error(result.message || '{{ __('product.product_detail.error_creating_transaction') }}');
                }

            } catch (error) {
                console.error('Error:', error);
                alert('{{ __('product.product_detail.error_occurred') }}: ' + error.message);

                // Reset button
                button.disabled = false;
                button.innerHTML = originalText;
            }
        }

        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });

            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('border-green-500', 'text-green-600', 'active');
                button.classList.add('border-transparent', 'text-gray-500');
            });

            // Show selected tab content
            document.getElementById(tabName + '-tab').classList.remove('hidden');

            // Add active class to clicked button
            event.target.classList.remove('border-transparent', 'text-gray-500');
            event.target.classList.add('border-green-500', 'text-green-600', 'active');
        }

        // Image gallery functionality
        document.addEventListener('DOMContentLoaded', function () {
            const thumbnails = document.querySelectorAll('[alt*="View"], [alt="Main View"]');
            const mainImage = document.querySelector('.aspect-square img');

            thumbnails.forEach(thumb => {
                thumb.addEventListener('click', function () {
                    // Remove active border from all thumbnails
                    thumbnails.forEach(t => {
                        t.parentElement.classList.remove('border-green-500');
                        t.parentElement.classList.add('border-transparent');
                    });

                    // Add active border to clicked thumbnail
                    this.parentElement.classList.add('border-green-500');
                    this.parentElement.classList.remove('border-transparent');

                    // Update main image
                    mainImage.src = this.src;
                    mainImage.alt = this.alt;
                });
            });
        });
    </script>
@endsection
