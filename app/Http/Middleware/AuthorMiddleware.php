<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Izinkan Author DAN Jurnalis, serta Editor & Admin
        if (!auth()->check() || !in_array(auth()->user()->role->name, ['Author', 'Jurnalis', 'Editor', 'Admin'])) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}