<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBackAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->hasRole('coach') && ! $user->hasAnyRole(['master', 'school_admin'])) {
            abort(403, 'Los entrenadores no tienen acceso al panel de administración.');
        }

        return $next($request);
    }
}
