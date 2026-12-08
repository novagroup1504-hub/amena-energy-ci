@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Tableau de bord</h2>
        <p class="mt-1 text-sm text-muted">Vue d'ensemble des opérations de transport.</p>
    </div>

    {{-- KPI cards placeholder (Task 9 remplacera ces données statiques) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Total Transports" value="—" icon="truck" color="blue" />
        <x-stat-card label="Frais de route" value="—" icon="credit-card" color="yellow" />
        <x-stat-card label="Gasoil" value="—" icon="filter" color="red" />
        <x-stat-card label="Avoir disponible" value="—" icon="bar-chart-2" color="green" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-card title="Derniers transports">
            <x-empty-state
                icon="truck"
                title="Aucun transport enregistré"
                description="Les opérations apparaîtront ici une fois saisies."
            />
        </x-card>

        <x-card title="Dépenses récentes">
            <x-empty-state
                icon="credit-card"
                title="Aucune dépense enregistrée"
            />
        </x-card>
    </div>
@endsection
