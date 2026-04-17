<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(404);
        }

        if ($roles === []) {
            return $next($request);
        }

        if (! in_array($user->role, $roles, true)) {
            abort(404);
        }

        return $next($request);
    }
}
