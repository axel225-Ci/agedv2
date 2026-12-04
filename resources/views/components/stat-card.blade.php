@props(['value', 'label', 'icon' => null])

<div class="flex flex-col items-center md:items-start text-center md:text-left px-md">
    @if($icon)
        <x-icon :name="$icon" class="w-5 h-5 text-primary/70 mb-1" aria-hidden="true" />
    @endif
    <div class="font-display text-display text-primary font-bold leading-none tabular-nums">{{ $value }}</div>
    <div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mt-1">{{ $label }}</div>
</div>
