@extends('layouts.app')

@section('title', 'Justificatifs')

@section('header_actions')
    <x-btn href="{{ route('documents.create') }}" icon="upload" size="sm">Téléverser</x-btn>
@endsection

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Bibliothèque de justificatifs</h2>
        <p class="mt-1 text-sm text-muted">Reçus, bons de livraison, et autres documents.</p>
    </div>

    @if ($documents->isEmpty())
        <x-card>
            <x-empty-state
                icon="file-text"
                title="Aucun document téléversé"
                description="Téléversez un reçu ou un justificatif pour le retrouver facilement."
                action-label="Téléverser un document"
                action-href="{{ route('documents.create') }}"
            />
        </x-card>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($documents as $doc)
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm flex flex-col">
                    <div class="p-4 flex items-start gap-3 flex-1">
                        <div class="p-2 rounded-lg {{ $doc->isPdf() ? 'bg-red-50 text-red-500' : ($doc->isImage() ? 'bg-blue-50 text-blue-500' : 'bg-gray-100 text-gray-500') }} shrink-0">
                            <x-icon :name="$doc->isPdf() ? 'file-text' : ($doc->isImage() ? 'eye' : 'file-text')" class="h-5 w-5" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $doc->title }}</p>
                            <p class="text-xs text-muted mt-0.5 truncate">{{ $doc->file_name }}</p>
                            <p class="text-xs text-muted mt-1">{{ $doc->humanSize() }} · {{ formatDate($doc->created_at) }}</p>
                            @if ($doc->notes)
                                <p class="text-xs text-muted mt-1 line-clamp-2">{{ $doc->notes }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="border-t border-gray-100 px-4 py-2 flex items-center justify-between">
                        <span class="text-xs text-muted">{{ $doc->uploader->name ?? '—' }}</span>
                        <div class="flex gap-1">
                            <a href="{{ route('documents.download', $doc) }}"
                                class="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium text-gray-600 hover:text-accent">
                                <x-icon name="download" class="h-3.5 w-3.5" /> Télécharger
                            </a>
                            @role('admin')
                                <a href="{{ route('documents.edit', $doc) }}"
                                    class="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium text-blue-600 hover:text-blue-800"
                                    data-confirm="Modifier le document « {{ $doc->title }} » ?"
                                    data-confirm-href="true"
                                    data-confirm-title="Modifier le document"
                                    data-confirm-icon="question"
                                    data-confirm-btn="Oui, modifier">
                                    <x-icon name="edit" class="h-3.5 w-3.5" />
                                </a>
                                <form method="POST" action="{{ route('documents.destroy', $doc) }}"
                                    data-confirm="Supprimer le document « {{ $doc->title }} » ?"
                                    data-confirm-title="Supprimer le document"
                                    data-confirm-btn="Supprimer"
                                    data-confirm-color="#dc2626">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium text-red-500 hover:text-red-700">
                                        <x-icon name="trash" class="h-3.5 w-3.5" />
                                    </button>
                                </form>
                            @endrole
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if ($documents->hasPages())
            <div class="mt-6">{{ $documents->links() }}</div>
        @endif
    @endif
@endsection
