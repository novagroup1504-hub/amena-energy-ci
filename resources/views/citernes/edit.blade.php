@extends('layouts.app')
@section('title', 'Modifier citerne')

@section('content')
<div class="max-w-lg mx-auto animate-fade-in-up">

    <div class="mb-6">
        <a href="{{ route('citernes.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1 mb-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Retour
        </a>
        <h1 class="text-xl font-bold text-gray-900">Modifier : {{ $citerne->nom }}</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('citernes.update', $citerne) }}" class="space-y-5"
              data-confirm="Enregistrer les modifications de la citerne « {{ $citerne->nom }} » ?"
              data-confirm-title="Confirmer la modification"
              data-confirm-icon="question"
              data-confirm-btn="Enregistrer">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Nom de la citerne <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nom" value="{{ old('nom', $citerne->nom) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:border-blue-400">
                @error('nom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Immatriculation</label>
                <input type="text" name="immatriculation" value="{{ old('immatriculation', $citerne->immatriculation) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:border-blue-400">
                @error('immatriculation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Capacité (litres)</label>
                <input type="number" name="capacite_litres" value="{{ old('capacite_litres', $citerne->capacite_litres) }}"
                       min="1" max="999999"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:border-blue-400">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Statut</label>
                <select name="statut" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:border-blue-400">
                    <option value="active"   {{ old('statut', $citerne->statut) === 'active'   ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('statut', $citerne->statut) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Notes</label>
                <textarea name="notes" rows="2"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:border-blue-400 resize-none">{{ old('notes', $citerne->notes) }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary flex-1 justify-center">Enregistrer</button>
                <a href="{{ route('citernes.index') }}" class="btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
