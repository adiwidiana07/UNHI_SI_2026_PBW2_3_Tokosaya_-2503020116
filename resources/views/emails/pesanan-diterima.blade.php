@extends('emails.layout')

@section('judul', 'Pesanan ' . $pesanan->kode_pesanan)

@section('isi')
    <p style="font-size:16px; margin:0 0 12px;">Halo {{ $pesanan->nama_pemesan }},</p>

    <p style="font-size:14px; line-height:1.6; margin:0;">
        Pesanan <strong>{{ $pesanan->kode_pesanan }}</strong> sudah kami terima.
        Silakan selesaikan pembayaran sebelum
        <strong>{{ $pesanan->batas_bayar?->translatedFormat('d F Y, H:i') ?? '24 jam' }} WITA</strong>.
    </p>

    @include('emails._rincian')

    <p style="font-size:14px; line-height:1.6; margin:16px 0 0;">
        Kami akan mengirim email berikutnya begitu pembayaran diterima.
    </p>
@endsection
