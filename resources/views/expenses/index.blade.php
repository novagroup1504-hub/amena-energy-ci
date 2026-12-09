@extends('layouts.app')

@section('title', 'Dépenses')

@section('header_actions')
    @can('expense.create')
        <x-btn href="{{ route('expenses.create') }}" icon="plus" size="sm">Nouvelle dépense</x-btn>
    @endcan
@endsection

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Dépenses</h2>
        <p class="mt-1 text-sm text-muted">Frais de route, gasoil et dépenses supplémentaires.</p>
    </div>

    @if ($expenses->isEmpty())
        <x-card>
            <x-empty-state
                icon="credit-card"
                title="Aucune dépense enregistrée"
                description="Ajoutez la première dépense pour commencer le suivi financier."
                action-label="Nouvelle dépense"
                action-href="{{ route('expenses.create') }}"
            />
        </x-card>
    @else
        <x-card>
            <div class="overflow-x-auto -mx-5 -my-5">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Catégorie</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Description</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Montant</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($expenses as $expense)
                            @php
                                $typeColors = ['route' => 'blue', 'gasoil' => 'yellow', 'supplementaire' => 'indigo'];
                                $typeLabels = ['route' => 'Route', 'gasoil' => 'Gasoil', 'supplementaire' => 'Supplément'];
                                $type = $expense->category->type ?? 'supplementaire';
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3 text-sm text-gray-900">{{ formatDate($expense->date) }}</td>
                                <td class="px-5 py-3 text-sm text-gray-900">{{ $expense->category->name ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    <x-badge :color="$typeColors[$type]">{{ $typeLabels[$type] }}</x-badge>
                                </td>
                                <td class="px-5 py-3 text-sm text-muted max-w-xs truncate">{{ $expense->description ?: '—' }}</td>
                                <td class="px-5 py-3 text-sm font-medium text-right text-gray-900">{{ formatFcfa($expense->amount) }}</td>
                                <td class="px-5 py-3 text-right">
                                    @can('expense.edit')
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <a href="{{ route('expenses.edit', $expense) }}" title="Modifier"
                                                data-confirm="Modifier cette dépense du {{ formatDate($expense->date) }} ({{ formatFcfa($expense->amount) }}) ?"
                                                data-confirm-href="true"
                                                data-confirm-title="Modifier la dépense"
                                                data-confirm-icon="question"
                                                data-confirm-btn="Oui, modifier"
                                                class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-blue-600 bg-blue-50 hover:bg-blue-100 active:scale-90 transition">
                                                <x-icon name="edit" class="h-4 w-4" />
                                            </a>
                                            <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="inline"
                                                data-confirm="Supprimer la dépense « {{ $expense->category->name ?? 'Dépense' }} » de {{ formatFcfa($expense->amount) }} ?"
                                                data-confirm-title="Supprimer la dépense"
                                                data-confirm-btn="Oui, supprimer"
                                                data-confirm-color="#dc2626">
                                                @csrf @method('DELETE')
                                                <button type="submit" title="Supprimer"
                                                    class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 active:scale-90 transition">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($expenses->hasPages())
                <div class="mt-4 px-5">{{ $expenses->links() }}</div>
            @endif
        </x-card>
    @endif
@endsection
