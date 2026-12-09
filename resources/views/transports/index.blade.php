@extends('layouts.app')

@section('title', 'Transports')

@section('header_actions')
    <x-btn href="{{ route('transports.create') }}" icon="plus" size="sm">Nouveau transport</x-btn>
@endsection

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Opérations de transport</h2>
        <p class="mt-1 text-sm text-muted">Enregistrement des livraisons aux stations.</p>
    </div>

    @if ($transports->isEmpty())
        <x-card>
            <x-empty-state
                icon="truck"
                title="Aucun transport enregistré"
                description="Créez la première opération de transport pour démarrer le suivi."
                action-label="Nouveau transport"
                action-href="{{ route('transports.create') }}"
            />
        </x-card>
    @else
        <x-card>
            <div class="overflow-x-auto -mx-5 -my-5">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Référence</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Stations</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($transports as $transport)
                            @php
                                $statusColors = [
                                    'draft'     => 'yellow',
                                    'validated' => 'green',
                                    'cancelled' => 'red',
                                ];
                                $statusLabels = [
                                    'draft'     => 'Brouillon',
                                    'validated' => 'Validé',
                                    'cancelled' => 'Annulé',
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3 text-sm text-gray-900">{{ formatDate($transport->date) }}</td>
                                <td class="px-5 py-3 text-sm text-muted">{{ $transport->reference ?: '—' }}</td>
                                <td class="px-5 py-3 text-sm text-muted">
                                    {{ $transport->allocations->pluck('station.name')->filter()->join(', ') ?: '—' }}
                                </td>
                                <td class="px-5 py-3 text-sm font-medium text-gray-900 text-right">
                                    {{ formatFcfa($transport->total_amount) }}
                                </td>
                                <td class="px-5 py-3">
                                    <x-badge :color="$statusColors[$transport->status] ?? 'gray'">
                                        {{ $statusLabels[$transport->status] ?? $transport->status }}
                                    </x-badge>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    @php
                                        $canEditTransport = auth()->user()->hasRole('admin') || ($transport->isDraft() && $transport->created_at >= now()->subHours(24));
                                        $canDeleteTransport = auth()->user()->hasRole('admin') || $transport->created_at >= now()->subHours(24);
                                    @endphp
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('transports.show', $transport) }}"
                                            title="Voir"
                                            class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-gray-500 bg-gray-100 hover:bg-gray-200 active:scale-90 transition">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                        @if ($canEditTransport)
                                            <a href="{{ route('transports.edit', $transport) }}"
                                                title="Modifier"
                                                data-confirm="Modifier le transport du {{ formatDate($transport->date) }} ?"
                                                data-confirm-href="true"
                                                data-confirm-title="Modifier le transport"
                                                data-confirm-icon="question"
                                                data-confirm-btn="Oui, modifier"
                                                class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-blue-600 bg-blue-50 hover:bg-blue-100 active:scale-90 transition">
                                                <x-icon name="edit" class="h-4 w-4" />
                                            </a>
                                        @endif
                                        @if ($canDeleteTransport)
                                            <form method="POST" action="{{ route('transports.destroy', $transport) }}" class="inline"
                                                data-confirm="Supprimer le transport du {{ formatDate($transport->date) }} ({{ formatFcfa($transport->total_amount) }}) ?"
                                                data-confirm-title="Supprimer le transport"
                                                data-confirm-btn="Oui, supprimer"
                                                data-confirm-color="#dc2626">
                                                @csrf @method('DELETE')
                                                <button type="submit" title="Supprimer"
                                                    class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 active:scale-90 transition">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($transports->hasPages())
                <div class="mt-4 px-5">{{ $transports->links() }}</div>
            @endif
        </x-card>
    @endif
@endsection
