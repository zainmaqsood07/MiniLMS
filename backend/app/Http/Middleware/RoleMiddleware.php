<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RoleMiddleware
{
    /**
     * Expected usage: ->middleware('role:admin')
     *
     * @param class-string|string $role
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        // Role is implemented via users.role_id -> roles.id and a roles relationship.
        if (!method_exists($user, 'role') || !$user->role || $user->role->name !== $role) {
            abort(403, 'Forbidden.');
        }

        return $next($request);
    }
}

