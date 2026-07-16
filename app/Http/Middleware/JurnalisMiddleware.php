<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JurnalisMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Izinkan Jurnalis DAN Author, serta Editor & Admin
        if (!auth()->check() || !in_array(auth()->user()->role->name, ['Jurnalis', 'Author', 'Editor', 'Admin'])) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}