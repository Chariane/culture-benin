<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsManager
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if ((Auth::user()->role->nom ?? null) !== 'Manager') {
            abort(403, 'Cet espace est réservé au rôle Manager.');
        }

        return $next($request);
    }
}
