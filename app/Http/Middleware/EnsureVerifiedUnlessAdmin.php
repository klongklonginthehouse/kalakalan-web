<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVerifiedUnlessAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Admins always pass; organization accounts still verify their
        // email like everyone else, then an admin can review them.
        if ($user?->isAdmin()) {
            return $next($request);
        }

        return app(EnsureEmailIsVerified::class)->handle($request, $next);
    }
}
