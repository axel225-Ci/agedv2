@props([
    'type' => 'info',
    'dismissible' => false,
])

@php
$typeClasses = match ($type) {
    'success' => 'bg-tertiary-container text-on-tertiary-container border-tertiary-container',
    'error' => 'bg-error-container text-on-error-container border-error-container',
    'warning' => 'bg-secondary-container text-on-secondary-container border-secondary-container',
    'info' => 'bg-primary-container/20 text-on-surface border-primary-container',
    default => 'bg-primary-container/20 text-on-surface border-primary-container',
};

$baseClass = "rounded-xl border shadow-subtle p-md font-body-md $typeClasses";

$iconName = match($type) {
    'success' => 'check_circle',
    'error' => 'error',
    'warning' => 'warning',
    default => 'info',
};
@endphp

@if($dismissible)
    <div {{ $attributes->merge(['x-data' => '{ show: true }', 'x-show' => 'show', 'x-cloak' => true, 'x-transition' => true, 'class' => 'flex items-start justify-between space-x-sm transition-opacity duration-default ' . $baseClass]) }}>
        <div class="flex items-start gap-sm flex-1">
            <x-icon :name="$iconName" class="w-5 h-5 shrink-0" />
            <div class="flex-1">{{ $slot }}</div>
        </div>
        <button type="button" x-on:click="show = false" class="shrink-0 opacity-80 hover:opacity-100 transition-opacity p-xs rounded-lg hover:bg-on-surface/10" aria-label="Fermer">
            <x-icon name="close" class="w-4.5 h-4.5" />
        </button>
    </div>
@else
    <div {{ $attributes->merge(['class' => 'flex items-start gap-sm ' . $baseClass]) }}>
        <x-icon :name="$iconName" class="w-5 h-5 shrink-0" />
        <div class="flex-1">{{ $slot }}</div>
    </div>
@endif
