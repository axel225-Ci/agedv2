@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center w-full min-h-[44px] ps-3 pe-4 py-2.5 border-l-4 border-primary text-start font-label-md text-sm font-semibold text-primary bg-primary/10 rounded-r-xl focus:outline-none focus:ring-2 focus:ring-primary/50 transition-colors duration-default'
            : 'flex items-center w-full min-h-[44px] ps-3 pe-4 py-2.5 border-l-4 border-transparent text-start font-label-md text-sm font-medium text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low dark:hover:bg-surface-container rounded-r-xl focus:outline-none focus:ring-2 focus:ring-primary/50 transition-colors duration-default';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if($active ?? false) aria-current="page" @endif>
    {{ $slot }}
</a>
