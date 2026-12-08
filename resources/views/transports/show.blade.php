@extends('layouts.app')

@section('title', 'Transport du ' . formatDate($transport->date))

@section('breadcrumb')
    <a href="{{ route('transports.index') }}" class="hover:text-gray-700">Transports</a>
    <x-icon name="chevron-right" class="h-4 w-4" />
    <span class="text-gray-700 font-medium">{{ formatDate($transport->date) }}</span>
@endsection

@section('header_actions')
    @php
        $canEditTransport = auth()->user()->hasRole('admin') || ($transport->isDraft() && $transport->created_at >= now()->subHours(24));
        $canDeleteTransport = auth()->user()->hasRole('admin') || $transport->created_at >= now()->subHours(24);
    @endphp
    <div class="flex flex-wrap items-center gap-2">
        @if ($transport->isDraft())
            <form method="POST" action="{{ route('transports.validate', $transport) }}" class="inline"
                data-confirm="Valider ce transport du {{ formatDate($transport->date) }} ? Cette action est définitive."
                data-confirm-title="Valider le transport"
                data-confirm-btn="Oui, valider"
                data-confirm-icon="question">
                @csrf @method('PATCH')
                <x-btn type="submit" size="sm" icon="check">Valider</x-btn>
            </form>
        @endif
        @if ($canEditTransport)
            <x-btn href="{{ route('transports.edit', $transport) }}" variant="secondary" size="sm" icon="edit"
                data-confirm="Modifier ce transport du {{ formatDate($transport->date) }} ?"
                data-confirm-href="true"
                data-confirm-title="Modifier le transport"
                data-confirm-icon="question"
                data-confirm-btn="Oui, modifier">
                Modifier
            </x-btn>
        @endif
        @if (!$transport->isCancelled() && $canDeleteTransport)
            <form method="POST" action="{{ route('transports.cancel', $transport) }}" class="inline"
                data-confirm="Annuler ce transport du {{ formatDate($transport->date) }} ?"
                data-confirm-title="Annuler le transport"
                data-confirm-btn="Oui, annuler"
                data-confirm-color="#d97706">
                @csrf @method('PATCH')
                <x-btn type="submit" variant="secondary" size="sm" icon="x">Annuler</x-btn>
            </form>
        @endif
        @if ($canDeleteTransport)
            <form method="POST" action="{{ route('transports.destroy', $transport) }}" class="inline"
                data-confirm="Supprimer définitivement ce transport du {{ formatDate($transport->date) }} ?"
                data-confirm-title="Supprimer le transport"
                data-confirm-btn="Oui, supprimer"
                data-confirm-color="#dc2626">
                @csrf @method('DELETE')
                <x-btn type="submit" variant="danger" size="sm" icon="trash">Supprimer</x-btn>
            </form>
        @endif
    </div>
@endsection

@section('content')
    <div class="max-w-3xl space-y-6">

        <x-card title="Informations">
            <dl class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                <div>
                    <dt class="text-muted">Date</dt>
                    <dd class="font-medium text-gray-900">{{ formatDate($transport->date) }}</dd>
                </div>
                <div>
                    <dt class="text-muted">Référence</dt>
                    <dd class="font-medium text-gray-900">{{ $transport->reference ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-muted">Statut</dt>
                    <dd>
                        @php
                            $statusColors = ['draft' => 'yellow', 'validated' => 'green', 'cancelled' => 'red'];
                            $statusLabels = ['draft' => 'Brouillon', 'validated' => 'Validé', 'cancelled' => 'Annulé'];
                        @endphp
                        <x-badge :color="$statusColors[$transport->status] ?? 'gray'">
                            {{ $statusLabels[$transport->status] ?? $transport->status }}
                        </x-badge>
                    </dd>
                </div>
                <div>
                    <dt class="text-muted">Enregistré par</dt>
                    <dd class="font-medium text-gray-900">{{ $transport->creator->name ?? '—' }}</dd>
                </div>
                @if ($transport->isValidated())
                    <div>
                        <dt class="text-muted">Validé par</dt>
                        <dd class="font-medium text-gray-900">{{ $transport->validator->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">Validé le</dt>
                        <dd class="font-medium text-gray-900">{{ formatDate($transport->validated_at) }}</dd>
                    </div>
                @endif
                @if ($transport->notes)
                    <div class="col-span-2">
                        <dt class="text-muted">Notes</dt>
                        <dd class="font-medium text-gray-900">{{ $transport->notes }}</dd>
                    </div>
                @endif
            </dl>
        </x-card>

        <x-card title="Allocations par station">
            <table class="min-w-full divide-y divide-gray-100 -mx-5 w-[calc(100%+2.5rem)]">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Station</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Volume (m³)</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Taux (FCFA/m³)</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Montant</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($transport->allocations as $alloc)
                        <tr>
                            <td class="px-5 py-3 text-sm text-gray-900">{{ $alloc->station->name ?? '—' }}</td>
                            <td class="px-5 py-3 text-sm text-right text-gray-900">{{ number_format($alloc->volume, 0, ',', ' ') }}</td>
                            <td class="px-5 py-3 text-sm text-right text-muted">{{ formatFcfa($alloc->rate_snapshot) }}</td>
                            <td class="px-5 py-3 text-sm font-medium text-right text-gray-900">{{ formatFcfa($alloc->amount) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 font-semibold">
                    <tr>
                        <td colspan="3" class="px-5 py-3 text-sm text-right text-gray-700">Total</td>
                        <td class="px-5 py-3 text-sm text-right text-gray-900">{{ formatFcfa($transport->total_amount) }}</td>
                    </tr>
                </tfoot>
            </table>
        </x-card>

    </div>
@endsection
