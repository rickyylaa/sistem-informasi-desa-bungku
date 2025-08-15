<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('isi', 'like', "%{$cari}%")
                    ->orWhere('tanggal_pengaduan', 'like', "%{$cari}%")
                    ->orWhere('status', 'like', "%{$cari}%");
            });
        }

        $pengaduan = $query->orderBy('id', 'ASC')->paginate(10);
        $pengaduan->appends($request->only('cari'));

        return view('pages.admin.pengaduan', compact('pengaduan'), [
            'title' => 'Data Pengaduan Masyarakat - Sistem Informasi Desa Bungku'
        ]);
    }

    public function file(string $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan) {
            return response()->json($pengaduan);
        }

        return response()->json(['message' => 'Pengaduan tidak ditemukan'], 404);
    }

    public function markAsRead($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->is_read = true;
        $pengaduan->save();

        return redirect()->route('admin.pengaduan');
    }

    public function complete(Pengaduan $pengaduan)
    {
        try {
            DB::beginTransaction();

            $pengaduan->update(['status' => 'Selesai']);

            DB::commit();

            toastr()->success('Pengaduan berhasil diperbarui!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function respond(Pengaduan $pengaduan)
    {
        try {
            DB::beginTransaction();

            $pengaduan->update(['status' => 'Ditanggapi']);

            DB::commit();

            toastr()->success('Pengaduan berhasil diperbarui!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }
}
