<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPageAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $page): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasPageAccess($page)) {
            abort(403, 'You do not have permission to access this page. Please contact your administrator.');
        }

        return $next($request);
    }
}
