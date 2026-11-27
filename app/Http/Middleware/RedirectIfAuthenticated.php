<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {

            // Si l'utilisateur est connecté ET a validé la 2FA
            if (Auth::guard($guard)->check() && !session()->has('2fa:user:id')) {
                $role = Auth::guard($guard)->user()->role->nom ?? null;
                $destination = match ($role) {
                    'Administrateur' => 'admin.dashboard',
                    'Manager' => 'manager.dashboard',
                    'Modérateur' => 'moderateur.dashboard',
                    'Auteur' => 'auteur.dashboard',
                    default => 'home',
                };

                return redirect()->route($destination);
            }
        }

        return $next($request);
    }
}
