<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">Pesanan Terbaru</h3>
            <a href="/admin/orders" class="text-sm font-medium text-green-600 hover:text-green-700">Lihat Semua</a>
        </div>
        <div class="space-y-4">
            <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:bg-gray-50">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="text-green-600 font-semibold text-sm">#001</span>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-gray-900">Essential Oil Premium</p>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Lunas</span>
                    </div>
                    <p class="text-sm text-gray-600">Ahmad Naufal • Rp 175.000</p>
                </div>
            </div>

            <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:bg-gray-50">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="text-blue-600 font-semibold text-sm">#002</span>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-gray-900">Crude Oil Premium</p>
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Pending</span>
                    </div>
                    <p class="text-sm text-gray-600">Sari Ramadhani • Rp 95.000</p>
                </div>
            </div>

            <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:bg-gray-50">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="text-purple-600 font-semibold text-sm">#003</span>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-gray-900">Lavender Essential Oil</p>
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Urgent</span>
                    </div>
                    <p class="text-sm text-gray-600">M. Fauzi • Rp 165.000</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">Produk Terlaris</h3>
            <a href="/admin/products" class="text-sm font-medium text-green-600 hover:text-green-700">Lihat Semua</a>
        </div>
        <div class="space-y-4">
            <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:bg-gray-50">
                <img src="{{ asset('images/product-premium.png') }}" alt="Essential Oil Premium" class="w-12 h-12 rounded-lg object-cover">
                <div class="flex-1">
                    <p class="font-semibold text-gray-900">Essential Oil Premium</p>
                    <div class="flex items-center gap-4 mt-1">
                        <p class="text-sm text-gray-600">156 terjual</p>
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: 78%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:bg-gray-50">
                <img src="{{ asset('images/product-organic.png') }}" alt="Crude Oil Premium" class="w-12 h-12 rounded-lg object-cover">
                <div class="flex-1">
                    <p class="font-semibold text-gray-900">Crude Oil Premium</p>
                    <div class="flex items-center gap-4 mt-1">
                        <p class="text-sm text-gray-600">134 terjual</p>
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: 67%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 hover:bg-gray-50">
                <img src="{{ asset('images/Lavender-oil.png') }}" alt="Lavender Oil" class="w-12 h-12 rounded-lg object-cover">
                <div class="flex-1">
                    <p class="font-semibold text-gray-900">Lavender Essential Oil</p>
                    <div class="flex items-center gap-4 mt-1">
                        <p class="text-sm text-gray-600">89 terjual</p>
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div class="bg-purple-600 h-2 rounded-full" style="width: 45%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>