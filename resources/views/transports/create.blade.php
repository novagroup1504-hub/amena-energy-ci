@extends('layouts.app')

@section('title', 'Nouveau transport')

@section('breadcrumb')
    <a href="{{ route('transports.index') }}" class="hover:text-gray-700">Transports</a>
    <x-icon name="chevron-right" class="h-4 w-4" />
    <span class="text-gray-700 font-medium">Nouveau transport</span>
@endsection

@section('content')
    <div
        class="max-w-3xl"
        x-data="{
            allocations: [{ station_id: '', volume: '', rate_snapshot: '', amount: 0 }],
            total: 0,
            addAllocation() {
                this.allocations.push({ station_id: '', volume: '', rate_snapshot: '', amount: 0 });
            },
            removeAllocation(index) {
                this.allocations.splice(index, 1);
                this.recalculate();
            },
            recalculate() {
                this.total = this.allocations.reduce((sum, a) => {
                    const v = parseInt(a.volume) || 0;
                    const r = parseInt(a.rate_snapshot) || 0;
                    a.amount = v * r;
                    return sum + a.amount;
                }, 0);
            },
            formatFcfa(n) {
                return new Intl.NumberFormat('fr-FR').format(n) + ' FCFA';
            }
        }"
        @input="recalculate"
    >
        <form method="POST" action="{{ route('transports.store') }}" class="space-y-6">
            @csrf

            <x-card title="Informations générales">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="citerne_id" class="block text-sm font-medium text-gray-700">Citerne <span class="text-red-500">*</span></label>
                        <select id="citerne_id" name="citerne_id" required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-base py-2.5
                                @error('citerne_id') border-red-500 @enderror">
                            <option value="">— Sélectionner une citerne —</option>
                            @foreach($citernes as $c)
                                <option value="{{ $c->id }}" {{ old('citerne_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->nom }}{{ $c->immatriculation ? ' ('.$c->immatriculation.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('citerne_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        @if($citernes->isEmpty())
                            <p class="mt-1 text-xs text-orange-600">
                                Aucune citerne active.
                                <a href="{{ route('citernes.create') }}" class="underline">Créer une citerne</a> d'abord.
                            </p>
                        @endif
                    </div>
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700">Date <span class="text-red-500">*</span></label>
                        <input type="date" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required
                            max="{{ date('Y-m-d') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-base py-2.5
                                @error('date') border-red-500 @enderror">
                        @error('date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="reference" class="block text-sm font-medium text-gray-700">Référence</label>
                        <input type="text" id="reference" name="reference" value="{{ old('reference') }}" maxlength="50"
                            placeholder="Ex : TR-2024-001"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-base py-2.5">
                    </div>
                </div>
                <div class="mt-4">
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea id="notes" name="notes" rows="2" maxlength="1000"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-base py-2.5">{{ old('notes') }}</textarea>
                </div>
            </x-card>

            <x-card>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-700">Allocations par station</h3>
                    <x-btn type="button" variant="secondary" size="sm" icon="plus" @click="addAllocation">
                        Ajouter une station
                    </x-btn>
                </div>

                @error('allocations')
                    <p class="mb-3 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <div class="space-y-4">
                    <template x-for="(alloc, index) in allocations" :key="index">
                        <div class="relative p-4 bg-gray-50 rounded-lg border border-gray-100">

                            {{-- Bouton supprimer (coin haut droit) --}}
                            <button type="button" @click="removeAllocation(index)"
                                x-show="allocations.length > 1"
                                class="absolute top-2 right-2 p-1.5 rounded-full text-red-500 hover:bg-red-50 active:scale-90 transition">
                                <x-icon name="x" class="h-4 w-4" />
                            </button>

                            {{-- Numéro de station --}}
                            <div class="text-xs font-semibold text-accent mb-3" x-text="'Station ' + (index + 1)"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                {{-- Station --}}
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Station</label>
                                    <select
                                        :name="'allocations[' + index + '][station_id]'"
                                        x-model="alloc.station_id"
                                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-base py-2.5"
                                        required
                                    >
                                        <option value="">— Sélectionner —</option>
                                        @foreach ($stations as $station)
                                            <option value="{{ $station->id }}">{{ $station->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Volume --}}
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Volume (litres)</label>
                                    <input type="number" :name="'allocations[' + index + '][volume]'"
                                        x-model="alloc.volume" @input="recalculate"
                                        min="1" required inputmode="numeric"
                                        placeholder="Ex : 5000"
                                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-base py-2.5">
                                </div>

                                {{-- Taux --}}
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Prix / litre (FCFA)</label>
                                    <input type="number" :name="'allocations[' + index + '][rate_snapshot]'"
                                        x-model="alloc.rate_snapshot" @input="recalculate"
                                        min="1" required inputmode="numeric"
                                        placeholder="Ex : 42"
                                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-base py-2.5">
                                </div>
                            </div>

                            {{-- Montant calculé --}}
                            <div class="mt-3 pt-3 border-t border-gray-200 flex justify-between items-center">
                                <span class="text-xs font-medium text-gray-500">Montant station</span>
                                <span class="text-sm font-bold text-accent" x-text="formatFcfa(alloc.amount)"></span>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Total --}}
                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-sm font-semibold text-gray-700">Total transports</span>
                    <span class="text-lg font-bold text-gray-900" x-text="formatFcfa(total)"></span>
                </div>
            </x-card>

            <div class="flex flex-col-reverse sm:flex-row gap-3">
                <x-btn href="{{ route('transports.index') }}" variant="secondary" class="justify-center">Annuler</x-btn>
                <x-btn type="submit" icon="check" class="justify-center flex-1 sm:flex-none">Enregistrer le transport</x-btn>
            </div>
        </form>
    </div>
@endsection
