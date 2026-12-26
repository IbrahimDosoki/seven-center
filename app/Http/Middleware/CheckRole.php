<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  $roles  Comma-separated list of allowed roles.
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        $allowedRoles = array_map('trim', explode(',', $roles));

        if (! in_array($request->user()->role, $allowedRoles, true)) {
            abort(403, 'You are not authorized to access this section.');
        }

        return $next($request);
    }
}
