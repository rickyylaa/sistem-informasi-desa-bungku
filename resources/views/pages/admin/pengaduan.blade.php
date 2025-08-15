<x-admin-layout :title="$title">
    <x-breadcrumb title="Pengaduan Masyarakat">
        <li class="breadcrumb-item active">
            <p>Pengaduan Masyarakat</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-card>
            <x-card-header title="Data Pengaduan Masyarakat"></x-card-header>
            <x-card-body>
                <x-search-input route="{{ route('admin.pengaduan') }}"></x-search-input>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Judul</th>
                            <th>Isi</th>
                            <th>Tanggal Pengaduan</th>
                            <th>Lampiran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    @endslot
                    @if (count($pengaduan) > 0)
                        @foreach ($pengaduan as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $pengaduan->firstItem() + $index }}</td>
                                <td class="align-middle">{{ ucwords($data->judul) }}</td>
                                <td class="align-middle">{{ ucwords($data->isi) }}</td>
                                <td class="align-middle"> {{ \Carbon\Carbon::parse($data->tanggal_pengaduan)->translatedFormat('d F Y') }}</td>
                                <td class="align-middle">
                                    <x-button-view target="lihatFileLampiran" id="{{ $data->id }}"></x-button-view>
                                </td>
                                <td class="align-middle"><span class="badge bg-info">{{ ucwords($data->status) }}</span></td>
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center align-items-center">
                                        @if ($data->status == 'Terkirim')
                                            <x-button-respond id="{{ $data->id }}" resource="admin/pengaduan"></x-button-respond>
                                        @elseif ($data->status == 'Ditanggapi')
                                            <x-button-complete id="{{ $data->id }}" resource="admin/pengaduan"></x-button-complete>
                                        @endif
                                        @if ($data->status == 'Terkirim' || $data->status == 'Selesai')
                                            <x-button-delete id="{{ $data->id }}" resource="admin/pengaduan"></x-button-delete>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                    @endif
                </x-table>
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
        <x-confirm-respond></x-confirm-respond>
        <x-confirm-complete></x-confirm-complete>
        <x-confirm-delete></x-confirm-delete>

        <script>
            $('#lihatFileLampiran').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/pengaduan/' + id + '/file', function(data) {
                    var previewContainer = $('#preview-file-lampiran');
                    previewContainer.empty();

                    try {
                        var fileLampiranArray = JSON.parse(data.lampiran);

                        fileLampiranArray.forEach(function(lampiran) {
                            var ext = lampiran.split('.').pop().toLowerCase();
                            var fileUrl = '/storage/' + lampiran;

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
                                var filename = lampiran.split('/').pop();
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
