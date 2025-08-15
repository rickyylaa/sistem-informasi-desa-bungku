<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    public function index(string $role): View
    {
        if (!in_array($role, ['admin', 'kades', 'penduduk'])) {
            abort(404);
        }

        return view('pages.auth.login', [
            'route' => route('login.store', ['role' => $role]),
            'title' => 'Masuk - Sistem Informasi Desa Bungku',
            'role' => $role
        ]);
    }

    public function store(Request $request, string $role): RedirectResponse
    {
        if (!in_array($role, ['admin', 'kades', 'penduduk'])) {
            abort(404);
        }

        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|max:255'
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if ($user->role !== $role) {
                sweetalert()->error('Akses login tidak sesuai dengan peran pengguna!');
                return back();
            }

            Auth::login($user);
            return $this->redirectBasedOnRole($user);
        }

        sweetalert()->error('Username atau Password salah!');
        return back();
    }


    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    protected function redirectBasedOnRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'kades' => redirect()->route('kades.dashboard'),
            'penduduk' => redirect()->route('utama.index'),
            default => abort(403, 'Unauthorized role')
        };
    }
}
