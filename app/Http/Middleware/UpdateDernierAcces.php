<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UpdateDernierAcces
{
    /**
     * Met à jour le champ dernier_acces à chaque requête authentifiée.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($user = $request->user()) {
            $user->updateQuietly(['dernier_acces' => now()]);
        }

        return $next($request);
    }
}
