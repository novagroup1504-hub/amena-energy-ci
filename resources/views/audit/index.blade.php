@extends('layouts.app')

@section('title', 'Journal d\'audit')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Journal d'audit</h2>
        <p class="mt-1 text-sm text-muted">Traçabilité de toutes les actions sur les données financières.</p>
    </div>

    @if ($logs->isEmpty())
        <x-card>
            <x-empty-state icon="eye" title="Aucune entrée d'audit" description="Les actions apparaîtront ici." />
        </x-card>
    @else
        <x-card>
            <div class="overflow-x-auto -mx-5 -my-5">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Utilisateur</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Événement</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Objet</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($logs as $log)
                            @php
                                $eventColors = [
                                    'created'   => 'green',
                                    'updated'   => 'blue',
                                    'deleted'   => 'red',
                                    'validated' => 'indigo',
                                    'cancelled' => 'yellow',
                                    'restored'  => 'green',
                                    'login'     => 'gray',
                                    'logout'    => 'gray',
                                ];
                                $color = $eventColors[$log->event] ?? 'gray';
                                $modelName = $log->auditable_type ? class_basename($log->auditable_type) : '—';
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3 text-xs text-muted whitespace-nowrap">
                                    {{ $log->created_at?->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-5 py-3 text-sm text-gray-900">{{ $log->user?->name ?? 'Système' }}</td>
                                <td class="px-5 py-3">
                                    <x-badge :color="$color" size="xs">{{ $log->event }}</x-badge>
                                </td>
                                <td class="px-5 py-3 text-sm text-muted">
                                    {{ $modelName }}
                                    @if ($log->auditable_id) <span class="text-xs">#{{ $log->auditable_id }}</span> @endif
                                </td>
                                <td class="px-5 py-3 text-sm text-muted max-w-xs truncate">{{ $log->description ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($logs->hasPages())
                <div class="mt-4 px-5">{{ $logs->links() }}</div>
            @endif
        </x-card>
    @endif
@endsection
