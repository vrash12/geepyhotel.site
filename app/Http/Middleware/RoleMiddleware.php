<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Usage examples:
     *   ->middleware(RoleMiddleware::class . ':admin')
     *   ->middleware(RoleMiddleware::class . ':admin,receptionist')
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }

        // Support both multiple args and a single "csv" arg
        $allowed = collect($roles)
            ->flatMap(fn ($r) => explode(',', (string) $r))
            ->map(fn ($r) => trim($r))
            ->filter()
            ->values();

        // If no roles passed, allow; otherwise require membership
        if ($allowed->isEmpty() || $allowed->contains($user->role)) {
            return $next($request);
        }

        abort(403);
    }
}
