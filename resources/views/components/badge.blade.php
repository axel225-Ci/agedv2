@props([
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
])

@php
$variantClasses = match($variant) {
    'primary' => 'bg-primary-50 dark:bg-primary/15 text-primary-700 dark:text-primary-100 border-primary/30',
    'secondary' => 'bg-secondary-50 dark:bg-secondary/15 text-secondary-800 dark:text-secondary-100 border-secondary/30',
    'tertiary' => 'bg-tertiary-50 dark:bg-tertiary/15 text-tertiary-800 dark:text-tertiary-100 border-tertiary/30',
    'success' => 'bg-tertiary-50 dark:bg-tertiary/15 text-tertiary-800 dark:text-tertiary-100 border-tertiary/30',
    'error' => 'bg-error-50 dark:bg-error/15 text-error-700 dark:text-error-100 border-error/30',
    'neutral' => 'bg-surface-container-low text-on-surface border-outline-variant',
    default => 'bg-primary-50 dark:bg-primary/15 text-primary-700 dark:text-primary-100 border-primary/30',
};

$sizeClasses = match($size) {
    'sm' => 'px-2.5 py-0.5 text-xs',
    'md' => 'px-3 py-1 text-sm',
    'lg' => 'px-4 py-1.5 text-base',
    default => 'px-3 py-1 text-sm',
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border font-medium {$variantClasses} {$sizeClasses}"]) }}>
    @if($icon)
        <x-icon :name="$icon" class="w-3.5 h-3.5 shrink-0" aria-hidden="true" />
    @endif
    {{ $slot }}
</span>
