@props(['type' => 'success', 'message'])

@php
    $styles = [
        'success' => 'bg-green-50 border-green-200 text-green-800',
        'error'   => 'bg-red-50 border-red-200 text-red-700',
        'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-800',
        'info'    => 'bg-blue-50 border-blue-200 text-blue-800',
    ];
    $cls = $styles[$type] ?? $styles['info'];
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="relative flex items-start gap-3 rounded-md border px-4 py-3 text-sm {{ $cls }}"
    role="alert"
>
    <span class="flex-1">{{ $message }}</span>
    <button @click="show = false" class="ml-auto shrink-0 opacity-70 hover:opacity-100 leading-none text-lg">&times;</button>
</div>
