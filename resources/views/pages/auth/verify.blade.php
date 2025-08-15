<x-auth-layout page="register" :title="$title">
    <div class="card card-outline card-success">
        <div class="card-header text-center">
            <a href="{{ url('/') }}" class="h1 text-success">
                <b>Desa Bungku</b>
            </a>
        </div>
        <div class="card-body login-card-body">
            <p class="login-box-msg">Lengkapi data diri Anda</p>
            <form method="POST" action="{{ route('verify.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="input-group">
                            <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="Username" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa-sharp fa-solid fa-envelope"></span>
                                </div>
                            </div>
                        </div>
                        @error('nik') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password">
                            <div class="input-group-append">
                                <button type="button" class="input-group-text toggle-password" data-target="password">
                                    <span class="fa fa-solid fa-sharp fa-lock"></span>
                                </button>
                            </div>
                        </div>
                        @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control @error('password') is-invalid @enderror" placeholder="Konfirmasi Password">
                            <div class="input-group-append">
                                <button type="button" class="input-group-text toggle-password" data-target="password_confirmation">
                                    <span class="fa fa-solid fa-sharp fa-lock"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama Lengkap" value="{{ old('nama') }}" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa-sharp fa-solid fa-user"></span>
                                </div>
                            </div>
                        </div>
                        @error('nama') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <input type="text" name="no_hp" id="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}" placeholder="Nomor HP (opsional)" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa-sharp fa-solid fa-phone"></span>
                                </div>
                            </div>
                        </div>
                        @error('no_hp') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror" placeholder="Tempat Lahir" value="{{ old('tempat_lahir') }}" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa-sharp fa-solid fa-map-marker-alt"></span>
                                </div>
                            </div>
                        </div>
                        @error('tempat_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir') }}" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa-sharp fa-solid fa-calendar"></span>
                                </div>
                            </div>
                        </div>
                        @error('tanggal_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="">Jenis Kelamin</option>
                                <option value="Laki-Laki" {{ old('jenis_kelamin') == 'Laki-Laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa-sharp fa-solid fa-venus-mars"></span>
                                </div>
                            </div>
                        </div>
                        @error('jenis_kelamin') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <select name="agama" class="form-control @error('agama') is-invalid @enderror" required>
                                <option value="">Agama</option>
                                <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Budha" {{ old('agama') == 'Budha' ? 'selected' : '' }}>Budha</option>
                                <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                            </select>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa-sharp fa-solid fa-pray"></span>
                                </div>
                            </div>
                        </div>
                        @error('agama') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <input type="text" name="pekerjaan" class="form-control @error('pekerjaan') is-invalid @enderror" placeholder="Pekerjaan (opsional)" value="{{ old('pekerjaan') }}">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa-sharp fa-solid fa-briefcase"></span>
                                </div>
                            </div>
                        </div>
                        @error('pekerjaan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <select name="status_perkawinan" class="form-control @error('status_perkawinan') is-invalid @enderror" required>
                                <option value="">Status Perkawinan</option>
                                <option value="Belum Kawin" {{ old('status_perkawinan') == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                                <option value="Kawin" {{ old('status_perkawinan') == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                                <option value="Cerai Hidup" {{ old('status_perkawinan') == 'Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                                <option value="Cerai Mati" {{ old('status_perkawinan') == 'Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                            </select>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa-sharp fa-solid fa-heart"></span>
                                </div>
                            </div>
                        </div>
                        @error('status_perkawinan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" name="foto_ktp" id="foto_ktp" class="custom-file-input @error('foto_ktp') is-invalid @enderror" accept="image/*" required>
                                <label class="custom-file-label" for="foto_ktp">Foto KTP</label>
                            </div>
                        </div>
                        @error('foto_ktp') <span class="text-peach small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <div class="input-group">
                            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat Lengkap" required>{{ old('alamat') }}</textarea>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa-sharp fa-solid fa-map-marked-alt"></span>
                                </div>
                            </div>
                        </div>
                        @error('alamat') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success btn-block">Selesai Registrasi</button>
                    </div>
                </div>
            </form>
            <p class="mb-0 mt-2">
                <a href="{{ route('register') }}" class="text-success">Kembali ke halaman sebelumnya</a>
            </p>
        </div>
    </div>

    @push('script')
        <x-file-browser></x-file-browser>
    @endpush
</x-auth-layout>
