<x-utama-layout :title="$title">
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(../../dist/img/world-dotted-map.png);">
        <div class="container position-relative">
            <h1>Riwayat Pengajuan</h1>
            <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda numquam molestias.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="/">Beranda</a></li>
                    <li class="current">Riwayat Pengajuan</li>
                </ol>
            </nav>
        </div>
    </div>

    <section id="alt-pricing" class="alt-pricing section" style="margin-bottom: 10rem">
        <div class="container">
            @if ($pengajuan->isEmpty())
                <div class="col-12">
                    <div class="alert alert-info">
                        <h4 class="text-info">Informasi!</h4>
                        <p class="mb-0">Tidak ada data pengajuan yang di ajukan.</p>
                    </div>
                </div>
                <div class="col-12 text-center">
                    <div class="col-md-12 text-center">
                        <a href="{{ route('utama.cekNIKFormPengajuan') }}" class="btn-getstarted">Ajukan surat?</a>
                    </div>
                </div>
            @else
                @foreach ($pengajuan as $data)
                    <div class="row gy-4 pricing-item mt-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="col-lg-3 d-flex align-items-center justify-content-center">
                            <h5 class="mb-0">{{ $data->nomor_pengajuan }}</h5>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <span class="badge bg-info">{{ $data->jenis_surat }}</span>
                            </div>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center justify-content-center">
                            <ul class="mb-0">
                                <li>
                                    <i class="bi bi-calendar-check me-2"></i>
                                    <span>{{ \Carbon\Carbon::parse($data->tanggal_pengajuan)->translatedFormat('d F Y') }}</span>
                                </li>
                                <li>
                                    <i class="bi bi-card-text me-2"></i>
                                    <span>Keperluan: {{ $data->keperluan }}</span>
                                </li>
                                <li>
                                    <i class="bi bi-info-circle me-2"></i>
                                    <span>Status: {{ $data->status }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                @if($data->status === 'Selesai')
                                    <a href="{{ route('utama.cetakSurat', ['nik' => $data->penduduk->nik]) }}" target="_blank" class="buy-btn">Cetak Surat</a>
                                @else
                                    <span class="badge bg-secondary">Menunggu Konfirmasi</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>
</x-utama-layout>
