<?php

namespace App\Http\Middleware;

use App\Enums\UserType;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->type !== UserType::ADMIN) {
            throw new AuthorizationException(
                'You are not authorized to access the admin dashboard.'
            );
        }

        return $next($request);
    }
}
