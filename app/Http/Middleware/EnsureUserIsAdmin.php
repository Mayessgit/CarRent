<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        abort_unless($user->isAdmin(), 403, "Accès réservé à l'administration.");
        abort_unless($user->isActive(), 403, 'Ce compte a été désactivé.');

        return $next($request);
    }
}
