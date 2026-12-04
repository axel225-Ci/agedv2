@props([
    'src' => null,
    'name' => 'User',
    'size' => 'md',
    'variant' => 'default',
])

@php
$sizeClasses = match($size) {
    'sm' => 'w-8 h-8 text-sm',
    'md' => 'w-10 h-10 text-base',
    'lg' => 'w-12 h-12 text-lg',
    'xl' => 'w-14 h-14 text-xl',
    '2xl' => 'w-16 h-16 text-2xl',
    default => 'w-10 h-10 text-base',
};

$variantClasses = match($variant) {
    'primary' => 'bg-primary-container/20 text-primary border-primary/30',
    'secondary' => 'bg-secondary/10 text-secondary border-secondary/30',
    'tertiary' => 'bg-tertiary/10 text-tertiary border-tertiary/30',
    default => 'bg-primary-container/20 text-primary border-primary/30',
};

$initial = strtoupper(substr($name, 0, 1));
@endphp

<div {{ $attributes->merge(['class' => "inline-flex items-center justify-center rounded-full border overflow-hidden {$sizeClasses} {$variantClasses}"]) }}>
    @if($src)
        <img src="{{ $src }}" alt="{{ $name }}" class="w-full h-full object-cover" />
    @else
        <span class="font-bold">{{ $initial }}</span>
    @endif
</div>
