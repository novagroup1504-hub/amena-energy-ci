@extends('layouts.app')

@section('title', 'Modifier la dépense')

@section('breadcrumb')
    <a href="{{ route('expenses.index') }}" class="hover:text-gray-700">Dépenses</a>
    <x-icon name="chevron-right" class="h-4 w-4" />
    <span class="text-gray-700 font-medium">Modifier</span>
@endsection

@section('content')
    <div class="max-w-lg">
        <x-card title="Modifier la dépense">
            <form method="POST" action="{{ route('expenses.update', $expense) }}" class="space-y-5"
                data-confirm="Enregistrer les modifications de cette dépense ?"
                data-confirm-title="Confirmer la modification"
                data-confirm-icon="question"
                data-confirm-btn="Enregistrer">
                @csrf @method('PUT')

                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700">Date <span class="text-red-500">*</span></label>
                    <input type="date" id="date" name="date" value="{{ old('date', $expense->date->format('Y-m-d')) }}" required max="{{ date('Y-m-d') }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700">Catégorie <span class="text-red-500">*</span></label>
                    <select id="category_id" name="category_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">
                        <option value="">— Sélectionner —</option>
                        @foreach ($categories->groupBy('type') as $type => $cats)
                            @php $typeLabels = ['route' => 'Frais de route', 'gasoil' => 'Gasoil', 'supplementaire' => 'Dépenses supplémentaires']; @endphp
                            <optgroup label="{{ $typeLabels[$type] ?? $type }}">
                                @foreach ($cats as $cat)
                                    <option value="{{ $cat->id }}" {{ (old('category_id', $expense->category_id) == $cat->id) ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700">Montant (FCFA) <span class="text-red-500">*</span></label>
                    <input type="number" id="amount" name="amount" value="{{ old('amount', $expense->amount) }}" required min="1"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="2"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">{{ old('description', $expense->description) }}</textarea>
                </div>

                <div>
                    <label for="reference" class="block text-sm font-medium text-gray-700">Référence / Reçu</label>
                    <input type="text" id="reference" name="reference" value="{{ old('reference', $expense->reference) }}" maxlength="100"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">
                </div>

                <div class="flex gap-3 pt-2">
                    <x-btn type="submit" icon="check">Enregistrer</x-btn>
                    <x-btn href="{{ route('expenses.index') }}" variant="secondary">Annuler</x-btn>
                </div>
            </form>
        </x-card>
    </div>
@endsection
