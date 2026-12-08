@extends('layouts.app')

@section('title', 'Modifier la station')

@section('breadcrumb')
    <a href="{{ route('stations.index') }}" class="hover:text-gray-700">Stations</a>
    <x-icon name="chevron-right" class="h-4 w-4" />
    <span class="text-gray-700 font-medium">{{ $station->name }}</span>
@endsection

@section('content')
    <div class="max-w-lg">
        <x-card title="Modifier la station">
            <form method="POST" action="{{ route('stations.update', $station) }}" class="space-y-5"
                data-confirm="Enregistrer les modifications de la station « {{ $station->name }} » ?"
                data-confirm-title="Confirmer la modification"
                data-confirm-icon="question"
                data-confirm-btn="Enregistrer">
                @csrf @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nom de la station <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $station->name) }}" required maxlength="100"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm
                            @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700">Localisation</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $station->location) }}" maxlength="255"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" id="active" name="active" value="1"
                        {{ old('active', $station->active) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-gray-300 text-accent">
                    <label for="active" class="text-sm text-gray-700">Station active</label>
                </div>

                <div class="flex gap-3 pt-2">
                    <x-btn type="submit" icon="check">Enregistrer</x-btn>
                    <x-btn href="{{ route('stations.index') }}" variant="secondary">Annuler</x-btn>
                </div>
            </form>
        </x-card>
    </div>
@endsection
