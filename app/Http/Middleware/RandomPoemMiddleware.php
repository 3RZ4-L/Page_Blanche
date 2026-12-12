<?php

namespace App\Http\Middleware;

use App\Models\Poem;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class RandomPoemMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $poem = Poem::inRandomOrder()->first();
        View::share('randomPoem', $poem);
        return $next($request);
    }
}
