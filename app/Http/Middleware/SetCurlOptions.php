<?php

namespace App\Http\Middleware;

use Closure;

class SetCurlOptions
{
    public function handle($request, Closure $next)
    {
        return $next($request);
    }
}
