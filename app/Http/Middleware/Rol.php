<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Laat alleen gebruikers met een van de genoemde rollen door (OWASP A01).
// Gebruik in routes: ->middleware('rol:support,beheerder') of ->middleware('rol:beheerder').
class Rol
{
    public function handle(Request $request, Closure $next, string ...$rollen): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $rollen, true)) {
            abort(403);
        }

        return $next($request);
    }
}
