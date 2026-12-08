@props(['title' => null, 'class' => ''])

<div {{ $attributes->class("bg-white rounded-lg shadow-sm border border-gray-200 $class") }}>
    @if ($title)
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700">{{ $title }}</h3>
        </div>
    @endif
    <div class="p-5">
        {{ $slot }}
    </div>
</div>
