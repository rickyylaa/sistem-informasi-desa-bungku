<x-kades-layout :title="$title">
    <x-breadcrumb title="Pengajuan Surat">
        <li class="breadcrumb-item active">
            <p>Pengajuan Surat</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-card>
            <x-card-header title="Data Pengajuan Surat"></x-card-header>
            <x-card-body>
                <x-search-input route="{{ route('kades.pengajuan') }}"></x-search-input>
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
                                        @if ($data->status == 'Diproses')
                                            <x-button-confirm id="{{ $data->id }}" resource="kades/pengajuan"></x-button-confirm>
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
        <x-modal target="lihatFileLampiran" title="File Lampiran" size="modal-lg">
            <div class="row mb-2">
                <div class="col-12">
                    <div id="preview-file-lampiran" class="p-3"></div>
                </div>
            </div>
        </x-modal>
    @endpush

    @push('script')
        <x-confirm-pengajuan></x-confirm-pengajuan>

        <script>
            $('#lihatFileLampiran').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/kades/pengajuan/' + id + '/file', function(data) {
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
</x-kades-layout>
