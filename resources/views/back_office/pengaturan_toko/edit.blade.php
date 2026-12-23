@extends('layouts.admin')

@section('title', 'Pengaturan Toko')
@section('page-title', 'Pengaturan Toko')

@section('content')
    {{-- Pesan sukses/gagal sudah ditampilkan oleh layouts.admin --}}
    <form method="POST" action="{{ route('back-office.pengaturan_toko.update') }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title mb-0">Data Toko</h3></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="nama_toko">Nama toko</label>
                            <input type="text" id="nama_toko" name="nama_toko" class="form-control @error('nama_toko') is-invalid @enderror"
                                   value="{{ old('nama_toko', $toko->nama_toko) }}" required>
                            @error('nama_toko') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $toko->alamat) }}</textarea>
                            @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col">
                                <label class="form-label" for="telepon">Telepon</label>
                                <input type="text" id="telepon" name="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon', $toko->telepon) }}">
                                @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $toko->email) }}">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-5">
                                <label class="form-label" for="lintang">Lintang</label>
                                <input type="number" step="any" id="lintang" name="lintang" class="form-control @error('lintang') is-invalid @enderror"
                                       value="{{ old('lintang', $toko->lintang) }}" required>
                                @error('lintang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-5">
                                <label class="form-label" for="bujur">Bujur</label>
                                <input type="number" step="any" id="bujur" name="bujur" class="form-control @error('bujur') is-invalid @enderror"
                                       value="{{ old('bujur', $toko->bujur) }}" required>
                                @error('bujur') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-2">
                                <label class="form-label" for="zoom">Zoom</label>
                                <input type="number" id="zoom" name="zoom" min="3" max="21" class="form-control @error('zoom') is-invalid @enderror"
                                       value="{{ old('zoom', $toko->zoom) }}" required>
                            </div>
                        </div>
                        <div class="form-text mb-2">Seret penanda atau klik peta. Isian lintang dan bujur ikut berubah.</div>

                        {{-- Pengembangan N.1 no. 5: isi koordinat dari lokasi perangkat --}}
                        <div class="mb-3">
                            <button type="button" id="tombolLokasiSaya" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-crosshair me-1"></i> Gunakan Lokasi Saya
                            </button>
                            <div id="statusLokasiSaya" class="form-text" aria-live="polite"></div>
                        </div>

                        <button class="btn btn-primary">Simpan Pengaturan</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title mb-0">Lokasi di Peta</h3></div>
                    <div class="card-body p-0">
                        <div id="petaPengaturan"
                             data-map-id="{{ config('maps.map_id') }}"
                             style="width:100%; height:420px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('js')
    <script>
        // Dipanggil Google bila kunci API ditolak (salah, domain tidak diizinkan, dll.)
        window.gm_authFailure = function () {
            window.dispatchEvent(new Event('peta-gagal'));
        };
    </script>
    <script src="{{ asset('back_office/js/peta-pengaturan.js') }}"></script>
    @if (config('maps.kunci'))
        <script async
                src="https://maps.googleapis.com/maps/api/js?key={{ urlencode(config('maps.kunci')) }}&loading=async&callback=siapkanPeta&language=id&region=ID"
                onerror="window.dispatchEvent(new Event('peta-gagal'))"></script>
    @endif
    {{-- Tanpa kunci, script Google tidak dimuat; peta-pengaturan.js menampilkan pesan gagal setelah 10 detik --}}
@endpush
