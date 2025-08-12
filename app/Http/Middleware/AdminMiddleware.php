<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         if (!Auth::check()) {
            return redirect()->route('login.form');
        }

        if (!Auth::user()->admin) {
            // Usuario autenticado pero no es admin: puedes hacer 403 o redirigir
            return redirect()->route('login.form')->with('error', 'No tienes permisos para acceder a esa sección.');
        }

        // Es admin: sigue
        return $next($request);
    }
}
