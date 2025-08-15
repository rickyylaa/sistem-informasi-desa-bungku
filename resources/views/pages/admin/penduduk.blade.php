<x-admin-layout :title="$title">
    <x-breadcrumb title="Penduduk">
        <li class="breadcrumb-item active">
            <p>Penduduk</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-card>
            <x-card-header title="Data Penduduk"></x-card-header>
            <x-card-body>
                <x-search-input route="{{ route('admin.penduduk') }}">
                    <x-button-create target="pendudukCreate"></x-button-create>
                </x-search-input>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Penduduk</th>
                            <th>NO HP</th>
                            <th>TTL</th>
                            <th>JK</th>
                            <th>Agama</th>
                            <th width="1%">Aksi</th>
                        </tr>
                    @endslot
                    @if (count($penduduk) > 0)
                        @foreach ($penduduk as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $penduduk->firstItem() + $index }}</td>
                                <td class="align-middle">
                                    <ul class="products-list product-list-in-card">
                                        <li class="item">
                                            <div class="product-img">
                                                <img src="{{ asset($data->getFoto()) }}" alt="Foto" class="img-size-50">
                                            </div>
                                            <div class="product-info">
                                                <a href="javascript:void(0)" class="product-title">{{ ucwords($data->nama) }}</a>
                                                <span class="product-description">
                                                    NIK: {{ $data->nik }}
                                                </span>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">
                                    <a href="https://wa.me/{{ $data->getNoHP() }}" class="text-info" target="_blank">
                                        {{ $data->getNoHP() }}
                                    </a>
                                </td>
                                <td class="align-middle">
                                    {{ ucwords($data->tempat_lahir) }}, {{ \Carbon\Carbon::parse($data->tanggal_lahir)->translatedFormat('d F Y') }}
                                </td>
                                <td class="align-middle">{{ str_replace(' ', '-', ucwords(str_replace('-', ' ', $data->jenis_kelamin))) }}</td>
                                <td class="align-middle">{{ ucwords($data->agama) }}</td>
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <x-button-detail target="pendudukDetail" id="{{ $data->id }}"></x-button-detail>
                                        <x-button-edit target="pendudukEdit" id="{{ $data->id }}"></x-button-edit>
                                        <x-button-delete id="{{ $data->id }}" resource="admin/penduduk"></x-button-delete>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data penduduk pada tabel ini.</td>
                        </tr>
                    @endif
                </x-table>
                <x-pagination :paginator="$penduduk"></x-pagination>
            </x-card-body>
        </x-card>
    </x-content>

    @push('modal')
        <x-modal target="pendudukCreate" title="Tambah Penduduk" size="modal-lg">
            <form method="POST" action="{{ route('admin.pendudukStore') }}" enctype="multipart/form-data" class="mb-2">
                @csrf
                <div class="row mb-2">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tambah_nik">Nomor Induk Kependudukan<span class="text-danger">*</span></label>
                            <input type="text" name="tambah_nik" id="tambah_nik" class="form-control" value="{{ old('tambah_nik') }}" placeholder="16 Digit Angka" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" required>
                            @error('tambah_nik') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tambah_nama">Nama<span class="text-danger">*</span></label>
                            <input type="text" name="tambah_nama" id="tambah_nama" class="form-control" value="{{ old('tambah_nama') }}" placeholder="Nama" required>
                            @error('tambah_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tambah_no_hp">Nomor HP<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">+62</span>
                                </div>
                                <input type="text" name="tambah_no_hp" id="tambah_no_hp" class="form-control" value="{{ old('tambah_no_hp') }}" placeholder="Contoh: 81234****" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);" required>
                            </div>
                            @error('tambah_no_hp') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tambah_tempat_lahir">Tempat Lahir<span class="text-danger">*</span></label>
                            <input type="text" name="tambah_tempat_lahir" id="tambah_tempat_lahir" class="form-control" value="{{ old('tambah_tempat_lahir') }}" placeholder="Tempat Lahir" required>
                            @error('tambah_tempat_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tambah_tanggal_lahir">Tanggal Lahir<span class="text-danger">*</span></label>
                            <input type="date" name="tambah_tanggal_lahir" id="tambah_tanggal_lahir" class="form-control" value="{{ old('tambah_tanggal_lahir') }}" required>
                            @error('tambah_tanggal_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tambah_jenis_kelamin">Jenis Kelamin<span class="text-danger">*</span></label>
                            <select name="tambah_jenis_kelamin" id="tambah_jenis_kelamin" class="form-control" required>
                                <option value="Laki-Laki" {{ old('tambah_jenis_kelamin') == 'Laki-Laki' ? 'selected' : '' }}>Laki-Laki</option>
                                <option value="Perempuan" {{ old('tambah_jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('tambah_jenis_kelamin') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tambah_agama">Agama<span class="text-danger">*</span></label>
                            <select name="tambah_agama" id="tambah_agama" class="form-control" required>
                                <option value="Islam" {{ old('tambah_agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ old('tambah_agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ old('tambah_agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('tambah_agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Budha" {{ old('tambah_agama') == 'Budha' ? 'selected' : '' }}>Budha</option>
                                <option value="Konghucu" {{ old('tambah_agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                            </select>
                            @error('tambah_agama') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tambah_pekerjaan">Pekerjaan<span class="text-danger">*</span></label>
                            <select name="tambah_pekerjaan" id="tambah_pekerjaan" class="form-control" required>
                                <option value="Mahasiswa"{{ old('tambah_pekerjaan') == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                <option value="Karyawan"{{ old('tambah_pekerjaan') == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
                                <option value="Wiraswasta"{{ old('tambah_pekerjaan') == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta</option>
                                <option value="Lainnya"{{ old('tambah_pekerjaan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('tambah_pekerjaan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tambah_status_perkawinan">Status Perkawinan<span class="text-danger">*</span></label>
                            <select name="tambah_status_perkawinan" id="tambah_status_perkawinan" class="form-control" required>
                                <option value="Belum Kawin"{{ old('tambah_status_perkawinan') == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                                <option value="Kawin"{{ old('tambah_status_perkawinan') == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                                <option value="Cerai Hidup"{{ old('tambah_status_perkawinan') == 'Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                                <option value="Cerai Mati"{{ old('tambah_status_perkawinan') == 'Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                            </select>
                            @error('tambah_status_perkawinan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tambah_foto_ktp">Foto KTP</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="tambah_foto_ktp" id="tambah_foto_ktp" class="custom-file-input" accept="image/*">
                                    <label class="custom-file-label" for="tambah_foto_ktp">Pilih file</label>
                                </div>
                            </div>
                            @error('tambah_foto_ktp') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tambah_foto">Foto</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="tambah_foto" id="tambah_foto" class="custom-file-input" accept="image/*">
                                    <label class="custom-file-label" for="tambah_foto">Pilih file</label>
                                </div>
                            </div>
                            @error('tambah_foto') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_alamat">Alamat</label>
                            <textarea name="tambah_alamat" id="tambah_alamat" class="form-control" placeholder="Alamat" rows="3">{{ old('tambah_alamat') }}</textarea>
                            @error('tambah_alamat') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>

        <x-modal target="pendudukEdit" title="Edit Penduduk" size="modal-lg">
            <form method="POST" enctype="multipart/form-data" class="mb-2">
                @csrf @method('PUT')
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_username">Username<span class="text-danger">*</span></label>
                            <input type="text" name="edit_username" id="edit_username" class="form-control" value="{{ old('edit_username') }}" placeholder="Username" required>
                            @error('edit_username') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="edit_password">Password<span class="text-danger">*</span></label>
                            <input type="password" name="edit_password" id="edit_password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                            @error('edit_password') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="edit_password_confirmation">Konfirmasi Password<span class="text-danger">*</span></label>
                            <input type="password" name="edit_password_confirmation" id="edit_password_confirmation" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                        </div>
                    </div>
                    <div class="col-12">
                        <caption> <hr> </caption>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="edit_nik">Nomor Induk Kependudukan<span class="text-danger">*</span></label>
                            <input type="text" name="edit_nik" id="edit_nik" class="form-control" value="{{ old('edit_nik') }}" placeholder="16 Digit Angka" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" required>
                            @error('edit_nik') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="edit_nama">Nama<span class="text-danger">*</span></label>
                            <input type="text" name="edit_nama" id="edit_nama" class="form-control" value="{{ old('edit_nama') }}" placeholder="Nama" required>
                            @error('edit_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="edit_no_hp">Nomor HP<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">+62</span>
                                </div>
                                <input type="text" name="edit_no_hp" id="edit_no_hp" class="form-control" value="{{ old('edit_no_hp') }}" placeholder="Contoh: 81234****" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);" required>
                            </div>
                            @error('edit_no_hp') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="edit_tempat_lahir">Tempat Lahir<span class="text-danger">*</span></label>
                            <input type="text" name="edit_tempat_lahir" id="edit_tempat_lahir" class="form-control" value="{{ old('edit_tempat_lahir') }}" placeholder="Tempat Lahir" required>
                            @error('edit_tempat_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="edit_tanggal_lahir">Tanggal Lahir<span class="text-danger">*</span></label>
                            <input type="date" name="edit_tanggal_lahir" id="edit_tanggal_lahir" class="form-control" value="{{ old('edit_tanggal_lahir') }}" required>
                            @error('edit_tanggal_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="edit_jenis_kelamin">Jenis Kelamin<span class="text-danger">*</span></label>
                            <select name="edit_jenis_kelamin" id="edit_jenis_kelamin" class="form-control" required>
                                <option value="Laki-Laki" {{ old('edit_jenis_kelamin') == 'Laki-Laki' ? 'selected' : '' }}>Laki-Laki</option>
                                <option value="Perempuan" {{ old('edit_jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('edit_jenis_kelamin') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="edit_agama">Agama<span class="text-danger">*</span></label>
                            <select name="edit_agama" id="edit_agama" class="form-control" required>
                                <option value="Islam" {{ old('edit_agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ old('edit_agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ old('edit_agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('edit_agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Budha" {{ old('edit_agama') == 'Budha' ? 'selected' : '' }}>Budha</option>
                                <option value="Konghucu" {{ old('edit_agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                            </select>
                            @error('edit_agama') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="edit_pekerjaan">Pekerjaan<span class="text-danger">*</span></label>
                            <select name="edit_pekerjaan" id="edit_pekerjaan" class="form-control" required>
                                <option value="Mahasiswa"{{ old('edit_pekerjaan') == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                <option value="Karyawan"{{ old('edit_pekerjaan') == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
                                <option value="Wiraswasta"{{ old('edit_pekerjaan') == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta</option>
                                <option value="Lainnya"{{ old('edit_pekerjaan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('edit_pekerjaan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="edit_status_perkawinan">Status Perkawinan<span class="text-danger">*</span></label>
                            <select name="edit_status_perkawinan" id="edit_status_perkawinan" class="form-control" required>
                                <option value="Belum Kawin"{{ old('edit_status_perkawinan') == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                                <option value="Kawin"{{ old('edit_status_perkawinan') == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                                <option value="Cerai Hidup"{{ old('edit_status_perkawinan') == 'Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                                <option value="Cerai Mati"{{ old('edit_status_perkawinan') == 'Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                            </select>
                            @error('edit_status_perkawinan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="edit_foto_ktp">Foto KTP</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="edit_foto_ktp" id="edit_foto_ktp" class="custom-file-input" accept="image/*">
                                    <label class="custom-file-label" for="edit_foto_ktp">Pilih file</label>
                                </div>
                            </div>
                            @error('edit_foto_ktp') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="edit_foto">Foto</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="edit_foto" id="edit_foto" class="custom-file-input" accept="image/*">
                                    <label class="custom-file-label" for="edit_foto">Pilih file</label>
                                </div>
                            </div>
                            @error('edit_foto') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="edit_alamat">Alamat</label>
                            <textarea name="edit_alamat" id="edit_alamat" class="form-control" placeholder="Alamat" rows="3">{{ old('edit_alamat') }}</textarea>
                            @error('edit_alamat') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Foto Sebelumnya</label>
                            <div id="preview-foto-ktp" class="text-start"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label></label>
                            <div id="preview-foto" class="text-start"></div>
                        </div>
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>

        <x-modal target="pendudukDetail" title="Detail Penduduk" size="modal-lg">
            <div class="row">
                <div class="col-6">
                    <div id="preview-foto" class="text-start"></div>
                </div>
                <div class="col-6">
                    <div class="table-responsive">
                        <table class="table">
                            <tr>
                                <th>Nama:</th>
                                <td data-field="nama"></td>
                            </tr>
                            <tr>
                                <th>NIK:</th>
                                <td data-field="nik"></td>
                            </tr>
                            <tr>
                                <th>NO HP:</th>
                                <td data-field="no_hp"></td>
                            </tr>
                            <tr>
                                <th>TTL:</th>
                                <td data-field="ttl"></td>
                            </tr>
                            <tr>
                                <th>JK:</th>
                                <td data-field="jenis_kelamin"></td>
                            </tr>
                            <tr>
                                <th>Agama:</th>
                                <td data-field="agama"></td>
                            </tr>
                            <tr>
                                <th>Pekerjaan:</th>
                                <td data-field="pekerjaan"></td>
                            </tr>
                            <tr>
                                <th>S.Perkawinan:</th>
                                <td data-field="status_perkawinan"></td>
                            </tr>
                            <tr>
                                <th>Alamat:</th>
                                <td data-field="alamat"></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </x-modal>
    @endpush

    @push('script')
        <x-confirm-delete></x-confirm-delete>
        <x-file-browser></x-file-browser>

        <script>
            $('#pendudukEdit').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/penduduk/' + id + '/edit', function(data) {
                    var modal = $(this);
                    modal.find('#user_id').val(data.user_id);
                    modal.find('#edit_username').val(data.user.username);

                    modal.find('#edit_nama').val(data.nama);
                    modal.find('#edit_nik').val(data.nik);
                    modal.find('#edit_nama').val(data.nama);
                    modal.find('#edit_no_hp').val(data.no_hp);
                    modal.find('#edit_tempat_lahir').val(data.tempat_lahir);
                    modal.find('#edit_tanggal_lahir').val(data.tanggal_lahir);
                    modal.find('#edit_jenis_kelamin').val(data.jenis_kelamin);
                    modal.find('#edit_agama').val(data.agama);
                    modal.find('#edit_pekerjaan').val(data.pekerjaan);
                    modal.find('#edit_status_perkawinan').val(data.status_perkawinan);
                    modal.find('#edit_alamat').val(data.alamat);

                    var previewContainer = modal.find('#preview-foto-ktp');
                    previewContainer.empty();
                    if (data.foto_ktp) {
                        var imgUrl = '/storage/' + data.foto_ktp;
                        previewContainer.append(`
                            <img src="${imgUrl}" alt="KTP" width="300" class="img-fluid">
                        `);
                    }

                    var previewContainer = modal.find('#preview-foto');
                    previewContainer.empty();
                    if (data.foto) {
                        var imgUrl = '/storage/' + data.foto;
                        previewContainer.append(`
                            <img src="${imgUrl}" alt="Avatar" width="300" class="img-fluid">
                        `);
                    }

                    modal.find('form').attr('action', '/admin/penduduk/' + id + '/update');
                }.bind(this));
            });
        </script>

        <script>
            $('#pendudukDetail').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/penduduk/' + id+ '/show', function (data) {
                    var modal = $('#pendudukDetail');

                    var previewFoto = modal.find('#preview-foto');
                    previewFoto.empty();
                    if (data.foto) {
                        previewFoto.append(`<img src="/storage/${data.foto}" alt="Foto" width="300" class="img-fluid">`);
                    }

                    modal.find('td[data-field="nama"]').text(data.nama);
                    modal.find('td[data-field="nik"]').text(data.nik);

                    let noHp = data.no_hp ?? '-';

                    if (noHp !== '-' && !noHp.startsWith('0')) {
                        noHp = '0' + noHp;
                    }

                    modal.find('td[data-field="no_hp"]').text(noHp);
                    modal.find('td[data-field="ttl"]').text(data.tempat_lahir + ', ' + data.tanggal_lahir);
                    modal.find('td[data-field="jenis_kelamin"]').text(data.jenis_kelamin);
                    modal.find('td[data-field="agama"]').text(data.agama);
                    modal.find('td[data-field="pekerjaan"]').text(data.pekerjaan ?? '-');
                    modal.find('td[data-field="status_perkawinan"]').text(data.status_perkawinan);
                    modal.find('td[data-field="alamat"]').text(data.alamat);
                });
            });
        </script>
    @endpush
</x-admin-layout>
