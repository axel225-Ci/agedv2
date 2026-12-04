@props(['disabled' => false, 'error' => false])

@php
$baseClasses = 'w-full rounded-lg text-on-surface bg-surface-container-lowest text-sm px-4 py-2.5 shadow-subtle transition-all duration-subtle ease-out disabled:opacity-50 disabled:cursor-not-allowed';
$stateClasses = $error
    ? 'border-error focus:border-error focus:ring-2 focus:ring-error-container focus:ring-offset-2 dark:focus:ring-offset-surface-container-lowest'
    : 'border-outline-variant hover:border-outline focus:border-primary focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 dark:focus:ring-offset-surface-container-lowest focus:outline-none';
@endphp

<input @disabled($disabled) {{ $attributes->merge(['class' => "{$baseClasses} border {$stateClasses}"]) }}>
