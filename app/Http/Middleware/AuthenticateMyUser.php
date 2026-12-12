<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateMyUser
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('user')) {
            return to_route('view_signin')
                ->with('message', 'You need to sign in first');
        }
        $request->user = $request->session()->get('user');
        return $next($request);
    }
}
