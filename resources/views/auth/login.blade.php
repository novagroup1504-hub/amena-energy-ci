<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Amena Energy CI</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1e3a5f">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nprogress@0.2.0/nprogress.css">
    <script src="https://cdn.jsdelivr.net/npm/nprogress@0.2.0/nprogress.min.js"></script>
    <style>
        #nprogress .bar { background: #c9a84c !important; height: 3px !important; }
        #nprogress .peg { box-shadow: 0 0 10px #c9a84c, 0 0 5px #c9a84c !important; }
    </style>
    <style>
        @keyframes fadeInUp {
            from { opacity:0; transform:translateY(24px); }
            to   { opacity:1; transform:translateY(0); }
        }
        @keyframes float {
            0%,100% { transform:translateY(0); }
            50%      { transform:translateY(-8px); }
        }
        .animate-fade-in-up { animation: fadeInUp .5s ease both; }
        .logo-float { animation: float 4s ease-in-out infinite; }

        body {
            background: linear-gradient(135deg, #0f1d33 0%, #1e3a5f 50%, #2d5a8e 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 1.5rem;
            position: relative; overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 20% 50%, rgba(201,168,76,.08) 0%, transparent 60%),
                        radial-gradient(ellipse at 80% 20%, rgba(45,90,142,.15) 0%, transparent 50%);
            pointer-events: none;
        }
        .login-card {
            background: rgba(255,255,255,.97);
            border-radius: 20px;
            padding: 2.5rem 2rem;
            width: 100%; max-width: 420px;
            box-shadow: 0 24px 60px rgba(0,0,0,.35), 0 0 0 1px rgba(201,168,76,.2);
        }
        .input-field {
            width: 100%;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
            background: #fafafa;
        }
        .input-field:focus {
            border-color: #1e3a5f;
            box-shadow: 0 0 0 3px rgba(30,58,95,.12);
            background: #fff;
        }
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a8e 100%);
            color: #fff; border: none; border-radius: 10px;
            padding: 12px; font-size: .95rem; font-weight: 700;
            cursor: pointer; letter-spacing: .3px;
            transition: transform .15s, box-shadow .2s, opacity .15s;
            position: relative; overflow: hidden;
        }
        .btn-login::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, transparent, rgba(255,255,255,.08));
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(30,58,95,.4);
        }
        .btn-login:active { transform: translateY(0); }
        .divider {
            display: flex; align-items: center; gap: .75rem;
            color: #9ca3af; font-size: .8rem; margin: 1.25rem 0;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="login-card animate-fade-in-up">

        {{-- Logo + branding --}}
        <div class="text-center mb-8">
            <div class="logo-float inline-block mb-4">
                <img src="/icons/icon-192.png?v=2" alt="Amena Energy CI"
                     class="h-20 w-20 rounded-2xl mx-auto object-cover shadow-xl"
                     style="border: 2px solid rgba(201,168,76,.5);">
            </div>
            <h1 class="text-2xl font-black tracking-tight" style="color:#1e3a5f;">AMENA ENERGY CI</h1>
            <p class="text-sm mt-1" style="color:#c9a84c; font-weight:600;">
                Notre priorité la satisfaction du client
            </p>
            <div class="divider"><span>Gestion du Transport</span></div>
        </div>

        {{-- Erreurs --}}
        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg text-sm font-medium text-red-700 bg-red-50 border border-red-200">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Formulaire --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-4"
              x-data="{ loading: false }" @submit="loading = true">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Adresse email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="votre@email.com"
                       class="input-field @error('email') border-red-400 @enderror">
            </div>

            <div x-data="{ show: false }">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Mot de passe</label>
                <div class="relative">
                    <input :type="show ? 'text' : 'password'" name="password" required
                           placeholder="••••••••"
                           class="input-field pr-11 @error('password') border-red-400 @enderror">
                    <button type="button" @click="show = !show"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-700 transition-colors">
                        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.223-3.592M6.3 6.3A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.956 9.956 0 01-1.763 3.235M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600">
                    <span class="text-sm text-gray-600">Se souvenir de moi</span>
                </label>
            </div>

            <button type="submit" class="btn-login mt-2" :disabled="loading">
                <span x-show="!loading">Se connecter</span>
                <span x-show="loading" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Connexion en cours…
                </span>
            </button>
        </form>

        <p class="text-center text-xs text-gray-400 mt-6">
            Amena Energy CI &copy; {{ date('Y') }} — Accès réservé
        </p>
    </div>
    <script>
        NProgress.configure({ showSpinner: false, speed: 300 });
        window.addEventListener('pageshow', function() { NProgress.done(); });
    </script>
</body>
</html>
