<?php

namespace App\Http\Controllers\Kades;

use Illuminate\Http\Request;
use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanSurat::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nomor_pengajuan', 'like', "%{$cari}%")
                    ->orWhere('jenis_surat', 'like', "%{$cari}%")
                    ->orWhere('keperluan', 'like', "%{$cari}%")
                    ->orWhere('tanggal_pengajuan', 'like', "%{$cari}%")
                    ->orWhere('status', 'like', "%{$cari}%");
            });
        }

        $pengajuan = $query->orderBy('id', 'ASC')->paginate(10);
        $pengajuan->appends($request->only('cari'));

        return view('pages.kades.pengajuan', compact('pengajuan'), [
            'title' => 'Data Pengajuan Surat - Sistem Informasi Desa Bungku'
        ]);
    }

    public function file(string $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);

        if ($pengajuan) {
            return response()->json($pengajuan);
        }

        return response()->json(['message' => 'Pengajuan Surat tidak ditemukan'], 404);
    }

    public function confirm(PengajuanSurat $pengajuan)
    {
        try {
            DB::beginTransaction();

            $pengajuan->update(['status' => 'Dikonfirmasi']);

            DB::commit();

            toastr()->success('Pengajuan berhasil diperbarui!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function markAsRead($id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        $pengajuan->is_read = true;
        $pengajuan->save();

        return redirect()->route('kades.pengajuan');
    }
}
