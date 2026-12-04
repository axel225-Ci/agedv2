@props([
    'icon' => '',
    'title' => '',
    'description' => '',
    'color' => 'primary', // primary, secondary, tertiary
])

@php
$colorMap = [
    'primary' => ['bg' => 'bg-primary/10', 'text' => 'text-primary', 'border' => 'border-primary/20'],
    'secondary' => ['bg' => 'bg-secondary/10', 'text' => 'text-secondary', 'border' => 'border-secondary/20'],
    'tertiary' => ['bg' => 'bg-tertiary/10', 'text' => 'text-tertiary', 'border' => 'border-tertiary/20'],
];
$colors = $colorMap[$color] ?? $colorMap['primary'];
@endphp

<x-card {{ $attributes->merge(['class' => 'h-full p-md group hover:shadow-elevated hover:-translate-y-1 transition-all duration-default ease-out flex flex-col']) }} variant="lowest" shadow="subtle">
    <div class="flex flex-col items-start gap-sm h-full flex-grow">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $colors['bg'] }} {{ $colors['text'] }} border {{ $colors['border'] }} group-hover:scale-105 transition-transform duration-default ease-out">
            <x-icon :name="$icon" class="w-5 h-5" aria-hidden="true" />
        </div>
        <div class="min-w-0 space-y-xs w-full flex flex-col flex-grow">
            <h3 class="font-headline-sm text-body-sm sm:text-body-md font-semibold text-on-surface leading-snug break-words">{{ $title }}</h3>
            <p class="font-body-sm text-label-sm sm:text-body-sm text-on-surface-variant leading-normal flex-grow">
                {{ $description }}
            </p>
        </div>
    </div>
</x-card>
