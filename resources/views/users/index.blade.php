@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('breadcrumb')
    <span class="text-gray-700 font-medium">Utilisateurs</span>
@endsection

@section('header_actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <x-icon name="plus" class="h-4 w-4" />
        Nouvel utilisateur
    </a>
@endsection

@section('content')
<x-card>
    @if ($users->isEmpty())
        <x-empty-state
            icon="users"
            title="Aucun utilisateur"
            description="Créez le premier utilisateur de l'application."
            :action-url="route('users.create')"
            action-label="Nouvel utilisateur"
        />
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rôle</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Créé le</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                @php $role = $user->getRoleNames()->first() @endphp
                                @if ($role === 'admin')
                                    <x-badge color="red">Admin</x-badge>
                                @elseif ($role === 'gestionnaire')
                                    <x-badge color="blue">Gestionnaire</x-badge>
                                @elseif ($role === 'comptable')
                                    <x-badge color="green">Comptable</x-badge>
                                @else
                                    <x-badge color="gray">{{ $role ?? '—' }}</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('users.edit', $user) }}" title="Modifier"
                                       data-confirm="Modifier l'utilisateur « {{ $user->name }} » ?"
                                       data-confirm-href="true"
                                       data-confirm-title="Modifier l'utilisateur"
                                       data-confirm-icon="question"
                                       data-confirm-btn="Oui, modifier"
                                       class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-blue-600 bg-blue-50 hover:bg-blue-100 active:scale-90 transition">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </a>
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $user) }}"
                                              data-confirm="Supprimer l'utilisateur « {{ $user->name }} » ? Cette action est irréversible."
                                              data-confirm-title="Supprimer l'utilisateur"
                                              data-confirm-btn="Supprimer"
                                              data-confirm-color="#dc2626"
                                              data-confirm-icon="warning">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Supprimer"
                                                class="inline-flex items-center justify-center h-9 w-9 rounded-lg text-red-600 bg-red-50 hover:bg-red-100 active:scale-90 transition">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">
                {{ $users->links() }}
            </div>
        @endif
    @endif
</x-card>
@endsection
