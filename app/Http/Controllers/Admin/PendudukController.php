<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Penduduk\StoreRequest;
use App\Http\Requests\Penduduk\UpdateRequest;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $query = Penduduk::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nik', 'like', "%{$cari}%")
                    ->orWhere('no_kk', 'like', "%{$cari}%")
                    ->orWhere('no_hp', 'like', "%{$cari}%")
                    ->orWhere('tempat_lahir', 'like', "%{$cari}%")
                    ->orWhere('tanggal_lahir', 'like', "%{$cari}%")
                    ->orWhere('jenis_kelamin', 'like', "%{$cari}%")
                    ->orWhere('agama', 'like', "%{$cari}%")
                    ->orWhere('pekerjaan', 'like', "%{$cari}%")
                    ->orWhere('status_perkawinan', 'like', "%{$cari}%")
                    ->orWhere('alamat', 'like', "%{$cari}%");
            });
        }

        $penduduk = $query->orderBy('id', 'ASC')->paginate(10);
        $penduduk->appends($request->only('cari'));

        return view('pages.admin.penduduk', compact('penduduk'), [
            'title' => 'Data Penduduk - Sistem Informasi Desa Bungku'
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
                    ->storeAs('penduduks', $request->file('tambah_foto')->hashName(), 'public');
            }

            $fotoKtpPath = $request->file('tambah_foto_ktp')
                ->storeAs('penduduk_ktps', $request->file('tambah_foto_ktp')->hashName(), 'public');

            $username = strtolower(strtok($request->tambah_nama, ' ')) . rand(100, 999);
            $password = strtolower(strtok($request->tambah_nama, ' ')) . rand(100, 999);

            $user = User::create([
                'username' => $username,
                'password' => Hash::make($password),
                'role' => 'penduduk'
            ]);

            Penduduk::create([
                'user_id' => $user->id,
                'nama' => $request->tambah_nama,
                'nik' => $request->tambah_nik,
                'no_hp' => $request->tambah_no_hp,
                'tempat_lahir' => $request->tambah_tempat_lahir,
                'tanggal_lahir' => $request->tambah_tanggal_lahir,
                'jenis_kelamin' => $request->tambah_jenis_kelamin,
                'agama' => $request->tambah_agama,
                'pekerjaan' => $request->tambah_pekerjaan,
                'status_perkawinan' => $request->tambah_status_perkawinan,
                'foto_ktp' => $fotoKtpPath,
                'foto' => $fotoPath,
                'alamat' => $request->tambah_alamat
            ]);

            DB::commit();

            toastr()->success('Penduduk berhasil ditambahkan!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function edit(string $id)
    {
        $penduduk = Penduduk::with(['user'])->findOrFail($id);

        if ($penduduk) {
            return response()->json($penduduk);
        }

        return response()->json(['message' => 'Penduduk tidak ditemukan'], 404);
    }

    public function show($id)
    {
        $penduduk = Penduduk::with(['user'])->findOrFail($id);

        if ($penduduk) {
            return response()->json($penduduk);
        }

        return response()->json(['message' => 'Penduduk tidak ditemukan'], 404);
    }

    public function update(UpdateRequest $request, Penduduk $penduduk)
    {
        try {
            DB::beginTransaction();

            $fotoPath = $penduduk->foto;
            if ($request->hasFile('edit_foto') && $request->file('edit_foto')->isValid()) {
                $defaultAvatars = [
                    'avatars/avatar-01.png',
                    'avatars/avatar-02.png'
                ];
                if ($penduduk->foto && !in_array($penduduk->foto, $defaultAvatars) && file_exists(public_path('storage/' . $penduduk->foto))) {
                    unlink(public_path('storage/' . $penduduk->foto));
                }
                $fotoPath = $request->file('edit_foto')->storeAs('penduduks', $request->file('edit_foto')->hashName(), 'public');
            } else {
                if (in_array($penduduk->foto, ['avatars/avatar-01.png', 'avatars/avatar-02.png'])) {
                    $jenisKelamin = $request->edit_jenis_kelamin;
                    $fotoPath = match ($jenisKelamin) {
                        'Laki-Laki' => 'avatars/avatar-01.png',
                        'Perempuan' => 'avatars/avatar-02.png'
                    };
                }
            }

            $fotoKtpPath = $penduduk->foto_ktp;
            if ($request->hasFile('edit_foto_ktp')) {
                if ($penduduk->foto_ktp && file_exists(public_path('storage/' . $penduduk->foto_ktp))) {
                    unlink(public_path('storage/' . $penduduk->foto_ktp));
                }
                $fotoKtpPath = $request->file('edit_foto_ktp')
                    ->storeAs('ktps', $request->file('edit_foto_ktp')->hashName(), 'public');
            }

            $userData = ['username' => $request->edit_username];

            if ($request->edit_password) {
                $userData['password'] = Hash::make($request->edit_password);
            }

            $penduduk->user()->update($userData);

            $penduduk->update([
                'nama' => $request->edit_nama,
                'nik' => $request->edit_nik,
                'no_hp' => $request->edit_no_hp,
                'tempat_lahir' => $request->edit_tempat_lahir,
                'tanggal_lahir' => $request->edit_tanggal_lahir,
                'jenis_kelamin' => $request->edit_jenis_kelamin,
                'agama' => $request->edit_agama,
                'pekerjaan' => $request->edit_pekerjaan,
                'status_perkawinan' => $request->edit_status_perkawinan,
                'foto_ktp' => $fotoKtpPath,
                'foto' => $fotoPath,
                'alamat' => $request->edit_alamat
            ]);

            DB::commit();

            toastr()->success('Penduduk berhasil diperbarui!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function destroy(Penduduk $penduduk)
    {
        try {
            DB::beginTransaction();

            $penduduk->delete();

            DB::commit();

            toastr()->success('Penduduk berhasil dihapus!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function restore(Penduduk $penduduk)
    {
        try {
            DB::beginTransaction();

            $penduduk->restore();

            DB::commit();

            toastr()->success('Penduduk berhasil direstore!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }
}
