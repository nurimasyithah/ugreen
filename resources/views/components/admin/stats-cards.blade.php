<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\components\admin\stats-cards.blade.php -->
@php
    $cardCount = count($cards);
    
    $gridCols = match (true) {
        $cardCount <= 2 => 'grid-cols-1 md:grid-cols-2',
        $cardCount === 3 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
        $cardCount === 4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
        $cardCount === 5 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-5',
        $cardCount === 6 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6',
        default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'
    };
@endphp

<div class="grid {{ $gridCols }} gap-4">
    @foreach($cards as $card)
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 {{ $card['iconBg'] }} rounded-lg flex items-center justify-center">
                        {!! $card['icon'] !!}
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">{{ $card['label'] }}</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $card['value'] }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>