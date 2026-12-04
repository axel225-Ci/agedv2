@props([
    'variant' => 'primary',
    'size' => 'default',
    'type' => 'button',
    'tag' => 'button',
    'href' => null,
])

@php
$variantClasses = match ($variant) {
    'primary' => 'bg-primary-container text-on-primary border-transparent hover:bg-primary focus:bg-primary focus:ring-primary/50',
    'secondary' => 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container-low focus:bg-surface-container-low focus:ring-primary/50 shadow-subtle',
    'tertiary' => 'bg-tertiary-container text-on-tertiary border-transparent hover:bg-tertiary focus:bg-tertiary focus:ring-tertiary/50',
    'danger' => 'bg-error text-on-error border-transparent hover:bg-error-600 focus:bg-error-600 focus:ring-error-container',
    'ghost' => 'bg-transparent text-on-surface border-transparent hover:bg-surface-container-low focus:bg-surface-container-low focus:ring-outline-variant',
    default => 'bg-primary-container text-on-primary border-transparent hover:bg-primary focus:bg-primary focus:ring-primary/50',
};

$sizeClasses = match ($size) {
    'compact' => 'h-9 px-3.5 text-xs',
    'default' => 'h-11 px-5 text-sm',
    'large' => 'h-12 px-7 text-base',
    default => 'h-11 px-5 text-sm',
};

$baseClasses = 'inline-flex items-center justify-center rounded-lg font-semibold border transition-all duration-subtle ease-out hover:-translate-y-0.5 hover:shadow-default active:translate-y-0 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-surface-container-lowest disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none disabled:shadow-none';

$mergedClass = implode(' ', [$baseClasses, $variantClasses, $sizeClasses]);
@endphp

@if($tag === 'a' || $href)
    <a {{ $attributes->except(['variant', 'size', 'type', 'tag'])->merge(['href' => $href, 'class' => $mergedClass]) }}>
        {{ $slot }}
    </a>
@else
    <{{ $tag }} {{ $attributes->except(['variant', 'size', 'type', 'tag'])->merge(['type' => $type, 'class' => $mergedClass]) }}>
        {{ $slot }}
    </{{ $tag }}>
@endif
