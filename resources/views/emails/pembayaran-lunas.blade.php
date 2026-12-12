@extends('emails.layout')

@section('judul', 'Pembayaran ' . $pesanan->kode_pesanan)

@section('isi')
    <p style="font-size:16px; margin:0 0 12px;">Halo {{ $pesanan->nama_pemesan }},</p>

    <table width="100%" cellpadding="0" cellspacing="0" style="background:#ecfdf5; border:1px solid #a7f3d0; border-radius:6px;">
        <tr>
            <td style="padding:14px 16px; font-size:14px; color:#065f46;">
                <strong>Pembayaran diterima.</strong>
                Pesanan {{ $pesanan->kode_pesanan }} lunas pada
                {{ $pesanan->dibayar_pada?->translatedFormat('d F Y, H:i') ?? '-' }} WITA.
            </td>
        </tr>
    </table>

    @include('emails._rincian')

    <p style="font-size:14px; line-height:1.6; margin:16px 0 0;">
        Pesanan segera kami kemas. Simpan email ini sebagai bukti pembayaran.
    </p>
@endsection
