@extends('layouts.app')

@section('title', 'Téléverser un document')

@section('breadcrumb')
    <a href="{{ route('documents.index') }}" class="hover:text-gray-700">Justificatifs</a>
    <x-icon name="chevron-right" class="h-4 w-4" />
    <span class="text-gray-700 font-medium">Téléverser</span>
@endsection

@section('content')
    <div class="max-w-lg">
        <x-card title="Téléverser un justificatif">
            <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Titre <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required maxlength="255"
                        placeholder="Ex : Reçu gasoil 08/12/2026"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm
                            @error('title') border-red-500 @enderror">
                    @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div
                    x-data="{
                        fileName: '',
                        onChange(e) { this.fileName = e.target.files[0]?.name || ''; }
                    }"
                >
                    <label class="block text-sm font-medium text-gray-700">Fichier <span class="text-red-500">*</span></label>
                    <label class="mt-1 flex flex-col items-center justify-center w-full h-28 border-2 border-dashed rounded-lg cursor-pointer
                        hover:border-accent transition-colors
                        @error('file') border-red-400 bg-red-50 @else border-gray-300 bg-gray-50 @enderror">
                        <div class="flex flex-col items-center gap-1 px-4 text-center">
                            <x-icon name="upload" class="h-6 w-6 text-gray-400" />
                            <p class="text-sm text-gray-500" x-text="fileName || 'PDF, JPG, PNG, WEBP — max 10 Mo'"></p>
                        </div>
                        <input type="file" name="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png,.webp" @change="onChange" required>
                    </label>
                    @error('file')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea id="notes" name="notes" rows="2" maxlength="1000"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent sm:text-sm">{{ old('notes') }}</textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <x-btn type="submit" icon="upload">Téléverser</x-btn>
                    <x-btn href="{{ route('documents.index') }}" variant="secondary">Annuler</x-btn>
                </div>
            </form>
        </x-card>
    </div>
@endsection
