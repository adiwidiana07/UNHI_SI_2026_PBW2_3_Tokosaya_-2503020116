@extends('layouts.admin')

@section('title', 'Riwayat WhatsApp')
@section('page-title', 'Riwayat WhatsApp')

@section('content')

    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title mb-0">Kirim Pesan Uji</h3>
        </div>
        <form method="POST" action="{{ route('back-office.whatsapp.uji') }}" class="card-body">
            @csrf
            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="nomor" class="form-control" placeholder="08xxxxxxxxxx"
                           value="{{ old('nomor') }}" required>
                </div>
                <div class="col-md-7">
                    <input type="text" name="isi" class="form-control" placeholder="Isi pesan"
                           value="{{ old('isi', 'Uji coba sambungan WhatsApp') }}" maxlength="500" required>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary">Kirim</button>
                </div>
            </div>
            @if (config('fonnte.alihkan_ke'))
                <div class="form-text">Mode uji aktif: pesan dialihkan ke nomor FONNTE_ALIHKAN_KE.</div>
            @endif
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Pesan Terakhir</h3>
        </div>

        <div class="card-body p-0">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pesanan</th>
                        <th>Jenis</th>
                        <th>Tujuan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPesan as $pesan)
                        <tr>
                            <td>{{ $pesan->created_at->format('d/m/Y H:i') }}</td>
                            <td><code>{{ $pesan->pesanan?->kode_pesanan ?? '—' }}</code></td>
                            <td>{{ str_replace('_', ' ', $pesan->jenis) }}</td>
                            <td>{{ $pesan->tujuan }}</td>
                            <td>
                                @if ($pesan->berhasil)
                                    <span class="badge text-bg-success">Terkirim ke antrean</span>
                                @else
                                    <span class="badge text-bg-danger">Gagal</span>
                                    <div class="small text-secondary">{{ $pesan->alasan }}</div>
                                @endif
                            </td>
                            <td class="text-end">
                                @unless ($pesan->berhasil)
                                    <form method="POST" action="{{ route('back-office.whatsapp.kirim_ulang', $pesan) }}">
                                        @csrf
                                        <button class="btn btn-outline-primary btn-sm">Kirim Ulang</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">Belum ada pesan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">{{ $daftarPesan->links() }}</div>
    </div>

@endsection
