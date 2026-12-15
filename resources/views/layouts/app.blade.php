<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Amena Energy CI') — Amena Energy CI</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1e3a5f">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Amena">
    <link rel="apple-touch-icon" href="/icons/icon-192.png?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js" defer></script>
    <!-- NProgress — barre de chargement mobile -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nprogress@0.2.0/nprogress.css">
    <script src="https://cdn.jsdelivr.net/npm/nprogress@0.2.0/nprogress.min.js"></script>
    <style>
        #nprogress .bar { background: #c9a84c !important; height: 3px !important; }
        #nprogress .peg  { box-shadow: 0 0 10px #c9a84c, 0 0 5px #c9a84c !important; }
        #nprogress .spinner-icon {
            border-top-color: #c9a84c !important;
            border-left-color: #c9a84c !important;
        }
        /* Feedback tactile immédiat sur tous les boutons */
        button:active, a.btn-primary:active, a.btn-gold:active,
        a.btn-secondary:active, a.btn-danger:active, .sidebar-link:active {
            transform: scale(0.96) !important;
            opacity: 0.85 !important;
            transition: transform 0.08s, opacity 0.08s !important;
        }
    </style>
    @stack('head')
    <style>
        :root {
            --primary: #1e3a5f;
            --primary-light: #2d5a8e;
            --gold: #c9a84c;
            --gold-light: #e8c97a;
        }

        /* Animations globales */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-20px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes pulse-gold {
            0%, 100% { box-shadow: 0 0 0 0 rgba(201,168,76,.4); }
            50%       { box-shadow: 0 0 0 8px rgba(201,168,76,0); }
        }

        .animate-fade-in-up  { animation: fadeInUp .35s ease both; }
        .animate-fade-in     { animation: fadeIn .3s ease both; }
        .animate-slide-left  { animation: slideInLeft .3s ease both; }

        /* Stagger pour listes */
        .stagger > *:nth-child(1)  { animation-delay: 0.05s; }
        .stagger > *:nth-child(2)  { animation-delay: 0.10s; }
        .stagger > *:nth-child(3)  { animation-delay: 0.15s; }
        .stagger > *:nth-child(4)  { animation-delay: 0.20s; }
        .stagger > *:nth-child(5)  { animation-delay: 0.25s; }
        .stagger > *:nth-child(6)  { animation-delay: 0.30s; }

        /* Sidebar */
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            font-size: 0.875rem; font-weight: 500;
            color: rgba(255,255,255,.70);
            transition: background .18s, color .18s, transform .15s;
            text-decoration: none;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,.10);
            color: #fff;
            transform: translateX(3px);
        }
        .sidebar-link.active {
            background: rgba(201,168,76,.18);
            color: #e8c97a;
            border-left: 3px solid #c9a84c;
            padding-left: 9px;
        }
        .sidebar-link.active svg { color: #c9a84c; }

        /* Cards */
        .card-hover {
            transition: box-shadow .2s, transform .2s;
        }
        .card-hover:hover {
            box-shadow: 0 8px 24px rgba(30,58,95,.12);
            transform: translateY(-2px);
        }

        /* Stat cards */
        .stat-card-gold { border-left: 4px solid #c9a84c; }
        .stat-card-blue { border-left: 4px solid #2d5a8e; }
        .stat-card-green { border-left: 4px solid #059669; }
        .stat-card-red { border-left: 4px solid #dc2626; }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #1e3a5f, #2d5a8e);
            color: #fff; border: none; border-radius: 8px;
            padding: 8px 18px; font-size: .875rem; font-weight: 600;
            cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
            transition: opacity .18s, transform .15s, box-shadow .18s;
            text-decoration: none;
        }
        .btn-primary:hover {
            opacity: .92; transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30,58,95,.35);
        }
        .btn-gold {
            background: linear-gradient(135deg, #c9a84c, #e8c97a);
            color: #1e3a5f;
        }
        .btn-gold:hover { box-shadow: 0 4px 12px rgba(201,168,76,.4); }

        .btn-danger {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: #fff;
        }
        .btn-danger:hover { box-shadow: 0 4px 12px rgba(220,38,38,.35); }

        .btn-secondary {
            background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb;
            border-radius: 8px; padding: 8px 18px; font-size: .875rem;
            font-weight: 500; cursor: pointer; display: inline-flex;
            align-items: center; gap: 6px; text-decoration: none;
            transition: background .15s, transform .15s;
        }
        .btn-secondary:hover { background: #e5e7eb; transform: translateY(-1px); }

        /* Tables */
        .table-row-hover { transition: background .15s; }
        .table-row-hover:hover { background: #f0f6ff !important; }

        /* Input focus */
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2d5a8e !important;
            box-shadow: 0 0 0 3px rgba(45,90,142,.15) !important;
        }

        /* Badge animations */
        .badge-pulse { animation: pulse-gold 2s infinite; }

        /* Page transition */
        main { animation: fadeInUp .3s ease both; }

        /* Impression / Enregistrer en PDF (iOS inclus) */
        @media print {
            @page { size: A4 portrait; margin: 12mm; }
            /* Forcer l'impression des couleurs de fond (en-têtes bleus + texte blanc) */
            html, body, * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            /* En-têtes de tableau : fond bleu foncé + libellés blancs */
            main thead th {
                background: #1e3a5f !important;
                color: #ffffff !important;
            }
            aside, header, #nprogress, .no-print { display: none !important; }
            main { padding: 0 !important; margin: 0 !important; animation: none !important; }
            body { background: #fff !important; font-size: 11px; }
            .card-hover, .shadow-sm, [class*="shadow"] { box-shadow: none !important; }
            .print-only { display: block !important; }
            /* Tableaux compacts pour tenir sur une page */
            main table th, main table td { padding: 3px 7px !important; font-size: 10.5px !important; }
            main .overflow-x-auto { margin: 0 !important; overflow: visible !important; }
            main .rounded-xl, main .rounded-lg { border-radius: 0 !important; }
            /* La répartition par station démarre toujours sur une nouvelle page */
            .station-break { page-break-before: always; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
            thead { display: table-header-group; }
            tfoot { display: table-row-group; }
        }
        .print-only { display: none; }

        /* Logo */
        .sidebar-logo-img {
            height: 36px; width: auto;
            filter: brightness(0) invert(1);
            transition: transform .2s;
        }
        .sidebar-logo-img:hover { transform: scale(1.05); }

        /* Scrollbar sidebar */
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.2); border-radius: 2px; }
    </style>
</head>
<body class="h-full bg-gray-50" x-data="{ sidebarOpen: false }">

    {{-- Mobile overlay --}}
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
        style="display:none;"
    ></div>

    {{-- Sidebar --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-30 w-64 flex flex-col transition-transform duration-250 lg:translate-x-0 lg:static lg:inset-auto"
        style="background: linear-gradient(180deg, #1a2f50 0%, #1e3a5f 40%, #162d4a 100%);"
    >
        {{-- Logo --}}
        <div class="h-20 flex items-center px-5 border-b border-white/10 shrink-0">
            <img src="/icons/icon-192.png?v=2" alt="Amena Energy CI"
                 class="h-10 w-10 rounded-lg object-cover mr-3 shadow-lg"
                 style="border: 1px solid rgba(201,168,76,.4);">
            <div>
                <div class="text-sm font-bold text-white leading-tight">AMENA ENERGY CI</div>
                <div class="text-xs" style="color: #c9a84c;">Gestion Transport</div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 sidebar-nav">
            @php
                $navItems = [
                    ['route' => 'dashboard',               'icon' => 'grid',       'label' => 'Tableau de bord'],
                    ['route' => 'citernes.index',           'icon' => 'truck',      'label' => 'Citernes',           'roles' => ['admin']],
                    ['route' => 'transports.index',         'icon' => 'truck',      'label' => 'Transports',         'roles' => ['admin','gestionnaire']],
                    ['route' => 'stations.index',           'icon' => 'map-pin',    'label' => 'Stations',           'roles' => ['admin','gestionnaire']],
                    ['route' => 'expenses.index',           'icon' => 'credit-card','label' => 'Dépenses',           'roles' => ['admin','gestionnaire','comptable']],
                    ['route' => 'documents.index',          'icon' => 'file-text',  'label' => 'Justificatifs'],
                    ['route' => 'reports.index',            'icon' => 'bar-chart-2','label' => 'Rapports'],
                    ['route' => 'users.index',              'icon' => 'users',      'label' => 'Utilisateurs',       'roles' => ['admin']],
                    ['route' => 'settings.index',           'icon' => 'settings',   'label' => 'Paramètres',         'roles' => ['admin']],
                ];
            @endphp

            @foreach ($navItems as $item)
                @if (!isset($item['roles']) || auth()->user()->hasAnyRole($item['roles']))
                    @php
                        $routeExists = \Illuminate\Support\Facades\Route::has($item['route']);
                        $isActive    = $routeExists && request()->routeIs($item['route'] . '*');
                    @endphp
                    @if ($routeExists)
                        <a href="{{ route($item['route']) }}"
                           class="sidebar-link {{ $isActive ? 'active' : '' }} animate-slide-left">
                            <x-icon :name="$item['icon']" class="h-4 w-4 shrink-0" />
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endif
            @endforeach
        </nav>

        {{-- User info --}}
        <div class="border-t border-white/10 px-4 py-4 shrink-0">
            <div class="flex items-center gap-3 mb-3">
                <div class="h-9 w-9 rounded-full flex items-center justify-center text-sm font-bold shrink-0"
                     style="background: linear-gradient(135deg,#c9a84c,#e8c97a); color:#1e3a5f;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                    <div class="text-xs capitalize" style="color:#c9a84c;">{{ auth()->user()->getRoleNames()->first() }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-xs text-white/50 hover:text-white/80 flex items-center gap-2 transition-colors py-1">
                    <x-icon name="x" class="h-3 w-3" />
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex flex-col flex-1 min-w-0 lg:pl-64" style="min-height:100vh;">

        {{-- Top bar --}}
        <header class="sticky top-0 z-10 h-16 bg-white border-b border-gray-200 flex items-center px-4 gap-4 lg:px-6 shadow-sm">
            <button @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden p-2 rounded-md text-gray-500 hover:bg-gray-100 transition-colors">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="flex-1 min-w-0">
                @hasSection('breadcrumb')
                    <nav class="text-sm text-gray-500 flex items-center gap-1 overflow-hidden">
                        @yield('breadcrumb')
                    </nav>
                @else
                    <span class="text-sm font-semibold text-gray-800">@yield('title')</span>
                @endif
            </div>

            @hasSection('header_actions')
                <div class="flex items-center gap-2 shrink-0">
                    @yield('header_actions')
                </div>
            @endif
        </header>

        {{-- Flash messages (rendu via SweetAlert2 en JS) --}}
        @if (session('success') || session('error') || session('warning'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    @if (session('success'))
                        Swal.fire({ icon:'success', title:'Succès', text:@json(session('success')),
                            timer:3500, timerProgressBar:true, showConfirmButton:false,
                            toast:true, position:'top-end',
                            customClass:{ popup:'swal-toast-success' } });
                    @endif
                    @if (session('error'))
                        Swal.fire({ icon:'error', title:'Erreur', text:@json(session('error')),
                            timer:4500, timerProgressBar:true, showConfirmButton:false,
                            toast:true, position:'top-end' });
                    @endif
                    @if (session('warning'))
                        Swal.fire({ icon:'warning', title:'Attention', text:@json(session('warning')),
                            timer:4000, timerProgressBar:true, showConfirmButton:false,
                            toast:true, position:'top-end' });
                    @endif
                });
            </script>
        @endif

        @if ($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({ icon:'error', title:'Erreur de validation',
                        html: `<ul style="text-align:left;padding-left:1rem;">{{ implode('', array_map(fn($e) => '<li>'.e($e).'</li>', $errors->all())) }}</ul>`,
                        confirmButtonColor:'#1e3a5f' });
                });
            </script>
        @endif

        {{-- Page content --}}
        <main class="flex-1 px-4 py-6 lg:px-6">
            @yield('content')
        </main>
    </div>

    @stack('scripts')

    {{-- SweetAlert2 — confirmations globales --}}
    <script>
        // Confirmations SweetAlert2 via délégation (formulaires + liens)
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || !form.dataset || !form.dataset.confirm) return;
            if (form.dataset.confirmed === '1') {
                NProgress.start();
                return;
            }
            e.preventDefault();
            var msg   = form.dataset.confirm || 'Confirmer cette action ?';
            var title = form.dataset.confirmTitle || 'Confirmation';
            var icon  = form.dataset.confirmIcon || 'warning';
            Swal.fire({
                title: title,
                text: msg,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: form.dataset.confirmColor || '#1e3a5f',
                cancelButtonColor: '#6b7280',
                confirmButtonText: form.dataset.confirmBtn || 'Confirmer',
                cancelButtonText: 'Annuler',
                reverseButtons: true,
            }).then(function(result) {
                if (result.isConfirmed) {
                    form.dataset.confirmed = '1';
                    NProgress.start();
                    form.submit();
                }
            });
        });

        document.addEventListener('click', function (e) {
            var el = e.target.closest('[data-confirm-href]');
            if (!el) return;
            e.preventDefault();
            Swal.fire({
                title: el.dataset.confirmTitle || 'Confirmation',
                text: el.dataset.confirm || 'Confirmer cette action ?',
                icon: el.dataset.confirmIcon || 'question',
                showCancelButton: true,
                confirmButtonColor: el.dataset.confirmColor || '#1e3a5f',
                cancelButtonColor: '#6b7280',
                confirmButtonText: el.dataset.confirmBtn || 'Confirmer',
                cancelButtonText: 'Annuler',
                reverseButtons: true,
            }).then(function(r) {
                if (r.isConfirmed) {
                    NProgress.start();
                    window.location.href = el.href;
                }
            });
        });

        // ── Barre de chargement NProgress ──────────────────────────────
        NProgress.configure({ showSpinner: true, speed: 300, minimum: 0.15 });

        // Détecte un lien de téléchargement (PDF, CSV, export) : pas de navigation de page
        function isDownloadLink(el) {
            if (el.hasAttribute('download')) return true;
            var h = el.getAttribute('href') || '';
            return /\/export\/|\/download|\.pdf|\.csv|\.xlsx/i.test(h);
        }

        // Démarre sur chaque clic de lien (sauf ancres, nouveaux onglets, confirm, téléchargements)
        document.addEventListener('click', function(e) {
            var el = e.target.closest('a');
            if (!el) return;
            if (el.target === '_blank') return;
            if (el.href && el.href.startsWith('mailto:')) return;
            if (el.href && el.href.startsWith('javascript:')) return;
            var href = el.getAttribute('href');
            if (!href || href === '#' || href.startsWith('#')) return;
            if (el.dataset.confirmHref) return; // géré par SweetAlert
            if (isDownloadLink(el)) {
                // Téléchargement : barre brève puis fin automatique (pas de navigation)
                NProgress.start();
                setTimeout(function() { NProgress.done(); }, 1500);
                return;
            }
            NProgress.start();
        });

        // Démarre sur submit de formulaire (sauf ceux avec data-confirm)
        document.addEventListener('submit', function(e) {
            if (e.target && e.target.dataset && e.target.dataset.confirm) return;
            NProgress.start();
        });

        // Arrête quand la page est chargée
        window.addEventListener('pageshow', function() { NProgress.done(); });

        // Service Worker — avec détection de mise à jour (app écran d'accueil incluse)
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js', { scope: '/' })
                .then(function(reg) {
                    // Vérifie s'il existe une nouvelle version à chaque ouverture
                    reg.update();
                })
                .catch(function(err) { console.warn('SW error:', err); });

            // Le SW utilise skipWaiting() : dès qu'une nouvelle version prend le
            // contrôle, on recharge une seule fois pour afficher la mise à jour.
            var swRefreshing = false;
            navigator.serviceWorker.addEventListener('controllerchange', function() {
                if (swRefreshing) return;
                swRefreshing = true;
                window.location.reload();
            });
        }
    </script>
</body>
</html>
