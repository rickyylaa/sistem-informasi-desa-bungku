<x-utama-layout :title="$title">
    <section id="hero" class="hero section dark-background">
        <img src="dist/img/world-dotted-map.png" alt="" class="hero-bg" data-aos="fade-in">
        <div class="container">
            <div class="row gy-4 d-flex justify-content-between">
                <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
                    <h2 data-aos="fade-up">Sistem Informasi Pelayanan Desa Bungku</h2>
                    <p data-aos="fade-up" data-aos-delay="100">
                        Layanan terpadu untuk pengajuan surat administrasi dan pengaduan masyarakat Desa Bungku.
                        Ajukan permohonan surat atau laporkan keluhan secara online tanpa antri, dengan proses cepat dan transparan.
                    </p>
                    <div class="row gy-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="col-lg-3 col-6">
                            <div class="stats-item text-center w-100 h-100">
                                <span data-purecounter-start="0" data-purecounter-end="{{ $totalPengajuanSurat }}" data-purecounter-duration="1" class="purecounter">{{ $totalPengajuanSurat }}</span>
                                <p>Pengajuan Surat</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="stats-item text-center w-100 h-100">
                                <span data-purecounter-start="0" data-purecounter-end="{{ $totalPengaduan }}" data-purecounter-duration="1" class="purecounter">{{ $totalPengaduan }}</span>
                                <p>Pengaduan Masyarakat</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="stats-item text-center w-100 h-100">
                                <span data-purecounter-start="0" data-purecounter-end="{{ $persenTerselesaikan }}" data-purecounter-duration="1" class="purecounter">{{ $persenTerselesaikan }}%</span>
                                <p>Terselesaikan</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="stats-item text-center w-100 h-100">
                                <span data-purecounter-start="0" data-purecounter-end="24" data-purecounter-duration="1" class="purecounter">24</span>
                                <p>Jam Respon</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-out">
                    <img src="dist/img/element/kades.png" class="img-fluid mb-3 mb-lg-0" alt="">
                </div>
            </div>
        </div>
    </section>

    <section id="featured-services" class="featured-services section">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon flex-shrink-0"><i class="fa-solid fa-envelope-open-text"></i></div>
                    <div>
                        <h4 class="title">Pengajuan Surat</h4>
                        <p class="description">Ajukan berbagai jenis surat administrasi seperti surat keterangan, domisili, dan lainnya secara online tanpa harus datang ke kantor desa.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon flex-shrink-0"><i class="fa-solid fa-comments"></i></div>
                    <div>
                        <h4 class="title">Pengaduan Masyarakat</h4>
                        <p class="description">Laporkan masalah atau keluhan di lingkungan desa Anda, seperti infrastruktur, layanan publik, dan sosial secara cepat dan transparan.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="300">
                    <div class="icon flex-shrink-0"><i class="fa-solid fa-circle-info"></i></div>
                    <div>
                        <h4 class="title">Informasi Layanan</h4>
                        <p class="description">Dapatkan informasi terkait layanan desa, jadwal kegiatan, dan pengumuman penting yang disampaikan langsung oleh pemerintah desa.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about section">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6 position-relative align-self-start order-lg-last order-first" data-aos="fade-up" data-aos-delay="200">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d255174.60159946838!2d103.3127225!3d-2.11389905!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e2fed1d7ef9263b%3A0xc1a893b791fa097b!2sBungku%2C%20Bajubang%2C%20Batang%20Hari%20Regency%2C%20Jambi!5e0!3m2!1sen!2sid!4v1753296722088!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="col-lg-6 content order-last order-lg-first" data-aos="fade-up" data-aos-delay="100">
                    <h3>Tentang Desa Bungku</h3>
                    <p>
                        Desa Bungku terletak di Kecamatan Bajubang, Kabupaten Batanghari, Provinsi Jambi, Indonesia. Desa ini berkomitmen untuk menjaga keamanan, ketertiban, dan pelayanan publik yang transparan dengan melibatkan partisipasi aktif warga. Pemerintah Desa Bungku terus berinovasi dalam memberikan layanan terbaik melalui pemanfaatan teknologi informasi.
                    </p>
                    <ul>
                        <li>
                            <i class="bi bi-geo-alt"></i>
                            <div>
                                <h5>Lokasi</h5>
                                <p>Kec. Bajubang, Kab. Batanghari, Jambi, Indonesia</p>
                            </div>
                        </li>
                        <li>
                            <i class="bi bi-people"></i>
                            <div>
                                <h5>Populasi</h5>
                                <p>Lebih dari 15.000 warga yang tersebar di beberapa dusun dan RT</p>
                            </div>
                        </li>
                        <li>
                            <i class="bi bi-building"></i>
                            <div>
                                <h5>Kantor Desa</h5>
                                <p>Kantor Kepala Desa Bungku sebagai pusat layanan administrasi dan koordinasi pemerintahan desa</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</x-utama-layout>
