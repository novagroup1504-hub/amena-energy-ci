@props(['icon' => 'file-text', 'title', 'description' => null, 'actionLabel' => null, 'actionHref' => null])

<div class="flex flex-col items-center justify-center py-16 text-center">
    <div class="p-4 bg-gray-100 rounded-full mb-4">
        <x-icon :name="$icon" class="h-8 w-8 text-gray-400" />
    </div>
    <h3 class="text-sm font-semibold text-gray-700">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 text-sm text-muted max-w-xs">{{ $description }}</p>
    @endif
    @if ($actionLabel && $actionHref)
        <x-btn :href="$actionHref" class="mt-4" size="sm" icon="plus">{{ $actionLabel }}</x-btn>
    @endif
</div>
