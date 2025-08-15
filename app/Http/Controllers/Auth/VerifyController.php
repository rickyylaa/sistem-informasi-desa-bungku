<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Penduduk;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;

class VerifyController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (!Session::has('register_data')) {
            return redirect()->route('register')->with('error', 'Silakan lengkapi form registrasi terlebih dahulu.');
        }

        return view('pages.auth.verify', [
            'title' => 'Verifikasi - Sistem Informasi Desa Bungku'
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'nama' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20|unique:penduduks,no_hp',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-Laki,Perempuan',
            'agama' => 'required|in:Islam,Kristen,Katolik,Hindu,Budha,Konghucu',
            'pekerjaan' => 'nullable|string|max:255',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'alamat' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => 'penduduk'
            ]);

            Penduduk::create([
                'user_id' => $user->id,
                'nama' => $request->nama,
                'nik' => Session::get('register_data')['nik'],
                'no_hp' => $request->no_hp,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama' => $request->agama,
                'pekerjaan' => $request->pekerjaan,
                'status_perkawinan' => $request->status_perkawinan,
                'alamat' => $request->alamat,
            ]);

            DB::commit();
            Session::forget('register_data');

            return redirect()->route('login')->with('success', 'Pendaftaran berhasil. Silakan login.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat mendaftar.')->withInput();
        }
    }
}
