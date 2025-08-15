<x-utama-layout :title="$title">
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(../dist/img/world-dotted-map.png);">
        <div class="container position-relative">
            <h1>Pengaduan Masyarakat</h1>
            <p>Silakan isi form berikut untuk menyampaikan pengaduan Anda.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="/">Beranda</a></li>
                    <li class="current">Pengaduan Masyarakat</li>
                </ol>
            </nav>
        </div>
    </div>

    <section id="contact" class="contact section" style="margin-bottom: 10rem">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                <div class="col-12">
                    <form method="POST" action="{{ route('utama.pengaduanStore') }}" class="php-email-form" data-no-ajax novalidate enctype="multipart/form-data">
                        @csrf
                        <div class="row gy-4">
                            <div class="col-md-12">
                                <label for="lampiran" class="mb-2">Judul Pengaduan</label>
                                <input type="text" name="judul" class="form-control" placeholder="Judul Pengaduan" value="{{ old('judul') }}" required>
                            </div>
                            <div class="col-md-12">
                                <label for="lampiran" class="mb-2">Lampiran</label>
                                <input type="file" name="lampiran[]" class="form-control" multiple>
                            </div>
                            <div class="col-md-12">
                                <label for="lampiran" class="mb-2">Isi Pengaduan</label>
                                <textarea name="isi" class="form-control" rows="6" placeholder="Isi Pengaduan" required>{{ old('isi') }}</textarea>
                            </div>
                            <div class="col-md-12 text-center">
                                <div class="loading">Loading</div>
                                <button type="submit">Kirim Pengaduan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-utama-layout>
