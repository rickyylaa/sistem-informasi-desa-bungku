<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Kades;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Kades\StoreRequest;
use App\Http\Requests\Kades\UpdateRequest;

class KadesController extends Controller
{
    public function index(Request $request)
    {
        $query = Kades::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('no_hp', 'like', "%{$cari}%")
                    ->orWhere('tempat_lahir', 'like', "%{$cari}%")
                    ->orWhere('tanggal_lahir', 'like', "%{$cari}%")
                    ->orWhere('jenis_kelamin', 'like', "%{$cari}%")
                    ->orWhere('agama', 'like', "%{$cari}%")
                    ->orWhere('jabatan', 'like', "%{$cari}%")
                    ->orWhere('alamat', 'like', "%{$cari}%");
            });
        }

        $kades = $query->orderBy('id', 'ASC')->paginate(10);
        $kades->appends($request->only('cari'));

        return view('pages.admin.kades', compact('kades'), [
            'title' => 'Data Kades - Sistem Informasi Desa Bungku'
        ]);
    }

    public function store(StoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $jenisKelamin = $request->tambah_jenis_kelamin;
            $fotoPath = match ($jenisKelamin) {
                'Laki-Laki' => 'avatars/avatar-01.png',
                'Perempuan' => 'avatars/avatar-02.png'
            };

            if ($request->hasFile('tambah_foto') && $request->file('tambah_foto')->isValid()) {
                $fotoPath = $request->file('tambah_foto')
                    ->storeAs('kades', $request->file('tambah_foto')->hashName(), 'public');
            }

            $username = strtolower(strtok($request->tambah_nama, ' ')) . rand(100, 999);
            $password = strtolower(strtok($request->tambah_nama, ' ')) . rand(100, 999);

            $user = User::create([
                'username' => $username,
                'password' => Hash::make($password),
                'role' => 'kades'
            ]);

            Kades::create([
                'user_id' => $user->id,
                'nama' => $request->tambah_nama,
                'no_hp' => $request->tambah_no_hp,
                'tempat_lahir' => $request->tambah_tempat_lahir,
                'tanggal_lahir' => $request->tambah_tanggal_lahir,
                'jenis_kelamin' => $request->tambah_jenis_kelamin,
                'agama' => $request->tambah_agama,
                'jabatan' => $request->tambah_jabatan,
                'foto' => $fotoPath,
                'alamat' => $request->tambah_alamat
            ]);

            DB::commit();

            toastr()->success('Kades berhasil ditambahkan!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function edit(string $id)
    {
        $kades = Kades::with(['user'])->findOrFail($id);

        if ($kades) {
            return response()->json($kades);
        }

        return response()->json(['message' => 'Kades tidak ditemukan'], 404);
    }

    public function show($id)
    {
        $kades = Kades::with(['user'])->findOrFail($id);

        if ($kades) {
            return response()->json($kades);
        }

        return response()->json(['message' => 'Kades tidak ditemukan'], 404);
    }

    public function update(UpdateRequest $request, Kades $kades)
    {
        try {
            DB::beginTransaction();

            $fotoPath = $kades->foto;
            if ($request->hasFile('edit_foto') && $request->file('edit_foto')->isValid()) {
                $defaultAvatars = [
                    'avatars/avatar-01.png',
                    'avatars/avatar-02.png'
                ];
                if ($kades->foto && !in_array($kades->foto, $defaultAvatars) && file_exists(public_path('storage/' . $kades->foto))) {
                    unlink(public_path('storage/' . $kades->foto));
                }
                $fotoPath = $request->file('edit_foto')->storeAs('kades', $request->file('edit_foto')->hashName(), 'public');
            } else {
                if (in_array($kades->foto, ['avatars/avatar-01.png', 'avatars/avatar-02.png'])) {
                    $jenisKelamin = $request->edit_jenis_kelamin;
                    $fotoPath = match ($jenisKelamin) {
                        'Laki-Laki' => 'avatars/avatar-01.png',
                        'Perempuan' => 'avatars/avatar-02.png'
                    };
                }
            }

            $userData = ['username' => $request->edit_username];

            if ($request->edit_password) {
                $userData['password'] = Hash::make($request->edit_password);
            }

            $kades->user()->update($userData);

            $kades->update([
                'nama' => $request->edit_nama,
                'nip' => $request->edit_nip,
                'no_hp' => $request->edit_no_hp,
                'tempat_lahir' => $request->edit_tempat_lahir,
                'tanggal_lahir' => $request->edit_tanggal_lahir,
                'jenis_kelamin' => $request->edit_jenis_kelamin,
                'agama' => $request->edit_agama,
                'jabatan' => $request->edit_jabatan,
                'foto' => $fotoPath,
                'alamat' => $request->edit_alamat
            ]);

            DB::commit();

            toastr()->success('Kades berhasil diperbarui!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function destroy(Kades $kades)
    {
        try {
            DB::beginTransaction();

            $kades->delete();

            DB::commit();

            toastr()->success('Kades berhasil dihapus!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function restore(Kades $kades)
    {
        try {
            DB::beginTransaction();

            $kades->restore();

            DB::commit();

            toastr()->success('Kades berhasil direstore!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }
}
