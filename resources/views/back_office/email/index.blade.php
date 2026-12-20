@extends('layouts.admin')

@section('title', 'Riwayat Email')
@section('page-title', 'Riwayat Email')

@section('content')

    <div class="alert alert-light border mb-3">
        Terkirim dalam 24 jam terakhir:
        <strong>{{ $terkirimHariIni }}</strong> dari batas {{ config('mail.batas_harian') }}
        · Pengirim: <code>{{ config('mail.default') }}</code>
        @if (config('mail.alihkan_ke'))
            · <span class="text-warning">Mode uji: semua email dialihkan</span>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Email Terakhir</h3>
        </div>

        <div class="card-body p-0">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pesanan</th>
                        <th>Subjek</th>
                        <th>Tujuan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarEmail as $email)
                        <tr>
                            <td>{{ $email->created_at->format('d/m/Y H:i') }}</td>
                            <td><code>{{ $email->pesanan?->kode_pesanan ?? '—' }}</code></td>
                            <td>{{ $email->subjek }}</td>
                            <td>{{ $email->tujuan }}</td>
                            <td>
                                @if ($email->berhasil)
                                    <span class="badge text-bg-success">Diterima server</span>
                                @else
                                    <span class="badge text-bg-danger">Gagal</span>
                                    <div class="small text-secondary">{{ $email->alasan }}</div>
                                @endif
                            </td>
                            <td class="text-end">
                                @unless ($email->berhasil)
                                    <form method="POST" action="{{ route('back-office.email.kirim_ulang', $email) }}">
                                        @csrf
                                        <button class="btn btn-outline-primary btn-sm">Kirim Ulang</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">Belum ada email.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">{{ $daftarEmail->links() }}</div>
    </div>

@endsection
