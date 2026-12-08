@extends('layouts.app')

@section('title', 'Modifier l\'utilisateur')

@section('breadcrumb')
    <a href="{{ route('users.index') }}" class="hover:text-gray-700">Utilisateurs</a>
    <span class="mx-1">/</span>
    <span class="text-gray-700 font-medium">{{ $user->name }}</span>
@endsection

@section('content')
<div class="max-w-lg">
    <x-card title="Modifier l'utilisateur">
        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5"
              data-confirm="Enregistrer les modifications de l'utilisateur « {{ $user->name }} » ?"
              data-confirm-title="Confirmer la modification"
              data-confirm-icon="question"
              data-confirm-btn="Enregistrer">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('name') border-red-400 @enderror">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('email') border-red-400 @enderror">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rôle <span class="text-red-500">*</span></label>
                <select name="role" required
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('role') border-red-400 @enderror">
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}"
                            {{ old('role', $user->getRoleNames()->first()) === $role->name ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
                @error('role') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div x-data="{ changePassword: false }">
                <label class="flex items-center gap-2 cursor-pointer mb-3">
                    <input type="checkbox" x-model="changePassword" class="rounded border-gray-300 text-blue-600">
                    <span class="text-sm text-gray-700">Changer le mot de passe</span>
                </label>

                <div x-show="changePassword" x-transition class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe</label>
                        <input type="password" name="password" minlength="8"
                               :required="changePassword"
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('password') border-red-400 @enderror">
                        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="password_confirmation" minlength="8"
                               :required="changePassword"
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <x-btn type="submit" color="primary">Enregistrer</x-btn>
                <a href="{{ route('users.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Annuler</a>
            </div>
        </form>
    </x-card>
</div>
@endsection
