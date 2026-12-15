@extends('layouts.app')
@section('title', 'Citernes')

@section('content')
<div class="animate-fade-in-up">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Citernes</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gérez vos camions-citernes</p>
        </div>
        @role('admin')
        <a href="{{ route('citernes.create') }}" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle citerne
        </a>
        @endrole
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full min-w-[620px] text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Citerne</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 hidden sm:table-cell">Immatriculation</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600">Capacité (litres)</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-600">Transports</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-600">Statut</th>
                    @role('admin')
                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                    @endrole
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($citernes as $citerne)
                <tr class="table-row-hover {{ $citerne->trashed() ? 'opacity-50' : '' }}">
                    <td class="px-4 py-3 font-semibold text-gray-900">
                        <div class="flex items-center gap-2">
                            <div class="h-8 w-8 rounded-lg flex items-center justify-center shrink-0"
                                 style="background: rgba(30,58,95,.1);">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" style="color:#1e3a5f;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17H5a2 2 0 01-2-2V9a2 2 0 012-2h3m7 0h3a2 2 0 012 2v6a2 2 0 01-2 2h-3"/>
                                </svg>
                            </div>
                            {{ $citerne->nom }}
                        </div>
                    </td>
                    <td class="px-4 py-3 text-gray-600 hidden sm:table-cell">
                        {{ $citerne->immatriculation ?? '—' }}
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        @if($citerne->capacite_litres)
                            <span class="font-semibold text-gray-900">{{ number_format($citerne->capacite_litres, 0, ',', ' ') }}</span>
                            <span class="text-gray-400 text-xs"> L</span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="font-semibold" style="color:#1e3a5f;">{{ $citerne->transports_count }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($citerne->trashed())
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Archivée</span>
                        @elseif($citerne->statut === 'active')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Active</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Inactive</span>
                        @endif
                    </td>
                    @role('admin')
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-1.5">
                            @if($citerne->trashed())
                                <form method="POST" action="{{ route('citernes.restore', $citerne->id) }}"
                                      data-confirm="Restaurer la citerne « {{ $citerne->nom }} » ?"
                                      data-confirm-title="Restaurer la citerne"
                                      data-confirm-icon="question"
                                      data-confirm-btn="Oui, restaurer">
                                    @csrf @method('PATCH')
                                    <button type="submit" title="Restaurer"
                                        class="inline-flex items-center justify-center h-9 px-3 rounded-lg text-sm font-medium text-green-700 bg-green-50 hover:bg-green-100 active:scale-95 transition">
                                        Restaurer
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('citernes.edit', $citerne) }}" title="Modifier"
                                   data-confirm="Modifier la citerne « {{ $citerne->nom }} » ?"
                                   data-confirm-href="true"
                                   data-confirm-title="Modifier la citerne"
                                   data-confirm-icon="question"
                                   data-confirm-btn="Oui, modifier"
                                   class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-blue-600 bg-blue-50 hover:bg-blue-100 active:scale-90 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('citernes.destroy', $citerne) }}"
                                      data-confirm="Supprimer ou désactiver cette citerne ?"
                                      data-confirm-title="Citerne : {{ $citerne->nom }}"
                                      data-confirm-btn="Confirmer"
                                      data-confirm-color="#dc2626">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Supprimer"
                                        class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 active:scale-90 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                    @endrole
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17H5a2 2 0 01-2-2V9a2 2 0 012-2h14a2 2 0 012 2v6a2 2 0 01-2 2h-4m-6 0v2m0 0h6m-6 0H7"/>
                        </svg>
                        Aucune citerne enregistrée.<br>
                        <a href="{{ route('citernes.create') }}" class="text-blue-600 font-medium">Créer la première citerne</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
      </div>
    </div>
</div>
@endsection
