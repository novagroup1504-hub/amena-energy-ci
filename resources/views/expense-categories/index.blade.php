@extends('layouts.app')

@section('title', 'Catégories de dépenses')

@section('header_actions')
    <x-btn href="{{ route('expense-categories.create') }}" icon="plus" size="sm">Nouvelle catégorie</x-btn>
@endsection

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Catégories de dépenses</h2>
        <p class="mt-1 text-sm text-muted">Configurez les types de dépenses disponibles dans l'application.</p>
    </div>

    @if ($categories->isEmpty())
        <x-card>
            <x-empty-state icon="filter" title="Aucune catégorie" description="Ajoutez une catégorie de dépense."
                action-label="Nouvelle catégorie" action-href="{{ route('expense-categories.create') }}" />
        </x-card>
    @else
        <x-card>
            <div class="overflow-x-auto -mx-5 -my-5">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nom</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Statut</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php
                            $typeColors = ['route' => 'blue', 'gasoil' => 'yellow', 'supplementaire' => 'indigo'];
                            $typeLabels = ['route' => 'Frais de route', 'gasoil' => 'Gasoil', 'supplementaire' => 'Supplément'];
                        @endphp
                        @foreach ($categories as $cat)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3 text-sm font-medium text-gray-900">{{ $cat->name }}</td>
                                <td class="px-5 py-3">
                                    <x-badge :color="$typeColors[$cat->type] ?? 'gray'">{{ $typeLabels[$cat->type] ?? $cat->type }}</x-badge>
                                </td>
                                <td class="px-5 py-3">
                                    <x-badge :color="$cat->active ? 'green' : 'gray'">{{ $cat->active ? 'Active' : 'Inactive' }}</x-badge>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('expense-categories.edit', $cat) }}" title="Modifier"
                                            data-confirm="Modifier la catégorie « {{ $cat->name }} » ?"
                                            data-confirm-href="true"
                                            data-confirm-title="Modifier la catégorie"
                                            data-confirm-icon="question"
                                            data-confirm-btn="Oui, modifier"
                                            class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-blue-600 bg-blue-50 hover:bg-blue-100 active:scale-90 transition">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form method="POST" action="{{ route('expense-categories.destroy', $cat) }}" class="inline"
                                            data-confirm="Supprimer la catégorie « {{ $cat->name }} » ?"
                                            data-confirm-title="Supprimer la catégorie"
                                            data-confirm-btn="Oui, supprimer"
                                            data-confirm-color="#dc2626">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="Supprimer"
                                                class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 active:scale-90 transition">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    @endif
@endsection
