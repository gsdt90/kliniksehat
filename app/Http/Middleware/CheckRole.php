<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {

        // mengubah variadic ... menjadi collection 
        $role = collect($roles)->flatten()->toArray();

        // Cek user sudah login
        if (!auth()->check()) {
            abort(401); //Unauthorized
        }

        $userRole = auth()->user()->role->name;

        // Admin selalu diizinkan, apapun route-nya
        if ($userRole === 'Administrator') {
            return $next($request);
        }
        // Cek role dalam daftar
        if (!in_array($userRole, $role)) {
            abort(403);
        }
        return $next($request);
    }
}
