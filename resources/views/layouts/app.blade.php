<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Transport Citernes')</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1e3a5f">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="h-full" x-data="{ sidebarOpen: false }">

    {{-- Mobile sidebar overlay --}}
    <div
        x-show="sidebarOpen"
        x-transition:enter="transition-opacity ease-linear duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-20 bg-black/50 lg:hidden"
        style="display: none;"
    ></div>

    {{-- Sidebar --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-30 w-64 bg-primary text-white flex flex-col transition-transform duration-200 lg:translate-x-0 lg:static lg:inset-auto lg:flex"
    >
        {{-- Logo --}}
        <div class="h-16 flex items-center px-6 border-b border-white/10 shrink-0">
            <span class="text-lg font-bold tracking-tight">Transport Citernes</span>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto py-4 space-y-1 px-3">
            @php
                $navItems = [
                    ['route' => 'dashboard', 'icon' => 'grid', 'label' => 'Tableau de bord'],
                    ['route' => 'transports.index', 'icon' => 'truck', 'label' => 'Transports', 'roles' => ['admin', 'gestionnaire']],
                    ['route' => 'stations.index', 'icon' => 'map-pin', 'label' => 'Stations', 'roles' => ['admin', 'gestionnaire']],
                    ['route' => 'expenses.index', 'icon' => 'credit-card', 'label' => 'Dépenses', 'roles' => ['admin', 'gestionnaire', 'comptable']],
                    ['route' => 'documents.index', 'icon' => 'file-text', 'label' => 'Justificatifs'],
                    ['route' => 'reports.index', 'icon' => 'bar-chart-2', 'label' => 'Rapports'],
                    ['route' => 'users.index', 'icon' => 'users', 'label' => 'Utilisateurs', 'roles' => ['admin']],
                    ['route' => 'settings.index', 'icon' => 'settings', 'label' => 'Paramètres', 'roles' => ['admin']],
                ];
            @endphp

            @foreach ($navItems as $item)
                @if (!isset($item['roles']) || auth()->user()->hasAnyRole($item['roles']))
                    @php
                        $routeExists = \Illuminate\Support\Facades\Route::has($item['route']);
                        $isActive = $routeExists && request()->routeIs($item['route'] . '*');
                    @endphp
                    @if ($routeExists)
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition-colors {{ $isActive ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}"
                        >
                            <x-icon :name="$item['icon']" class="h-4 w-4 shrink-0" />
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium text-white/40 cursor-not-allowed">
                            <x-icon :name="$item['icon']" class="h-4 w-4 shrink-0" />
                            {{ $item['label'] }}
                        </span>
                    @endif
                @endif
            @endforeach
        </nav>

        {{-- User info --}}
        <div class="border-t border-white/10 px-4 py-3 shrink-0">
            <div class="text-xs text-white/50 uppercase tracking-wider mb-1">Connecté</div>
            <div class="text-sm font-medium truncate">{{ auth()->user()->name }}</div>
            <div class="text-xs text-white/60 truncate">{{ auth()->user()->getRoleNames()->first() }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="text-xs text-white/60 hover:text-white underline">Déconnexion</button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex flex-col flex-1 min-w-0 lg:pl-64" style="min-height: 100vh;">

        {{-- Top bar --}}
        <header class="sticky top-0 z-10 h-16 bg-white border-b border-gray-200 flex items-center px-4 gap-4 lg:px-6">
            <button
                @click="sidebarOpen = !sidebarOpen"
                class="lg:hidden p-2 rounded-md text-gray-500 hover:bg-gray-100"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Breadcrumb slot --}}
            <div class="flex-1 min-w-0">
                @hasSection('breadcrumb')
                    <nav class="text-sm text-gray-500 flex items-center gap-1 overflow-hidden">
                        @yield('breadcrumb')
                    </nav>
                @else
                    <span class="text-sm font-medium text-gray-700">@yield('title')</span>
                @endif
            </div>

            {{-- Header actions --}}
            @hasSection('header_actions')
                <div class="flex items-center gap-2 shrink-0">
                    @yield('header_actions')
                </div>
            @endif
        </header>

        {{-- Flash messages --}}
        <div class="px-4 pt-4 lg:px-6 space-y-2">
            @if (session('success'))
                <x-alert type="success" :message="session('success')" />
            @endif
            @if (session('error'))
                <x-alert type="error" :message="session('error')" />
            @endif
            @if (session('warning'))
                <x-alert type="warning" :message="session('warning')" />
            @endif
            @if ($errors->any())
                <x-alert type="error" :message="$errors->first()" />
            @endif
        </div>

        {{-- Page content --}}
        <main class="flex-1 px-4 py-6 lg:px-6">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js', { scope: '/' })
                .catch(function(err) { console.warn('SW registration failed:', err); });
        }
    </script>
</body>
</html>
