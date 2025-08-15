<x-utama-layout :title="$title">
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(../dist/img/world-dotted-map.png);">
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

    <section id="contact" class="contact section" style="margin-bottom: 10rem">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                <div class="col-12">
                    <form method="POST" action="{{ route('utama.cekNIKPengajuanRiwayatStore') }}" class="php-email-form" data-no-ajax novalidate>
                        @csrf
                        <div class="row gy-4">
                            @auth
                                <div class="col-12">
                                    <input type="text" name="nik" class="form-control" placeholder="Masukan Nomor Induk Kependudukan" value="{{ AuthPenduduk()->nik }}" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" readonly required>
                                </div>
                            @else
                                <div class="col-12">
                                    <input type="text" name="nik" class="form-control" placeholder="Masukan Nomor Induk Kependudukan" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" disabled required>
                                </div>
                            @endauth
                            @auth
                                <div class="col-md-12 text-center">
                                    <div class="loading">Loading</div>
                                    <button type="submit">Cek NIK</button>
                                </div>
                            @else
                                <div class="col-md-12 text-center">
                                    <a href="{{ route('login.role', ['role' => 'penduduk']) }}" class="btn-getstarted">Masuk Terlebih Dahulu!</a>
                                </div>
                            @endauth
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-utama-layout>
