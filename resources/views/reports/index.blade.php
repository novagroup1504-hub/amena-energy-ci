@extends('layouts.app')

@section('title', 'Rapports')

@section('content')
    <div class="mb-6 flex items-start justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Rapports financiers</h2>
            <p class="mt-1 text-sm text-muted">Synthèse et exports des données financières.</p>
        </div>
        <button type="button" onclick="window.print()"
            class="no-print shrink-0 inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold text-white"
            style="background: linear-gradient(135deg, #1e3a5f, #2d5a8e);">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Imprimer / PDF
        </button>
    </div>

    {{-- En-tête visible uniquement à l'impression --}}
    <div class="print-only" style="margin-bottom:16px;">
        <h1 style="font-size:18px;font-weight:bold;color:#1e3a5f;margin:0;">Amena Energy CI — Rapport financier</h1>
        <p style="font-size:12px;color:#555;margin:4px 0 0;">
            @isset($citerne)@if($citerne){{ $citerne->nom }} — @endif @endisset
            Période : {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}
        </p>
    </div>

    {{-- Filtre période + citerne --}}
    <form method="GET" action="{{ route('reports.index') }}" class="no-print mb-6 grid grid-cols-2 sm:flex sm:flex-wrap gap-3 sm:items-end">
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
        <x-card title="Exports" class="no-print">
            <div class="space-y-3">
                <p class="text-sm text-muted">Sur iPhone, le plus simple : bouton <strong>Imprimer / PDF</strong> en haut → « Enregistrer dans Fichiers ».</p>

                <a href="{{ route('reports.export-pdf', ['from' => $from, 'to' => $to, 'citerne_id' => $citerneId ?? null]) }}"
                    data-download data-filename="rapport-{{ $from }}-{{ $to }}.pdf"
                    class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors cursor-pointer">
                    <div class="p-2 bg-red-50 rounded-lg">
                        <x-icon name="file-text" class="h-5 w-5 text-red-500" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Enregistrer / Partager le PDF</p>
                        <p class="text-xs text-muted">Ouvre le menu de partage (Enregistrer dans Fichiers, imprimer…)</p>
                    </div>
                    <x-icon name="download" class="h-4 w-4 text-muted ml-auto" />
                </a>

                <a href="{{ route('reports.export-csv', ['from' => $from, 'to' => $to]) }}"
                    data-download data-filename="transports-{{ $from }}-{{ $to }}.csv"
                    class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors cursor-pointer">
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
                    data-download data-filename="resume-financier-{{ $from }}-{{ $to }}.csv"
                    class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors cursor-pointer">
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

    {{-- Tableau récapitulatif complet (comme le cahier manuscrit) --}}
    <x-card>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-gray-900">Tableau récapitulatif</h3>
                <p class="text-xs text-muted">Toutes les opérations de la période, avec avoir cumulé.</p>
            </div>
        </div>

        <div class="overflow-x-auto -mx-5">
            <table class="min-w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-[#1e3a5f] text-white">
                        <th class="px-3 py-2.5 text-left font-semibold whitespace-nowrap">Date</th>
                        <th class="px-3 py-2.5 text-right font-semibold whitespace-nowrap">Transport</th>
                        <th class="px-3 py-2.5 text-right font-semibold whitespace-nowrap">Frais de route</th>
                        <th class="px-3 py-2.5 text-right font-semibold whitespace-nowrap">Gasoil</th>
                        <th class="px-3 py-2.5 text-right font-semibold whitespace-nowrap">Dépenses</th>
                        <th class="px-3 py-2.5 text-right font-semibold whitespace-nowrap">Avoir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($ledger as $row)
                        <tr class="hover:bg-blue-50/40">
                            <td class="px-3 py-2.5 font-medium text-gray-900 whitespace-nowrap">{{ \Carbon\Carbon::parse($row['date'])->format('d/m/Y') }}</td>
                            <td class="px-3 py-2.5 text-right text-gray-900 whitespace-nowrap">{{ $row['transport'] ? number_format($row['transport'], 0, ',', ' ') : '—' }}</td>
                            <td class="px-3 py-2.5 text-right text-red-600 whitespace-nowrap">{{ $row['frais'] ? number_format($row['frais'], 0, ',', ' ') : '—' }}</td>
                            <td class="px-3 py-2.5 text-right text-red-600 whitespace-nowrap">{{ $row['gasoil'] ? number_format($row['gasoil'], 0, ',', ' ') : '—' }}</td>
                            <td class="px-3 py-2.5 text-right text-red-600 whitespace-nowrap">{{ $row['depenses'] ? number_format($row['depenses'], 0, ',', ' ') : '—' }}</td>
                            <td class="px-3 py-2.5 text-right font-bold whitespace-nowrap {{ $row['avoir'] >= 0 ? 'text-green-700' : 'text-red-700' }}">{{ number_format($row['avoir'], 0, ',', ' ') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-10 text-center text-gray-400">
                                Aucune donnée pour cette période.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if (count($ledger))
                    <tfoot>
                        <tr class="bg-gray-100 font-bold text-gray-900 border-t-2 border-gray-300">
                            <td class="px-3 py-3 whitespace-nowrap">TOTAL</td>
                            <td class="px-3 py-3 text-right whitespace-nowrap">{{ number_format($totaux['transport'], 0, ',', ' ') }}</td>
                            <td class="px-3 py-3 text-right whitespace-nowrap">{{ number_format($totaux['frais'], 0, ',', ' ') }}</td>
                            <td class="px-3 py-3 text-right whitespace-nowrap">{{ number_format($totaux['gasoil'], 0, ',', ' ') }}</td>
                            <td class="px-3 py-3 text-right whitespace-nowrap">{{ number_format($totaux['depenses'], 0, ',', ' ') }}</td>
                            <td class="px-3 py-3 text-right whitespace-nowrap {{ $totaux['avoir'] >= 0 ? 'text-green-700' : 'text-red-700' }}">{{ number_format($totaux['avoir'], 0, ',', ' ') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </x-card>

    {{-- En-tête page 2 (impression uniquement) --}}
    <div class="print-only station-break" style="margin-top:16px;">
        <h1 style="font-size:18px;font-weight:bold;color:#1e3a5f;margin:0;">Amena Energy CI — Répartition par station</h1>
        <p style="font-size:12px;color:#555;margin:4px 0 0;">
            @isset($citerne)@if($citerne){{ $citerne->nom }} — @endif @endisset
            Période : {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}
        </p>
    </div>

    {{-- Répartition par station : litres reçus + montant --}}
    <x-card class="mt-6 station-card">
        <div class="mb-4">
            <h3 class="text-base font-bold text-gray-900">Répartition par station</h3>
            <p class="text-xs text-muted">Litres livrés et montant par station sur la période.</p>
        </div>

        <div class="overflow-x-auto -mx-5">
            <table class="min-w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-[#1e3a5f] text-white">
                        <th class="px-3 py-2.5 text-left font-semibold whitespace-nowrap">Station</th>
                        <th class="px-3 py-2.5 text-center font-semibold whitespace-nowrap">Livraisons</th>
                        <th class="px-3 py-2.5 text-right font-semibold whitespace-nowrap">Litres reçus</th>
                        <th class="px-3 py-2.5 text-right font-semibold whitespace-nowrap">Montant (FCFA)</th>
                        <th class="px-3 py-2.5 text-right font-semibold whitespace-nowrap">Part</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($stations as $s)
                        <tr class="hover:bg-blue-50/40">
                            <td class="px-3 py-2.5 font-medium text-gray-900 whitespace-nowrap">{{ $s['name'] }}</td>
                            <td class="px-3 py-2.5 text-center text-gray-600 whitespace-nowrap">{{ $s['livraisons'] }}</td>
                            <td class="px-3 py-2.5 text-right font-semibold text-gray-900 whitespace-nowrap">{{ number_format($s['litres'], 0, ',', ' ') }} L</td>
                            <td class="px-3 py-2.5 text-right text-gray-900 whitespace-nowrap">{{ number_format($s['montant'], 0, ',', ' ') }}</td>
                            <td class="px-3 py-2.5 text-right text-gray-500 whitespace-nowrap">
                                {{ $stationsTotaux['litres'] > 0 ? round($s['litres'] / $stationsTotaux['litres'] * 100) : 0 }}%
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-10 text-center text-gray-400">
                                Aucune livraison de station sur cette période.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if (count($stations))
                    <tfoot>
                        <tr class="bg-gray-100 font-bold text-gray-900 border-t-2 border-gray-300">
                            <td class="px-3 py-3 whitespace-nowrap">TOTAL</td>
                            <td class="px-3 py-3 text-center whitespace-nowrap">{{ $stationsTotaux['livraisons'] }}</td>
                            <td class="px-3 py-3 text-right whitespace-nowrap">{{ number_format($stationsTotaux['litres'], 0, ',', ' ') }} L</td>
                            <td class="px-3 py-3 text-right whitespace-nowrap">{{ number_format($stationsTotaux['montant'], 0, ',', ' ') }}</td>
                            <td class="px-3 py-3 text-right whitespace-nowrap">100%</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </x-card>

    @push('scripts')
    <script>
        // Export fiable multi-plateforme (iPhone PWA inclus).
        // iOS : API de partage native (feuille de partage → Enregistrer dans Fichiers).
        // Android/desktop : téléchargement classique. Secours : affichage dans la page.
        document.querySelectorAll('a[data-download]').forEach(function (el) {
            el.addEventListener('click', async function (e) {
                e.preventDefault();
                e.stopPropagation();

                var url      = el.getAttribute('href');
                var filename = el.getAttribute('data-filename') || 'rapport';

                if (window.NProgress) NProgress.start();

                try {
                    var resp = await fetch(url, { credentials: 'same-origin' });
                    if (!resp.ok) throw new Error('HTTP ' + resp.status);
                    var blob = await resp.blob();
                    var file = new File([blob], filename, { type: blob.type || 'application/octet-stream' });

                    // 1) iOS / Android : feuille de partage native (Enregistrer dans Fichiers)
                    if (navigator.canShare && navigator.canShare({ files: [file] })) {
                        if (window.NProgress) NProgress.done();
                        try { await navigator.share({ files: [file], title: filename }); }
                        catch (err) { /* annulé ou indisponible : on ne force pas Safari */ }
                        return;
                    }

                    // 2) Android / desktop : téléchargement direct
                    var objUrl = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = objUrl;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    setTimeout(function () { URL.revokeObjectURL(objUrl); }, 2000);
                    if (window.NProgress) NProgress.done();
                    if (window.Swal) Swal.fire({
                        icon: 'success', title: 'Enregistré', text: filename,
                        timer: 2500, showConfirmButton: false, toast: true, position: 'top-end'
                    });
                } catch (err) {
                    if (window.NProgress) NProgress.done();
                    // Jamais de redirection vers Safari : on guide vers le bouton Imprimer
                    if (window.Swal) Swal.fire({
                        icon: 'info', title: 'Astuce iPhone',
                        text: 'Utilisez le bouton « Imprimer / PDF » en haut de la page, puis « Enregistrer dans Fichiers ».',
                        confirmButtonColor: '#1e3a5f'
                    });
                }
            });
        });
    </script>
    @endpush
@endsection
