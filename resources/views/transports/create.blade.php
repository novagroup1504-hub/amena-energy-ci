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
                    <div>
                        <label for="citerne_id" class="block text-sm font-medium text-gray-700">Citerne <span class="text-red-500">*</span></label>
                        <select id="citerne_id" name="citerne_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm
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
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm
                                @error('date') border-red-500 @enderror">
                        @error('date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="reference" class="block text-sm font-medium text-gray-700">Référence</label>
                        <input type="text" id="reference" name="reference" value="{{ old('reference') }}" maxlength="50"
                            placeholder="Ex : TR-2024-001"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">
                    </div>
                </div>
                <div class="mt-4">
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea id="notes" name="notes" rows="2" maxlength="1000"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">{{ old('notes') }}</textarea>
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

                <div class="space-y-3">
                    <template x-for="(alloc, index) in allocations" :key="index">
                        <div class="grid grid-cols-12 gap-2 items-start p-3 bg-gray-50 rounded-md">
                            {{-- Station --}}
                            <div class="col-span-5">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Station</label>
                                <select
                                    :name="'allocations[' + index + '][station_id]'"
                                    x-model="alloc.station_id"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-sm"
                                    required
                                >
                                    <option value="">— Sélectionner —</option>
                                    @foreach ($stations as $station)
                                        <option value="{{ $station->id }}">{{ $station->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Volume --}}
                            <div class="col-span-2">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Volume (m³)</label>
                                <input type="number" :name="'allocations[' + index + '][volume]'"
                                    x-model="alloc.volume" @input="recalculate"
                                    min="1" required
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-sm">
                            </div>

                            {{-- Taux --}}
                            <div class="col-span-3">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Taux (FCFA/m³)</label>
                                <input type="number" :name="'allocations[' + index + '][rate_snapshot]'"
                                    x-model="alloc.rate_snapshot" @input="recalculate"
                                    min="1" required
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent text-sm">
                            </div>

                            {{-- Montant calculé --}}
                            <div class="col-span-1 pt-5 text-right">
                                <span class="text-xs font-medium text-gray-700" x-text="formatFcfa(alloc.amount)"></span>
                            </div>

                            {{-- Supprimer --}}
                            <div class="col-span-1 pt-5 text-right">
                                <button type="button" @click="removeAllocation(index)"
                                    x-show="allocations.length > 1"
                                    class="text-red-500 hover:text-red-700">
                                    <x-icon name="x" class="h-4 w-4" />
                                </button>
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

            <div class="flex gap-3">
                <x-btn type="submit" icon="check">Enregistrer</x-btn>
                <x-btn href="{{ route('transports.index') }}" variant="secondary">Annuler</x-btn>
            </div>
        </form>
    </div>
@endsection
