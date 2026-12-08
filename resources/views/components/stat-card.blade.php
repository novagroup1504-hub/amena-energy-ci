@props(['label', 'value', 'icon' => null, 'color' => 'blue', 'trend' => null])

@php
    $colors = [
        'blue'   => 'bg-blue-50 text-blue-600',
        'green'  => 'bg-green-50 text-green-600',
        'red'    => 'bg-red-50 text-red-600',
        'yellow' => 'bg-yellow-50 text-yellow-600',
        'indigo' => 'bg-indigo-50 text-indigo-600',
    ];
    $iconCls = $colors[$color] ?? $colors['blue'];
@endphp

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 flex items-start gap-4">
    @if ($icon)
        <div class="p-2.5 rounded-lg {{ $iconCls }} shrink-0">
            <x-icon :name="$icon" class="h-5 w-5" />
        </div>
    @endif
    <div class="min-w-0 flex-1">
        <p class="text-xs font-medium text-muted uppercase tracking-wider truncate">{{ $label }}</p>
        <p class="mt-1 text-2xl font-bold text-gray-900 truncate">{{ $value }}</p>
        @if ($trend)
            <p class="mt-1 text-xs text-muted">{{ $trend }}</p>
        @endif
    </div>
</div>
