@props(['title' => null, 'class' => '', 'headerClass' => ''])

<div {{ $attributes->class("bg-white rounded-xl shadow-sm border border-gray-200 card-hover $class") }}>
    @if ($title)
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between {{ $headerClass }}">
            <h3 class="text-sm font-semibold text-gray-800">{{ $title }}</h3>
            @isset($actions)
                <div class="flex items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif
    <div class="p-5">
        {{ $slot }}
    </div>
</div>
