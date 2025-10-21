<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    @foreach($others as $item)
        <a href="{{ route('news.detail', $item->id) }}">
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer"
                onclick="openNewsDetail('{{ $item->slug }}')">
                <img src="{{ $item->image_url }}" alt="{{ $item->translations[0]->judul }}"
                    class="w-full h-44 object-cover">
                <div class="p-5">
                    <div class="text-gray-500 text-xs mb-2">{{ $item->created_at->translatedFormat('d F Y') }}</div>
                    <h3 class="text-[#2D4F2B] text-sm md:text-base font-bold leading-tight">
                        {{ $item->translations[0]->judul }}
                    </h3>
                     <p class="text-gray-700 text-xs md:text-sm leading-relaxed my-2">
                        {{ Str::limit($item->translations[0]->deskripsi, 75) }}
                    </p>
                </div>
            </div>
        </a>
    @endforeach
</div>
