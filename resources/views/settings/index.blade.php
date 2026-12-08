@extends('layouts.app')

@section('title', 'Paramètres')

@section('breadcrumb')
    <span class="text-gray-700 font-medium">Paramètres</span>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Application info --}}
    <x-card title="Informations de l'application">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Application</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">Transport Citernes</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Version</dt>
                <dd class="mt-1 text-sm text-gray-900">1.0.0</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Framework</dt>
                <dd class="mt-1 text-sm text-gray-900">Laravel 12</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Environnement</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ ucfirst(app()->environment()) }}</dd>
            </div>
        </dl>
    </x-card>

    {{-- Data statistics --}}
    <x-card title="Statistiques des données">
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div class="bg-gray-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-gray-900">{{ $stats['users'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Utilisateurs</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-gray-900">{{ $stats['stations'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Stations ({{ $stats['stations_active'] }} actives)</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-gray-900">{{ $stats['expense_categories'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Catégories de dépenses</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-gray-900">{{ $stats['transports_total'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Transports enregistrés</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-gray-900">{{ $stats['expenses_total'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Dépenses enregistrées</div>
            </div>
        </div>
    </x-card>

    {{-- Quick links --}}
    <x-card title="Accès rapides">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <a href="{{ route('users.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-colors">
                <x-icon name="users" class="h-5 w-5 text-blue-600 shrink-0" />
                <div>
                    <div class="text-sm font-medium text-gray-900">Gestion des utilisateurs</div>
                    <div class="text-xs text-gray-500">Créer, modifier ou supprimer des comptes</div>
                </div>
            </a>
            <a href="{{ route('stations.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-colors">
                <x-icon name="map-pin" class="h-5 w-5 text-blue-600 shrink-0" />
                <div>
                    <div class="text-sm font-medium text-gray-900">Gestion des stations</div>
                    <div class="text-xs text-gray-500">Configurer les stations de livraison</div>
                </div>
            </a>
            <a href="{{ route('expense-categories.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-colors">
                <x-icon name="tag" class="h-5 w-5 text-blue-600 shrink-0" />
                <div>
                    <div class="text-sm font-medium text-gray-900">Catégories de dépenses</div>
                    <div class="text-xs text-gray-500">Gérer les types de dépenses</div>
                </div>
            </a>
            <a href="{{ route('audit.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-colors">
                <x-icon name="shield" class="h-5 w-5 text-blue-600 shrink-0" />
                <div>
                    <div class="text-sm font-medium text-gray-900">Journal d'audit</div>
                    <div class="text-xs text-gray-500">Historique de toutes les actions</div>
                </div>
            </a>
        </div>
    </x-card>

</div>
@endsection
