@props(['averageRating' => 0, 'totalRatings' => 0, 'size' => 'sm', 'showText' => true])

@if($totalRatings > 0)
    <div class="flex items-center space-x-2">
        <x-rating-stars 
            :rating="$averageRating" 
            :size="$size === 'sm' ? 'w-4 h-4' : ($size === 'md' ? 'w-5 h-5' : 'w-6 h-6')" />
        
        @if($showText)
            <span class="text-sm text-gray-600">
                {{ number_format($averageRating, 1) }} ({{ $totalRatings }} avis)
            </span>
        @endif
    </div>
@endif 