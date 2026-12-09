@extends('layouts.app')

@section('title', 'Rapports')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Rapports financiers</h2>
        <p class="mt-1 text-sm text-muted">Synthèse et exports des données financières.</p>
    </div>

    {{-- Filtre période + citerne --}}
    <form method="GET" action="{{ route('reports.index') }}" class="mb-6 grid grid-cols-2 sm:flex sm:flex-wrap gap-3 sm:items-end">
        <div>
            <label class="block text-xs font-medium text-muted mb-1">Du</label>
            <input type="date" name="from" value="{{ $from }}"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-base py-2.5">
        </div>
        <div>
            <label class="block text-xs font-medium text-muted mb-1">Au</label>
            <input type="date" name="to" value="{{ $to }}"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-base py-2.5">
        </div>
        @isset($citernes)
        <div class="col-span-2 sm:col-auto">
            <label class="block text-xs font-medium text-muted mb-1">Citerne</label>
            <select name="citerne_id"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-base py-2.5">
                <option value="">Toutes les citernes</option>
                @foreach($citernes as $c)
                    <option value="{{ $c->id }}" {{ (string)$citerneId === (string)$c->id ? 'selected' : '' }}>
                        {{ $c->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        @endisset
        <div class="col-span-2 sm:col-auto">
            <x-btn type="submit" variant="secondary" icon="filter" class="w-full sm:w-auto justify-center">Filtrer</x-btn>
        </div>
    </form>

    @isset($citerne)
        @if($citerne)
        <div class="mb-4 inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-sm font-medium">
            <x-icon name="truck" class="h-4 w-4" />
            Rapport filtré : {{ $citerne->nom }}
        </div>
        @endif
    @endisset

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        {{-- Résumé financier --}}
        <x-card title="Résumé financier">
            <table class="w-full text-sm">
                <tbody class="divide-y divide-gray-100">
                    <tr>
                        <td class="py-2 text-gray-700">Total transports (validés)</td>
                        <td class="py-2 text-right font-medium text-gray-900">{{ formatFcfa($resume['total_transports']) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-700">− Frais de route</td>
                        <td class="py-2 text-right font-medium text-red-600">{{ formatFcfa($resume['frais_route']) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-700">− Gasoil</td>
                        <td class="py-2 text-right font-medium text-red-600">{{ formatFcfa($resume['gasoil']) }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 text-gray-700">− Dépenses supplémentaires</td>
                        <td class="py-2 text-right font-medium text-red-600">{{ formatFcfa($resume['depenses_supp']) }}</td>
                    </tr>
                    <tr class="border-t-2 border-gray-300">
                        <td class="py-3 font-bold text-gray-900 text-base">AVOIR</td>
                        <td class="py-3 text-right font-bold text-base {{ $resume['avoir'] >= 0 ? 'text-green-700' : 'text-red-700' }}">
                            {{ formatFcfa($resume['avoir']) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </x-card>

        {{-- Exports --}}
        <x-card title="Exports">
            <div class="space-y-3">
                <p class="text-sm text-muted">Téléchargez les données pour la période sélectionnée.</p>

                <a href="{{ route('reports.export-pdf', ['from' => $from, 'to' => $to, 'citerne_id' => $citerneId ?? null]) }}"
                    class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                    <div class="p-2 bg-red-50 rounded-lg">
                        <x-icon name="file-text" class="h-5 w-5 text-red-500" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Rapport financier PDF</p>
                        <p class="text-xs text-muted">Synthèse avec détail des transports</p>
                    </div>
                    <x-icon name="download" class="h-4 w-4 text-muted ml-auto" />
                </a>

                <a href="{{ route('reports.export-csv', ['from' => $from, 'to' => $to]) }}"
                    class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                    <div class="p-2 bg-green-50 rounded-lg">
                        <x-icon name="filter" class="h-5 w-5 text-green-500" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Transports CSV</p>
                        <p class="text-xs text-muted">Détail des allocations par station</p>
                    </div>
                    <x-icon name="download" class="h-4 w-4 text-muted ml-auto" />
                </a>

                <a href="{{ route('reports.export-financial-csv', ['from' => $from, 'to' => $to]) }}"
                    class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                    <div class="p-2 bg-blue-50 rounded-lg">
                        <x-icon name="bar-chart-2" class="h-5 w-5 text-blue-500" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Résumé financier CSV</p>
                        <p class="text-xs text-muted">Avoir et décomposition des dépenses</p>
                    </div>
                    <x-icon name="download" class="h-4 w-4 text-muted ml-auto" />
                </a>
            </div>
        </x-card>
    </div>
@endsection
