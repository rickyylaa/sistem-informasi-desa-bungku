<?php

namespace App\Http\Controllers\Admin;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pengajuan\StoreRequest;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanSurat::query();
        $penduduk = Penduduk::orderBy('nama', 'ASC')->get();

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

        $last = PengajuanSurat::latest()->first();

        if ($last && preg_match('/PNJ-(\d+)/', $last->nomor_pengajuan, $matches)) {
            $lastNumber = (int) $matches[1];
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $nomorPengajuan = 'PNJ-' . str_pad($newNumber, 5, '0', STR_PAD_LEFT);

        return view('pages.admin.pengajuan', compact('pengajuan', 'nomorPengajuan', 'penduduk'), [
            'title' => 'Data Pengajuan Surat - Sistem Informasi Desa Bungku'
        ]);
    }

    public function store(StoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $lampiranPath = [];
            if ($request->hasFile('tambah_file_lampiran')) {
                foreach ($request->file('tambah_file_lampiran') as $file) {
                    $lampiranPath[] = $file->store('file_lampirans', 'public');
                }
            }

            PengajuanSurat::create([
                'penduduk_id' => $request->tambah_penduduk_id,
                'nomor_pengajuan' => $request->tambah_nomor_pengajuan,
                'jenis_surat' => $request->tambah_jenis_surat,
                'tanggal_pengajuan' => now(),
                'keperluan' => $request->tambah_keperluan,
                'file_lampiran' => json_encode($lampiranPath)
            ]);

            DB::commit();
            toastr()->success('Surat berhasil diajukan!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();
            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function file(string $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);

        if ($pengajuan) {
            return response()->json($pengajuan);
        }

        return response()->json(['message' => 'Pengajuan Surat tidak ditemukan'], 404);
    }

    public function destroy(PengajuanSurat $pengajuan)
    {
        try {
            DB::beginTransaction();

            $pengajuan->delete();

            DB::commit();

            toastr()->success('Pengajuan berhasil dihapus!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function reject(Request $request, PengajuanSurat $pengajuan)
    {
        $request->validate([
            'alasan' => ['required', 'string', 'max:255']
        ]);

        try {
            DB::beginTransaction();

            $pengajuan->update([
                'alasan' => $request->alasan,
                'status' => 'Ditolak'
            ]);

            DB::commit();

            toastr()->success('Pengajuan berhasil ditolak!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function process(PengajuanSurat $pengajuan)
    {
        try {
            DB::beginTransaction();

            $pengajuan->update(['status' => 'Diproses']);

            DB::commit();

            toastr()->success('Pengajuan berhasil diperbarui!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function complete(PengajuanSurat $pengajuan)
    {
        try {
            DB::beginTransaction();

            $pengajuan->update(['status' => 'Selesai']);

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

        return redirect()->route('admin.pengajuan');
    }
}
