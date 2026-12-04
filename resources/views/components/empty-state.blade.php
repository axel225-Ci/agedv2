@props([
    'icon' => 'inbox',
    'title' => 'Aucune donnée disponible',
    'description' => null,
    'actionUrl' => null,
    'actionLabel' => null,
    'actionIcon' => null,
    'variant' => 'primary',
])

@php
$iconWrapperClasses = match($variant) {
    'primary' => 'bg-primary-50 dark:bg-primary/10 text-primary border border-primary/20',
    'secondary' => 'bg-secondary-50 dark:bg-secondary/10 text-secondary border border-secondary/20',
    'tertiary' => 'bg-tertiary-50 dark:bg-tertiary/10 text-tertiary border border-tertiary/20',
    default => 'bg-surface-container-low text-on-surface-variant border border-outline-variant',
};
@endphp

<div {{ $attributes->merge(['class' => 'text-center py-10 md:py-14 px-margin-mobile max-w-md mx-auto flex flex-col items-center justify-center']) }}>
    <div class="w-16 h-16 rounded-2xl {{ $iconWrapperClasses }} flex items-center justify-center mb-md shadow-subtle">
        <x-icon :name="$icon" class="w-8 h-8" aria-hidden="true" />
    </div>
    
    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2 font-semibold">
        {{ $title }}
    </h3>
    
    @if($description)
        <p class="font-body-sm text-body-sm text-on-surface-variant mb-6 text-center leading-relaxed">
            {{ $description }}
        </p>
    @endif

    @if($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-primary text-on-primary font-label-md text-label-md rounded-lg shadow-subtle hover:bg-primary-600 hover:-translate-y-0.5 hover:shadow-default active:translate-y-0 active:scale-[0.99] transition-all duration-subtle ease-out focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 dark:focus:ring-offset-surface-container-lowest">
            @if($actionIcon)
                <x-icon :name="$actionIcon" class="w-4.5 h-4.5" aria-hidden="true" />
            @endif
            <span>{{ $actionLabel }}</span>
        </a>
    @endif

    @if($slot->isNotEmpty())
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>
