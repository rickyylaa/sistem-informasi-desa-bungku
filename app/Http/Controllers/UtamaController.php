<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\Pengaduan;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\PDF as PDF;

class UtamaController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'kades'])) {
            abort(403, 'Halaman ini tidak dapat diakses oleh admin atau kades.');
        }

        $totalPengajuanSurat = PengajuanSurat::count();
        $totalPengaduan = Pengaduan::count();
        $totalTerselesaikan = Pengaduan::where('status', 'selesai')->count();

        $persenTerselesaikan = $totalPengaduan > 0 ? round(($totalTerselesaikan / $totalPengaduan) * 100) : 0;

        return view('pages.utama.index', compact('totalPengajuanSurat', 'totalPengaduan', 'persenTerselesaikan'), [
            'title' => 'Sistem Informasi Desa Bungku'
        ]);
    }

    public function cekNIKFormPengajuan(Request $request)
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'kades'])) {
            abort(403, 'Halaman ini tidak dapat diakses oleh admin atau kades.');
        }

        return view('pages.utama.cekNIKFormPengajuan', [
            'title' => 'Pengajuan Surat - Sistem Informasi Desa Bungku'
        ]);
    }

    public function cekNIKPengajuanStore(Request $request)
    {
        $request->validate([
            'nik' => 'required|numeric|digits:16'
        ]);

        $penduduk = Penduduk::where('nik', $request->nik)->first();

        if (!$penduduk) {
            sweetalert()->error('Penduduk tidak ditemukan!');
            return redirect()->route('utama.cekNIKFormPengajuan');
        }

        if (Auth::check() && Auth::user()->role === 'penduduk') {
            if ($penduduk->id !== AuthPenduduk()->id) {
                sweetalert()->error('Anda tidak dapat mengakses NIK selain milik Anda.');
                return redirect()->route('utama.cekNIKFormPengajuan');
            }
        }

        return redirect()->route('utama.pengajuanForm', ['nik' => $request->nik]);
    }

    public function cekNIKFormPengajuanRiwayat(Request $request)
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'kades'])) {
            abort(403, 'Halaman ini tidak dapat diakses oleh admin atau kades.');
        }

        return view('pages.utama.cekNIKFormPengajuanRiwayat', [
            'title' => 'Riwayat Pengajuan - Sistem Informasi Desa Bungku'
        ]);
    }

    public function cekNIKPengajuanRiwayatStore(Request $request)
    {
        $request->validate([
            'nik' => 'required|numeric|digits:16'
        ]);

        $penduduk = Penduduk::where('nik', $request->nik)->first();

        if (!$penduduk) {
            sweetalert()->error('Penduduk tidak ditemukan!');
            return redirect()->route('utama.cekNIKFormPengajuanRiwayat');
        }

        if (Auth::check() && Auth::user()->role === 'penduduk') {
            if ($penduduk->id !== AuthPenduduk()->id) {
                sweetalert()->error('Anda tidak dapat mengakses NIK selain milik Anda.');
                return redirect()->route('utama.cekNIKFormPengajuanRiwayat');
            }
        }

        return redirect()->route('utama.pengajuanRiwayat', ['nik' => $request->nik]);
    }


    public function pengajuanForm(Request $request)
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'kades'])) {
            abort(403, 'Halaman ini tidak dapat diakses oleh admin atau kades.');
        }

        $last = PengajuanSurat::latest()->first();

        if ($last && preg_match('/PNJ-(\d+)/', $last->nomor_pengajuan, $matches)) {
            $lastNumber = (int) $matches[1];
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $nomorPengajuan = 'PNJ-' . str_pad($newNumber, 5, '0', STR_PAD_LEFT);

        $pengajuanPending = PengajuanSurat::where('penduduk_id', AuthPenduduk()->id)
            ->where('status', 'pending')
            ->exists();

        return view('pages.utama.pengajuanForm', compact('nomorPengajuan', 'pengajuanPending'), [
            'title' => 'Pengajuan Surat - Sistem Informasi Desa Bungku'
        ]);
    }

    public function pengajuanStore(Request $request)
    {
        $request->validate([
            'nomor_pengajuan' => 'required|string|max:255|unique:pengajuan_surats,nomor_pengajuan',
            'jenis_surat' => 'required|string|in:Surat Keterangan Domisili,Surat Keterangan Tidak Mampu,Surat Keterangan Usaha,Surat Keterangan Belum Menikah,Lainnya',
            'keperluan' => 'required|string|max:1000',
            'file_lampiran' => 'required|array',
            'file_lampiran.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $lampiranPath = [];
            if ($request->hasFile('file_lampiran')) {
                foreach ($request->file('file_lampiran') as $file) {
                    $lampiranPath[] = $file->store('file_lampirans', 'public');
                }
            }

            PengajuanSurat::create([
                'penduduk_id' => AuthPenduduk()->id,
                'nomor_pengajuan' => $request->nomor_pengajuan,
                'jenis_surat' => $request->jenis_surat,
                'keperluan' => $request->keperluan,
                'tanggal_pengajuan' => now(),
                'file_lampiran' => json_encode($lampiranPath)
            ]);

            DB::commit();

            toastr()->success('Pengajuan surat berhasil dikirim!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();
            sweetalert()->error('Terjadi kesalahan');
            return back()->withInput();
        }
    }

    public function pengajuanRiwayat(Request $request)
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'kades'])) {
            abort(403, 'Halaman ini tidak dapat diakses oleh admin atau kades.');
        }

        $penduduk = AuthPenduduk();

        if (!$penduduk) {
            abort(403, 'Akses tidak valid. Penduduk tidak ditemukan.');
        }

        $pengajuan = PengajuanSurat::where('penduduk_id', $penduduk->id)
            ->orderByDesc('tanggal_pengajuan')
            ->get();

        return view('pages.utama.pengajuanRiwayat', compact('pengajuan'), [
            'title' => 'Riwayat Pengajuan - Sistem Informasi Desa Bungku',
        ]);
    }

    public function pengaduanForm(Request $request)
    {
        if (Auth::check() && in_array(Auth::user()->role, ['admin', 'kades'])) {
            abort(403, 'Halaman ini tidak dapat diakses oleh admin atau kades.');
        }

        return view('pages.utama.pengaduanForm', [
            'title' => 'Pengaduan Masyarakat - Sistem Informasi Desa Bungku'
        ]);
    }

    public function pengaduanStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string|max:5000',
            'lampiran' => 'nullable|array',
            'lampiran.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $lampiranPath = [];
            if ($request->hasFile('lampiran')) {
                foreach ($request->file('lampiran') as $file) {
                    $lampiranPath[] = $file->store('lampiran_pengaduan', 'public');
                }
            }

            Pengaduan::create([
                'penduduk_id' => AuthPenduduk()->id,
                'judul' => $request->judul,
                'isi' => $request->isi,
                'tanggal_pengaduan' => now(),
                'lampiran' => $lampiranPath ? json_encode($lampiranPath) : null,
            ]);

            DB::commit();

            toastr()->success('Pengaduan berhasil dikirim!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();
            sweetalert()->error('Terjadi kesalahan saat mengirim pengaduan.');
            return back()->withInput();
        }
    }

    public function cetakSurat($nik)
    {
        $pengajuan = PengajuanSurat::with('penduduk')
            ->whereHas('penduduk', function ($query) use ($nik) {
                $query->where('nik', $nik);
            })
            ->where('penduduk_id', AuthPenduduk()->id)
            ->firstOrFail();

        $slugJenisSurat = Str::slug($pengajuan->jenis_surat);

        $view = match ($pengajuan->jenis_surat) {
            'Surat Keterangan Domisili' => 'components/surat/skd',
            'Surat Keterangan Tidak Mampu' => 'components/surat/sktm',
            'Surat Keterangan Usaha' => 'components/surat/sku',
            'Surat Keterangan Belum Menikah' => 'components/surat/skbm',
            'Surat Keterangan Kematian' => 'components/surat/skk',
            default => abort(404)
        };

        $dataSurat = $pengajuan;

        $pdf = PDF::loadView($view, compact('dataSurat'))->setPaper('A4', 'portrait');
        return $pdf->stream("surat_{$slugJenisSurat}_{$nik}.pdf");
    }
}
