@extends('layouts.app')

@section('title', 'Modifier le justificatif')

@section('breadcrumb')
    <a href="{{ route('documents.index') }}" class="hover:text-gray-700">Justificatifs</a>
    <x-icon name="chevron-right" class="h-4 w-4" />
    <span class="text-gray-700 font-medium">Modifier</span>
@endsection

@section('content')
    <div class="max-w-lg">
        <x-card title="Modifier le justificatif">
            <form method="POST" action="{{ route('documents.update', $document) }}" class="space-y-5"
                data-confirm="Enregistrer les modifications du document « {{ $document->title }} » ?"
                data-confirm-title="Confirmer la modification"
                data-confirm-icon="question"
                data-confirm-btn="Enregistrer">
                @csrf @method('PUT')

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Titre <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $document->title) }}" required maxlength="255"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm
                            @error('title') border-red-500 @enderror">
                    @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea id="notes" name="notes" rows="3" maxlength="1000"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">{{ old('notes', $document->notes) }}</textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <x-btn type="submit" icon="check">Enregistrer</x-btn>
                    <x-btn href="{{ route('documents.index') }}" variant="secondary">Annuler</x-btn>
                </div>
            </form>
        </x-card>
    </div>
@endsection
