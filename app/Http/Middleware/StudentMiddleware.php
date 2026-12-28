<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        if (! auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role !== 'student') {
            abort(403, 'STUDENT ACCESS ONLY.');
        }

        return $next($request);
    }
}
