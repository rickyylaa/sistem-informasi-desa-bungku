<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('AuthAdmin')) {
    function AuthAdmin()
    {
        $user = Auth::user();
        return $user && $user->role === 'admin' ? $user->admin : null;
    }
}

if (!function_exists('AuthKades')) {
    function AuthKades()
    {
        $user = Auth::user();
        return $user && $user->role === 'kades' ? $user->kades : null;
    }
}

if (!function_exists('AuthPenduduk')) {
    function AuthPenduduk()
    {
        $user = Auth::user();
        return $user && $user->role === 'penduduk' ? $user->penduduk : null;
    }
}
