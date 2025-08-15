<x-admin-layout :title="$title">
    <x-breadcrumb title="Pengajuan Surat">
        <li class="breadcrumb-item active">
            <p>Pengajuan Surat</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-card>
            <x-card-header title="Data Pengajuan Surat"></x-card-header>
            <x-card-body>
                <x-search-input route="{{ route('admin.pengajuan') }}">
                    <x-button-create target="pengajuanCreate"></x-button-create>
                </x-search-input>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No. Pengajuan</th>
                            <th>Penduduk</th>
                            <th width="1%">Jenis Surat</th>
                            <th>Keperluan</th>
                            <th width="1%">Tanggal Pengajuan</th>
                            <th width="1%">File Lampiran</th>
                            <th width="1%">Status</th>
                            <th width="1%">Aksi</th>
                        </tr>
                    @endslot
                    @if (count($pengajuan) > 0)
                        @foreach ($pengajuan as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $data->nomor_pengajuan }}</td>
                                <td class="align-middle">
                                    <ul class="products-list product-list-in-card">
                                        <li class="item">
                                            <div class="product-img">
                                                <img src="{{ asset($data->penduduk->getFoto()) }}" alt="Foto" class="img-size-50">
                                            </div>
                                            <div class="product-info">
                                                <a href="javascript:void(0)" class="product-title">{{ ucwords($data->penduduk->nama) }}</a>
                                                <span class="product-description">
                                                    NIK: {{ ucwords($data->penduduk->nik) }}
                                                </span>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">{{ ucwords($data->jenis_surat) }}</td>
                                <td class="align-middle">{{ ucwords($data->keperluan) }}</td>
                                <td class="align-middle">{{ \Carbon\Carbon::parse($data->tanggal_pengajuan)->translatedFormat('d F Y') }}</td>
                                <td class="align-middle">
                                    <x-button-view target="lihatFileLampiran" id="{{ $data->id }}"></x-button-view>
                                </td>
                                <td class="align-middle"><span class="badge bg-info">{{ ucwords($data->status) }}</span></td>
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center align-items-center">
                                        @if ($data->status == 'Pending')
                                            <x-button-reject target="pengajuanReject" id="{{ $data->id }}"></x-button-reject>
                                            <x-button-process id="{{ $data->id }}" resource="admin/pengajuan"></x-button-process>
                                        {{-- @elseif ($data->status == 'Diproses')
                                            <x-button-confirm id="{{ $data->id }}" resource="admin/pengajuan"></x-button-confirm> --}}
                                        @elseif ($data->status == 'Dikonfirmasi')
                                            <x-button-complete id="{{ $data->id }}" resource="admin/pengajuan"></x-button-complete>
                                        @endif
                                        @if ($data->status == 'Pending' || $data->status == 'Selesai')
                                            <x-button-delete id="{{ $data->id }}" resource="admin/pengajuan"></x-button-delete>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data pengajuan pada tabel ini.</td>
                        </tr>
                    @endif
                </x-table>
                <x-pagination :paginator="$pengajuan"></x-pagination>
            </x-card-body>
        </x-card>
    </x-content>

    @push('modal')
        <x-modal target="pengajuanCreate" title="Tambah Pengajuan Surat" size="modal-lg">
            <form method="POST" action="{{ route('admin.pengajuanStore') }}" enctype="multipart/form-data" class="mb-2">
                @csrf
                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tambah_nomor_pengajuan">Nomor Pengajuan<span class="text-danger">*</span></label>
                            <input type="text" name="tambah_nomor_pengajuan" id="tambah_nomor_pengajuan" class="form-control" value="{{ $nomorPengajuan }}" readonly>
                            @error('tambah_nomor_pengajuan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tambah_penduduk_id_display">Penduduk<span class="text-danger">*</span></label>
                            <input type="text" id="tambah_penduduk_id_display" class="form-control" placeholder="Klik untuk pilih penduduk" readonly data-toggle="modal" data-target="#pendudukModal">
                            <input type="hidden" name="tambah_penduduk_id" id="tambah_penduduk_id" required>
                            @error('tambah_penduduk_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_jenis_surat">Jenis Surat<span class="text-danger">*</span></label>
                            <select name="tambah_jenis_surat" id="tambah_jenis_surat" class="form-control" required>
                                <option value="" selected disabled>Pilih salah satu</option>
                                <option value="Surat Keterangan Domisili" {{ old('tambah_jenis_surat') == 'Surat Keterangan Domisili' ? 'selected' : '' }}>Surat Keterangan Domisili</option>
                                <option value="Surat Keterangan Tidak Mampu" {{ old('tambah_jenis_surat') == 'Surat Keterangan Tidak Mampu' ? 'selected' : '' }}>Surat Keterangan Tidak Mampu</option>
                                <option value="Surat Keterangan Usaha" {{ old('tambah_jenis_surat') == 'Surat Keterangan Usaha' ? 'selected' : '' }}>Surat Keterangan Usaha</option>
                                <option value="Surat Keterangan Belum Menikah" {{ old('tambah_jenis_surat') == 'Surat Keterangan Belum Menikah' ? 'selected' : '' }}>Surat Keterangan Belum Menikah</option>
                                <option value="Lainnya" {{ old('tambah_jenis_surat') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('tambah_jenis_surat') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_file_lampiran[]">File Lampiran</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="tambah_file_lampiran[]" id="tambah_file_lampiran[]" class="custom-file-input" multiple>
                                    <label class="custom-file-label" for="tambah_file_lampiran[]">Pilih file</label>
                                </div>
                            </div>
                            @error('tambah_file_lampiran[]') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="tambah_keperluan">Keperluan</label>
                            <textarea name="tambah_keperluan" id="tambah_keperluan" class="form-control" placeholder="Keperluan" rows="3">{{ old('tambah_keperluan') }}</textarea>
                            @error('tambah_keperluan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>

        <x-modal target="pendudukModal" title="Data Penduduk" size="modal-lg">
            <div class="mb-3">
                <input type="text" id="searchPenduduk" class="form-control" placeholder="Cari penduduk...">
            </div>
            <x-table>
                @slot('thead')
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>NO KK</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Aksi</th>
                    </tr>
                @endslot
                @foreach ($penduduk as $data)
                    <tr>
                        <td class="text-center align-middle">{{ $loop->iteration }}</td>
                        <td class="align-middle">{{ $data->nik }}</td>
                        <td class="align-middle">{{ $data->no_kk }}</td>
                        <td class="align-middle">{{ $data->nama }}</td>
                        <td class="align-middle">{{ str_replace(' ', '-', ucwords(str_replace('-', ' ', $data->jenis_kelamin))) }}</td>
                        <td class="align-middle">
                            <button type="button" class="btn btn-sm btn-primary pilih-penduduk"
                                data-id="{{ $data->id }}"
                                data-nama="{{ $data->nama }}">
                                Pilih
                            </button>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        </x-modal>

        <x-modal target="pengajuanReject" title="Tolak Pengajuan Surat" size="modal-lg">
            <form method="POST" enctype="multipart/form-data" class="mb-2">
                @csrf @method('PUT')
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="alasan">Alasan</label>
                            <textarea name="alasan" id="alasan" class="form-control" placeholder="Alasan" rows="5">{{ old('alasan') }}</textarea>
                            @error('alasan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>

        <x-modal target="lihatFileLampiran" title="File Lampiran" size="modal-lg">
            <div class="row mb-2">
                <div class="col-12">
                    <div id="preview-file-lampiran" class="p-3"></div>
                </div>
            </div>
        </x-modal>
    @endpush

    @push('script')
        <x-confirm-delete></x-confirm-delete>
        <x-confirm-process></x-confirm-process>
        {{-- <x-confirm-pengajuan></x-confirm-pengajuan> --}}
        <x-confirm-complete></x-confirm-complete>
        <x-file-browser></x-file-browser>

        <script>
            document.querySelectorAll('.pilih-penduduk').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    const nama = this.dataset.nama;

                    document.getElementById('tambah_penduduk_id').value = id;
                    document.getElementById('tambah_penduduk_id_display').value = nama;

                    $('#pendudukModal').modal('hide');
                    setTimeout(() => {
                        $('#pengajuanCreate').modal('show');
                    }, 300);
                });
            });

            document.getElementById('tambah_penduduk_id_display').addEventListener('click', function () {
                $('#pengajuanCreate').modal('hide');
                setTimeout(() => {
                    $('#pendudukModal').modal('show');
                }, 300);
            });

            document.getElementById('searchPenduduk').addEventListener('input', function () {
                const search = this.value.toLowerCase();
                document.querySelectorAll('#pendudukModal table tbody tr').forEach(row => {
                    const rowText = row.innerText.toLowerCase();
                    row.style.display = rowText.includes(search) ? '' : 'none';
                });
            });
        </script>

        <script>
            $('#pengajuanReject').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/pengajuan/' + id + '/edit', function(data) {
                    var modal = $(this);
                    modal.find('form').attr('action', '/admin/pengajuan/' + id + '/reject');
                }.bind(this));
            });
        </script>

        <script>
            $('#lihatFileLampiran').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/pengajuan/' + id + '/file', function(data) {
                    var previewContainer = $('#preview-file-lampiran');
                    previewContainer.empty();

                    try {
                        var fileLampiranArray = JSON.parse(data.file_lampiran);

                        fileLampiranArray.forEach(function(file_lampiran) {
                            var ext = file_lampiran.split('.').pop().toLowerCase();
                            var fileUrl = '/storage/' + file_lampiran;

                            if (['jpg', 'jpeg', 'png', 'webp'].includes(ext)) {
                                previewContainer.append(`
                                    <div class="mb-2">
                                        <img src="${fileUrl}" alt="Lampiran" class="img-fluid rounded" width="300">
                                    </div>
                                `);
                            } else if (ext === 'pdf') {
                                previewContainer.append(`
                                    <div class="mb-2">
                                        <embed src="${fileUrl}" type="application/pdf" width="100%" height="400px" />
                                    </div>
                                `);
                            } else {
                                var filename = file_lampiran.split('/').pop();
                                previewContainer.append(`
                                    <div class="mb-2">
                                        <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-file-alt"></i> ${filename}
                                        </a>
                                    </div>
                                `);
                            }
                        });
                    } catch (err) {
                        previewContainer.html(`<p class="text-danger">Gagal memuat lampiran: ${err.message}</p>`);
                    }
                });
            });

        </script>
    @endpush
</x-admin-layout>
