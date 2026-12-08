<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckEditWindow
{
    public function handle(Request $request, Closure $next, string $model = null): Response
    {
        $user = $request->user();

        if ($user && $user->hasRole('gestionnaire') && $model) {
            $instance = $request->route($model);
            if ($instance && $instance->created_at < now()->subHours(24)) {
                abort(403, 'Délai de modification dépassé. Contactez un administrateur.');
            }
        }

        return $next($request);
    }
}
