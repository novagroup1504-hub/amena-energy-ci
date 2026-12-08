@props(['label', 'value', 'icon' => null, 'color' => 'blue', 'trend' => null])

@php
    $styles = [
        'blue'   => ['bg' => 'bg-blue-50',   'text' => 'text-blue-600',   'border' => 'border-l-4 border-blue-500'],
        'green'  => ['bg' => 'bg-green-50',  'text' => 'text-green-600',  'border' => 'border-l-4 border-green-500'],
        'red'    => ['bg' => 'bg-red-50',    'text' => 'text-red-600',    'border' => 'border-l-4 border-red-500'],
        'yellow' => ['bg' => 'bg-yellow-50', 'text' => 'text-yellow-600', 'border' => 'border-l-4 border-yellow-500'],
        'gold'   => ['bg' => 'bg-amber-50',  'text' => 'text-amber-600',  'border' => 'border-l-4 border-amber-500'],
        'indigo' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'border-l-4 border-indigo-500'],
    ];
    $s = $styles[$color] ?? $styles['blue'];
@endphp

<div class="bg-white rounded-xl shadow-sm border border-gray-200 {{ $s['border'] }} p-5 flex items-start gap-4 card-hover animate-fade-in-up">
    @if ($icon)
        <div class="p-2.5 rounded-xl {{ $s['bg'] }} {{ $s['text'] }} shrink-0">
            <x-icon :name="$icon" class="h-5 w-5" />
        </div>
    @endif
    <div class="min-w-0 flex-1">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 truncate">{{ $label }}</p>
        <p class="mt-1 text-2xl font-black text-gray-900 truncate">{{ $value }}</p>
        @if ($trend)
            <p class="mt-1 text-xs text-gray-400">{{ $trend }}</p>
        @endif
    </div>
</div>
