@props(['color' => 'gray', 'size' => 'sm'])

@php
    $colors = [
        'gray'   => 'bg-gray-100 text-gray-700 ring-1 ring-gray-200',
        'green'  => 'bg-green-50 text-green-700 ring-1 ring-green-200',
        'red'    => 'bg-red-50 text-red-700 ring-1 ring-red-200',
        'yellow' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200',
        'blue'   => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200',
        'indigo' => 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200',
        'gold'   => 'bg-amber-50 text-amber-800 ring-1 ring-amber-300',
    ];
    $sizes = [
        'xs' => 'px-1.5 py-0.5 text-xs',
        'sm' => 'px-2.5 py-0.5 text-xs',
        'md' => 'px-3 py-1 text-sm',
    ];
    $cls = ($colors[$color] ?? $colors['gray']) . ' ' . ($sizes[$size] ?? $sizes['sm']);
@endphp

<span {{ $attributes->class("inline-flex items-center rounded-full font-semibold $cls") }}>
    {{ $slot }}
</span>
