@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-2 pt-1 border-b-2 border-primary font-label-md text-sm font-semibold text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-t-lg transition-all duration-subtle'
            : 'inline-flex items-center px-2 pt-1 border-b-2 border-transparent font-label-md text-sm font-medium text-on-surface-variant hover:text-on-surface hover:border-outline-variant focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-t-lg transition-all duration-subtle';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if($active ?? false) aria-current="page" @endif>
    {{ $slot }}
</a>
