<x-utama-layout :title="$title">
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(../dist/img/world-dotted-map.png);">
        <div class="container position-relative">
            <h1>Pengajuan Surat</h1>
            <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda numquam molestias.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="/">Beranda</a></li>
                    <li class="current">Pengajuan Surat</li>
                </ol>
            </nav>
        </div>
    </div>

    <section id="contact" class="contact section" style="margin-bottom: 10rem">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                @if ($pengajuanPending)
                    <div class="col-12">
                        <div class="alert alert-info">
                            <h4 class="text-info">Perhatian!</h4>
                            <p class="mb-0">Anda masih memiliki pengajuan yang sedang diproses. Silakan tunggu hingga pengajuan tersebut selesai sebelum membuat yang baru.</p>
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <div class="col-md-12 text-center">
                            <a href="{{ route('utama.cekNIKFormPengajuanRiwayat') }}" class="btn-getstarted">Cek Status Pengajuan?</a>
                        </div>
                    </div>
                @else
                    <div class="col-12">
                        <form method="POST" action="{{ route('utama.pengajuanStore') }}" class="php-email-form" data-no-ajax novalidate enctype="multipart/form-data">
                            @csrf
                            <div class="row gy-4">
                                <div class="col-md-6">
                                <label for="lampiran" class="mb-2">Nomor Pengajuan</label>
                                    <input type="text" name="nomor_pengajuan" class="form-control" value="{{ $nomorPengajuan }}" readonly>
                                </div>
                                <div class="col-md-6">
                                <label for="lampiran" class="mb-2">Jenis Surat</label>
                                    <select name="jenis_surat" class="form-control" required>
                                        <option value="" selected disabled>Pilih salah satu</option>
                                        <option value="Surat Keterangan Domisili" {{ old('tambah_jenis_surat') == 'Surat Keterangan Domisili' ? 'selected' : '' }}>Surat Keterangan Domisili</option>
                                        <option value="Surat Keterangan Tidak Mampu" {{ old('tambah_jenis_surat') == 'Surat Keterangan Tidak Mampu' ? 'selected' : '' }}>Surat Keterangan Tidak Mampu</option>
                                        <option value="Surat Keterangan Usaha" {{ old('tambah_jenis_surat') == 'Surat Keterangan Usaha' ? 'selected' : '' }}>Surat Keterangan Usaha</option>
                                        <option value="Surat Keterangan Belum Menikah" {{ old('tambah_jenis_surat') == 'Surat Keterangan Belum Menikah' ? 'selected' : '' }}>Surat Keterangan Belum Menikah</option>
                                        <option value="Lainnya" {{ old('tambah_jenis_surat') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                <label for="lampiran" class="mb-2">File Pendukung</label>
                                    <input type="file" name="file_lampiran[]" class="form-control" multiple required>
                                </div>
                                <div class="col-md-12">
                                <label for="lampiran" class="mb-2">Keperluan</label>
                                    <textarea name="keperluan" class="form-control" rows="6" placeholder="Keperluan" required></textarea>
                                </div>
                                <div class="col-md-12 text-center">
                                    <div class="loading">Loading</div>
                                    <button type="submit">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-utama-layout>
