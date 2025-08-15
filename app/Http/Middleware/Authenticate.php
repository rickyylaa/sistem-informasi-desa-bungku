<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        $role = $request->segment(1);
        $allowed = ['admin', 'kades', 'penduduk'];

        if (!in_array($role, $allowed, true)) {
            return route('login.role', ['role' => 'admin']);
        }

        return route('login.role', ['role' => $role]);
    }
}
