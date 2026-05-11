<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est connecté et a le rôle Admin ET est actif
        if (Auth::check() && Auth::user()->role === 'Admin' && Auth::user()->statut === 'Actif') {
            return $next($request);
        }

        abort(403, 'Accès non autorisé. Vous devez être administrateur.');
    }
}