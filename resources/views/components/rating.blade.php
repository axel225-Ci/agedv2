@props([
    'value' => 0,
    'showCount' => false,
    'count' => 0,
    'size' => 'md',
])

@php
$sizeClasses = match($size) {
    'sm' => 'w-3.5 h-3.5',
    'md' => 'w-4 h-4',
    'lg' => 'w-5 h-5',
    default => 'w-4 h-4',
};

$numericValue = (float) $value;
$fullStars = (int) floor($numericValue);
$hasHalfStar = ($numericValue - $fullStars) >= 0.5;
$emptyStars = max(0, 5 - $fullStars - ($hasHalfStar ? 1 : 0));
@endphp

<div {{ $attributes->merge(['class' => "inline-flex items-center gap-0.5"]) }} role="img" aria-label="Note de {{ $numericValue }} sur 5">
    <div class="flex items-center gap-0.5" aria-hidden="true">
        @for($i = 0; $i < $fullStars; $i++)
            <x-lucide-star class="{{ $sizeClasses }} text-secondary fill-secondary" />
        @endfor
        
        @if($hasHalfStar)
            <x-lucide-star-half class="{{ $sizeClasses }} text-secondary fill-secondary" />
        @endif
        
        @for($i = 0; $i < $emptyStars; $i++)
            <x-lucide-star class="{{ $sizeClasses }} text-outline-variant" />
        @endfor
    </div>
    
    @if($showCount && $count > 0)
        <span class="text-sm text-on-surface-variant ml-1">({{ $count }})</span>
    @endif
</div>
