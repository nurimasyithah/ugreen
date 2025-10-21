@foreach ($produk as $item)
    <div class="product-card bg-white rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden h-100"
        data-category="{{ $item->kategori[0]->translations[0]->nama }}">
        <div class="mb-4 p-4 pb-0">
            <img src="{{ $item->image_url }}" alt="{{ $item->translations[0]->nama ?? '' }}"
                class="w-full h-60 object-cover rounded-lg">
        </div>
        <div class="px-4 pb-4">
            <div class="mb-2">
                <span class="bg-green-700 text-white text-xs font-semibold px-2 py-1 rounded">
                    {{ $item->kategori[0]->translations[0]->nama ?? 'Kategori' }}
                </span>
            </div>
            <h3 class="text-lg font-bold text-[#2D4F2B] mb-2 line-clamp-2">{{ $item->translations[0]->nama }}</h3>
            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $item->translations[0]->deskripsi }}</p>
            <div class="flex items-center justify-between">
                <div class="flex flex-col">
                    <span class="text-lg font-bold text-red-600">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                </div>
                <div class="flex gap-2">
                    @auth
                        <a href="{{ route('produk.show', ['id' => $item->id]) }}"
                            class="bg-[#2D4F2B] hover:bg-green-800 text-white px-3 py-2 rounded-lg text-xs font-medium transition-all duration-300">
                            Detail
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-[#2D4F2B] hover:bg-green-800 text-white px-3 py-2 rounded-lg text-xs font-medium transition-all duration-300">
                            Detail
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
@endforeach
