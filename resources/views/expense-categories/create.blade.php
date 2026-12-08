@extends('layouts.app')

@section('title', 'Nouvelle catégorie')

@section('breadcrumb')
    <a href="{{ route('expense-categories.index') }}" class="hover:text-gray-700">Catégories</a>
    <x-icon name="chevron-right" class="h-4 w-4" />
    <span class="text-gray-700 font-medium">Nouvelle catégorie</span>
@endsection

@section('content')
    <div class="max-w-lg">
        <x-card title="Créer une catégorie de dépense">
            <form method="POST" action="{{ route('expense-categories.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nom <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="100"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm
                            @error('name') border-red-500 @enderror">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Type <span class="text-red-500">*</span></label>
                    <select id="type" name="type" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm
                            @error('type') border-red-500 @enderror">
                        <option value="">— Sélectionner —</option>
                        <option value="route" {{ old('type') === 'route' ? 'selected' : '' }}>Frais de route</option>
                        <option value="gasoil" {{ old('type') === 'gasoil' ? 'selected' : '' }}>Gasoil</option>
                        <option value="supplementaire" {{ old('type') === 'supplementaire' ? 'selected' : '' }}>Dépense supplémentaire</option>
                    </select>
                    @error('type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" id="active" name="active" value="1" {{ old('active', '1') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-gray-300 text-accent">
                    <label for="active" class="text-sm text-gray-700">Catégorie active</label>
                </div>

                <div class="flex gap-3 pt-2">
                    <x-btn type="submit" icon="check">Créer</x-btn>
                    <x-btn href="{{ route('expense-categories.index') }}" variant="secondary">Annuler</x-btn>
                </div>
            </form>
        </x-card>
    </div>
@endsection
