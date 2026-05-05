@props(['variant' => 'secondary'])

@php
    if ($variant === 'primary') {
        $classes = 'bg-blue-100 text-blue-900 hover:bg-blue-200';
    } elseif ($variant === 'accent') {
        $classes = 'bg-purple-100 text-purple-900 hover:bg-purple-200';
    } else {
        $classes = 'bg-gray-200 text-gray-900 hover:bg-gray-300';
    }
@endphp

<a {{ $attributes->merge(['class' => 'inline-flex items-center px-4 py-2 rounded text-sm font-medium ' . $classes]) }}>
    {{ $slot }}
</a>