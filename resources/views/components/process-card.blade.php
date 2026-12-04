@props([
    'step' => '',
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

<x-card {{ $attributes->merge(['class' => 'relative h-full p-md group hover:shadow-elevated hover:-translate-y-1 transition-all duration-default ease-out flex flex-col']) }} variant="lowest" shadow="subtle">
    <div class="space-y-md flex flex-col justify-between h-full flex-grow">
        <div class="flex items-center justify-between">
            <span class="font-label-sm text-label-sm text-primary font-medium">{{ $step }}</span>
            <div class="flex h-12 w-12 items-center justify-center rounded-full {{ $colors['bg'] }} {{ $colors['text'] }} border {{ $colors['border'] }} shrink-0 group-hover:scale-105 transition-transform duration-default ease-out">
                <x-icon :name="$icon" class="w-5 h-5" aria-hidden="true" />
            </div>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant flex-grow">
            {{ $description }}
        </p>
    </div>
</x-card>
