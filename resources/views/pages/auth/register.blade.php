<x-auth-layout page="register" :title="$title">
    <div class="card card-outline card-success">
        <div class="card-header text-center">
            <a href="{{ url('/') }}" class="h1 text-success">
                <b>Desa Bungku</b>
            </a>
        </div>
        <div class="card-body register-card-body">
            <form method="POST" action="{{ $route }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="input-group">
                            <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" placeholder="Nomor Induk Kependudukan (16 Digit)" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fa fa-solid fa-sharp fa-id-card"></span>
                                </div>
                            </div>
                        </div>
                        @error('nik') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-success btn-block">Daftar</button>
                    </div>
                </div>
            </form>
            <p class="mb-0 mt-2">
                <a href="{{ route('login') }}" class="text-success">Saya sudah terdaftar!</a>
            </p>
        </div>
    </div>
</x-auth-layout>
