<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 mb-8 md:mb-12">
    @foreach ($berita as $item)
        <div
            class="bg-gray-50 rounded-xl p-6 md:p-8 shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300 h-full flex flex-col">

            <!-- Tanggal -->
            <div class="text-[#2D4F2B] font-bold text-sm mb-3">
                {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('j F Y') }}
            </div>

            <!-- Judul -->
            <h4 class="text-lg md:text-xl font-bold text-[#2D4F2B] mb-4 leading-tight">
                {{ $item->translations[0]->judul }}
            </h4>

            <!-- Deskripsi -->
            <p class="text-gray-600 mb-6 leading-relaxed flex-grow text-sm md:text-base">
                {{ \Illuminate\Support\Str::limit(strip_tags($item->translations[0]->deskripsi), 150, '...') }}
            </p>

            <!-- Tombol -->
            <div class="mt-auto">
                <a href="/berita"
                    class="inline-block bg-[#2D4F2B] hover:bg-green-800 text-white px-6 py-3 rounded-lg font-medium transition-all duration-300 text-sm md:text-base">
                    {{__('beranda.read_more')}}
                </a>
            </div>
        </div>
    @endforeach
</div>
