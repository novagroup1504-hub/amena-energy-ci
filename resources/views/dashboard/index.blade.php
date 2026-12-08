@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endsection

@section('content')
    {{-- Filtre période --}}
    <form method="GET" action="{{ route('dashboard') }}" class="mb-6 flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-muted mb-1">Du</label>
            <input type="date" name="from" value="{{ $from }}"
                class="rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-muted mb-1">Au</label>
            <input type="date" name="to" value="{{ $to }}"
                class="rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-sm">
        </div>
        <x-btn type="submit" variant="secondary" size="sm" icon="filter">Filtrer</x-btn>
        <a href="{{ route('dashboard') }}" class="text-sm text-muted hover:text-gray-700 self-end pb-1.5">Réinitialiser</a>
    </form>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <x-stat-card
            label="Total Transports"
            :value="formatFcfa($resume['total_transports'])"
            icon="truck"
            color="blue"
            :trend="$nbTransports . ' opération' . ($nbTransports > 1 ? 's' : '')"
        />
        <x-stat-card
            label="Frais de route"
            :value="formatFcfa($resume['frais_route'])"
            icon="map-pin"
            color="yellow"
        />
        <x-stat-card
            label="Gasoil + Dépenses"
            :value="formatFcfa($resume['gasoil'] + $resume['depenses_supp'])"
            icon="credit-card"
            color="red"
        />
        <x-stat-card
            label="Avoir disponible"
            :value="formatFcfa($resume['avoir'])"
            icon="bar-chart-2"
            :color="$resume['avoir'] >= 0 ? 'green' : 'red'"
            :trend="$resume['avoir'] < 0 ? 'Dépassement !' : 'Solde positif'"
        />
    </div>

    @if ($nbDraft > 0)
        <div class="mb-4 rounded-md border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
            {{ $nbDraft }} transport{{ $nbDraft > 1 ? 's' : '' }} en brouillon — pensez à valider.
        </div>
    @endif

    {{-- Graphique + récents --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Graphique 6 mois --}}
        <div class="lg:col-span-2">
            <x-card title="Évolution sur 6 mois">
                <div class="h-56">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </x-card>
        </div>

        {{-- Répartition des dépenses --}}
        <x-card title="Répartition dépenses">
            <div class="h-56">
                <canvas id="expensePieChart"></canvas>
            </div>
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Derniers transports --}}
        <x-card title="Derniers transports">
            @if ($recentTransports->isEmpty())
                <x-empty-state icon="truck" title="Aucun transport" />
            @else
                <ul class="divide-y divide-gray-100 -mx-5 -my-5">
                    @foreach ($recentTransports as $t)
                        <li class="flex items-center justify-between px-5 py-3 hover:bg-gray-50">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $t->allocations->pluck('station.name')->filter()->join(', ') ?: 'Sans station' }}
                                </p>
                                <p class="text-xs text-muted">{{ formatDate($t->date) }}</p>
                            </div>
                            <div class="ml-4 shrink-0 text-right">
                                <p class="text-sm font-semibold text-gray-900">{{ formatFcfa($t->total_amount) }}</p>
                                @php $sc = ['draft' => 'yellow', 'validated' => 'green', 'cancelled' => 'red']; @endphp
                                <x-badge :color="$sc[$t->status] ?? 'gray'" size="xs">
                                    {{ ['draft' => 'Brouillon', 'validated' => 'Validé', 'cancelled' => 'Annulé'][$t->status] }}
                                </x-badge>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>

        {{-- Dernières dépenses --}}
        <x-card title="Dernières dépenses">
            @if ($recentExpenses->isEmpty())
                <x-empty-state icon="credit-card" title="Aucune dépense" />
            @else
                <ul class="divide-y divide-gray-100 -mx-5 -my-5">
                    @foreach ($recentExpenses as $e)
                        <li class="flex items-center justify-between px-5 py-3 hover:bg-gray-50">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $e->category->name ?? '—' }}</p>
                                <p class="text-xs text-muted">{{ formatDate($e->date) }}</p>
                            </div>
                            <p class="ml-4 shrink-0 text-sm font-semibold text-gray-900">{{ formatFcfa($e->amount) }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>

    </div>
@endsection

@push('scripts')
<script>
    // Graphique barres — évolution mensuelle
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: @json($chartData['labels']),
            datasets: [
                {
                    label: 'Transports',
                    data: @json($chartData['transports']),
                    backgroundColor: 'rgba(37, 99, 235, 0.7)',
                    borderRadius: 4,
                },
                {
                    label: 'Dépenses',
                    data: @json($chartData['depenses']),
                    backgroundColor: 'rgba(239, 68, 68, 0.7)',
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: {
                    ticks: {
                        callback: (v) => new Intl.NumberFormat('fr-FR').format(v)
                    }
                }
            }
        }
    });

    // Graphique donut — répartition dépenses
    new Chart(document.getElementById('expensePieChart'), {
        type: 'doughnut',
        data: {
            labels: ['Frais de route', 'Gasoil', 'Suppléments'],
            datasets: [{
                data: [
                    {{ $resume['frais_route'] }},
                    {{ $resume['gasoil'] }},
                    {{ $resume['depenses_supp'] }}
                ],
                backgroundColor: ['#2563eb', '#f59e0b', '#6366f1'],
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endpush
