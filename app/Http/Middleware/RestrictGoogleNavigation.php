<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictGoogleNavigation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // If user is a student, restrict navigation strictly to Welcome and PDF/Document routes
        if ($user && $user->rol && strtolower($user->rol->nombreRol) === 'estudiante') {
            $allowedRoutes = ['home', 'pdf.serve', 'public.documento.show', 'logout'];
            $currentRoute = $request->route() ? $request->route()->getName() : null;

            if ($currentRoute && !in_array($currentRoute, $allowedRoutes)) {
                return redirect()->route('home');
            }
        }

        return $next($request);
    }
}
