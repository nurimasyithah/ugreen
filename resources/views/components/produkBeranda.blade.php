<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 md:gap-8 mb-8 md:mb-12">
    <!-- Product Card 1 -->
    @foreach ($produk as $item)
        <div
            class="bg-white border border-gray-200 rounded-xl p-6 shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300 h-full flex flex-col">
            <div class="mb-4">
                <img src="{{ $item->image_url }}" alt="{{ $item->translations[0]->nama }}"
                    class="w-full h-48 md:h-56 object-cover rounded-lg">
            </div>
            <h4 class="text-lg md:text-xl font-bold text-green-700 mb-3">{{ $item->translations[0]->nama }}</h4>
            <p class="text-gray-600 leading-relaxed flex-grow text-sm md:text-base">
                {{ $item->translations[0]->deskripsi }}
            </p>
        </div>
    @endforeach
</div>