@extends('layouts.app')

@section('title', 'Stations')

@section('header_actions')
    @can('station.create')
        <x-btn href="{{ route('stations.create') }}" icon="plus" size="sm">Nouvelle station</x-btn>
    @endcan
@endsection

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Stations</h2>
        <p class="mt-1 text-sm text-muted">Gérez les stations de distribution configurées dans l'application.</p>
    </div>

    @if ($stations->isEmpty())
        <x-card>
            <x-empty-state
                icon="map-pin"
                title="Aucune station configurée"
                description="Ajoutez la première station pour commencer à saisir des transports."
                action-label="Ajouter une station"
                action-href="{{ route('stations.create') }}"
            />
        </x-card>
    @else
        <x-card>
            <div class="overflow-x-auto -mx-5 -my-5">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nom</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Localisation</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($stations as $station)
                            <tr class="{{ $station->trashed() ? 'opacity-50 bg-gray-50' : 'hover:bg-gray-50' }}">
                                <td class="px-5 py-3 text-sm font-medium text-gray-900">
                                    {{ $station->name }}
                                    @if ($station->trashed())
                                        <x-badge color="gray" class="ml-1">Archivée</x-badge>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-sm text-muted">{{ $station->location ?: '—' }}</td>
                                <td class="px-5 py-3">
                                    @if (!$station->trashed())
                                        <x-badge :color="$station->active ? 'green' : 'yellow'">
                                            {{ $station->active ? 'Active' : 'Inactive' }}
                                        </x-badge>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right">
                                    @if ($station->trashed())
                                        <form method="POST" action="{{ route('stations.restore', $station->id) }}" class="inline"
                                            data-confirm="Restaurer la station « {{ $station->name }} » ?"
                                            data-confirm-title="Restaurer la station"
                                            data-confirm-icon="question"
                                            data-confirm-btn="Oui, restaurer">
                                            @csrf @method('PATCH')
                                            <x-btn variant="ghost" size="xs" type="submit">Restaurer</x-btn>
                                        </form>
                                    @else
                                        <x-btn href="{{ route('stations.edit', $station) }}" variant="ghost" size="xs" icon="edit"
                                            data-confirm="Modifier la station « {{ $station->name }} » ?"
                                            data-confirm-href="true"
                                            data-confirm-title="Modifier la station"
                                            data-confirm-icon="question"
                                            data-confirm-btn="Oui, modifier">
                                            Modifier
                                        </x-btn>
                                        <form method="POST" action="{{ route('stations.destroy', $station) }}" class="inline"
                                            data-confirm="Archiver / supprimer la station « {{ $station->name }} » ?"
                                            data-confirm-title="Archiver la station"
                                            data-confirm-btn="Oui, archiver"
                                            data-confirm-color="#dc2626">
                                            @csrf @method('DELETE')
                                            <x-btn variant="ghost" size="xs" icon="trash" type="submit" class="text-red-600 hover:bg-red-50">Supprimer</x-btn>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($stations->hasPages())
                <div class="mt-4">
                    {{ $stations->links() }}
                </div>
            @endif
        </x-card>
    @endif
@endsection
