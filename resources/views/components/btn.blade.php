@props([
    'variant' => 'primary',
    'size'    => 'md',
    'type'    => 'button',
    'href'    => null,
    'icon'    => null,
])

@php
    $variants = [
        'primary'   => 'bg-gradient-to-r from-[#1e3a5f] to-[#2d5a8e] text-white shadow-sm hover:opacity-90 hover:-translate-y-px focus:ring-[#1e3a5f]',
        'secondary' => 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50 hover:-translate-y-px shadow-sm focus:ring-[#1e3a5f]',
        'danger'    => 'bg-gradient-to-r from-red-600 to-red-500 text-white shadow-sm hover:opacity-90 hover:-translate-y-px focus:ring-red-500',
        'ghost'     => 'text-gray-600 hover:bg-gray-100 focus:ring-[#1e3a5f]',
        'gold'      => 'bg-gradient-to-r from-[#c9a84c] to-[#e8c97a] text-[#1e3a5f] shadow-sm hover:opacity-90 hover:-translate-y-px focus:ring-[#c9a84c]',
    ];
    $sizes = [
        'xs' => 'px-2.5 py-1 text-xs',
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-5 py-2.5 text-base',
    ];
    $base = 'inline-flex items-center gap-2 font-semibold rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-1 transition-all disabled:opacity-50 disabled:cursor-not-allowed';
    $cls = $base . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($cls) }}>
        @if ($icon)<x-icon :name="$icon" class="h-4 w-4" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($cls) }}>
        @if ($icon)<x-icon :name="$icon" class="h-4 w-4" />@endif
        {{ $slot }}
    </button>
@endif
