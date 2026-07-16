<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EditorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Allow Editors and Admins to access editor features
        if (!auth()->check() || !in_array(auth()->user()->role->name, ['Editor', 'Admin'])) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
