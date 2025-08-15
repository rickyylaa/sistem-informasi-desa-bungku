<?php

namespace App\Http\Controllers\Auth;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;

class RegisterController extends Controller
{
    public function index(): View
    {
        Session::forget('register_data');

        return view('pages.auth.register', [
            'route' => route('register.store'),
            'title' => 'Pendaftaran - Sistem Informasi Desa Bungku'
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => 'required|string|max:255|unique:penduduks,nik',
        ], [
            'nik.unique' => 'NIK sudah terdaftar dalam data penduduk.',
        ]);

        $registerData = [
            'nik' => $validated['nik']
        ];

        Session::put('register_data', $registerData);
        return redirect()->route('verify');
    }
}
