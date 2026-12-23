<?php

namespace App\Http\Middleware;

class EnsureRole
{
    public function handle($request, $next, $role)
    {
        abort_unless($request->user()->is_active && $request->user()->role === $role, 403);

        return $next($request);
    }
}
