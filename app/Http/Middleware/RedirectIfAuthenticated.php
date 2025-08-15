<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = $request->user();

            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'kades' => redirect()->route('kades.dashboard'),
                'penduduk' => redirect()->route('penduduk.dashboard'),
                default => abort(403, 'Unauthorized role')
            };
        }

        return $next($request);
    }
}
