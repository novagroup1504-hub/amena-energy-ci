@extends('layouts.app')

@section('title', 'Modifier la catégorie')

@section('breadcrumb')
    <a href="{{ route('expense-categories.index') }}" class="hover:text-gray-700">Catégories</a>
    <x-icon name="chevron-right" class="h-4 w-4" />
    <span class="text-gray-700 font-medium">{{ $expenseCategory->name }}</span>
@endsection

@section('content')
    <div class="max-w-lg">
        <x-card title="Modifier la catégorie">
            <form method="POST" action="{{ route('expense-categories.update', $expenseCategory) }}" class="space-y-5"
                data-confirm="Enregistrer les modifications de la catégorie « {{ $expenseCategory->name }} » ?"
                data-confirm-title="Confirmer la modification"
                data-confirm-icon="question"
                data-confirm-btn="Enregistrer">
                @csrf @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nom <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $expenseCategory->name) }}" required maxlength="100"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Type <span class="text-red-500">*</span></label>
                    <select id="type" name="type" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">
                        <option value="route"           {{ old('type', $expenseCategory->type) === 'route' ? 'selected' : '' }}>Frais de route</option>
                        <option value="gasoil"          {{ old('type', $expenseCategory->type) === 'gasoil' ? 'selected' : '' }}>Gasoil</option>
                        <option value="supplementaire"  {{ old('type', $expenseCategory->type) === 'supplementaire' ? 'selected' : '' }}>Dépense supplémentaire</option>
                    </select>
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" id="active" name="active" value="1"
                        {{ old('active', $expenseCategory->active) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-gray-300 text-accent">
                    <label for="active" class="text-sm text-gray-700">Catégorie active</label>
                </div>

                <div class="flex gap-3 pt-2">
                    <x-btn type="submit" icon="check">Enregistrer</x-btn>
                    <x-btn href="{{ route('expense-categories.index') }}" variant="secondary">Annuler</x-btn>
                </div>
            </form>
        </x-card>
    </div>
@endsection
