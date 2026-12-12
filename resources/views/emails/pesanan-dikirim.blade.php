@extends('emails.layout')

@section('judul', 'Pengiriman ' . $pesanan->kode_pesanan)

@section('isi')
    <p style="font-size:16px; margin:0 0 12px;">Halo {{ $pesanan->nama_pemesan }},</p>

    <p style="font-size:14px; line-height:1.6; margin:0 0 16px;">
        Pesanan <strong>{{ $pesanan->kode_pesanan }}</strong> sudah kami kemas dan serahkan ke kurir.
    </p>

    <table width="100%" cellpadding="0" cellspacing="0" style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:6px; font-size:14px; color:#1e3a8a;">
        <tr>
            <td style="padding:10px 16px 4px; width:140px;">Kurir</td>
            <td style="padding:10px 16px 4px; font-weight:bold;">{{ $pesanan->kurir ? strtoupper($pesanan->kurir) : '-' }}</td>
        </tr>
        <tr>
            <td style="padding:4px 16px;">Layanan</td>
            <td style="padding:4px 16px; font-weight:bold;">{{ $pesanan->layanan_kurir ?: '-' }}</td>
        </tr>
        <tr>
            <td style="padding:4px 16px 10px;">Perkiraan tiba</td>
            <td style="padding:4px 16px 10px; font-weight:bold;">{{ $pesanan->estimasi_kirim ?: '-' }}</td>
        </tr>
    </table>

    @include('emails._rincian')

    <p style="font-size:14px; line-height:1.6; margin:16px 0 0;">
        Terima kasih sudah berbelanja di {{ config('app.name') }}.
    </p>
@endsection
