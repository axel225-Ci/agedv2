@props([
    'variant' => 'lowest',
    'rounded' => true,
    'shadow' => 'default',
    'border' => true,
])

@php
$bgClass = match ($variant) {
    'lowest' => 'bg-surface-container-lowest',
    'low' => 'bg-surface-container-low',
    'default' => 'bg-surface-container',
    'high' => 'bg-surface-container-high',
    'highest' => 'bg-surface-container-highest',
    'none' => '',
    default => 'bg-surface-container-lowest',
};

$roundedClass = $rounded ? 'rounded-xl' : '';

$shadowClass = match ($shadow) {
    'none' => '',
    'subtle' => 'shadow-subtle',
    'default' => 'shadow-default',
    'elevated' => 'shadow-elevated',
    'floating' => 'shadow-floating',
    default => 'shadow-default',
};

$borderClass = $border ? 'border border-outline-variant' : '';
@endphp

<div {{ $attributes->merge(['class' => implode(' ', array_filter([$bgClass, $roundedClass, $shadowClass, $borderClass]))]) }}>
    {{ $slot }}
</div>
