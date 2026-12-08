<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord — Transport Citernes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen" x-data>
    <header class="bg-primary text-white px-6 py-4 flex items-center justify-between">
        <h1 class="text-lg font-bold">Transport Citernes</h1>
        <div class="flex items-center gap-4 text-sm">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="underline hover:no-underline">Déconnexion</button>
            </form>
        </div>
    </header>
    <main class="p-6">
        <h2 class="text-xl font-semibold text-gray-800">Tableau de bord</h2>
        <p class="mt-2 text-muted">Bienvenue, {{ auth()->user()->name }}.</p>
    </main>
</body>
</html>
