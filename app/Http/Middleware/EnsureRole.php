<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $requiredRole): Response
    {
        $minimum = Role::tryFrom($requiredRole);

        if (! $minimum || ! $request->user()?->hasAtLeast($minimum)) {
            abort(403, 'Halaman ini hanya untuk role '.($minimum?->label() ?? $requiredRole).' ke atas.');
        }

        return $next($request);
    }
}
