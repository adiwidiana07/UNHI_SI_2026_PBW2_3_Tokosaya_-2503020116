@php
    $rp = fn ($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');
@endphp

<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse; font-size:14px; margin:16px 0;">
    <tr style="background:#f3f4f6;">
        <th align="left" style="padding:8px;">Barang</th>
        <th align="center" style="padding:8px;">Jml</th>
        <th align="right" style="padding:8px;">Subtotal</th>
    </tr>
    @foreach ($pesanan->detail as $baris)
        <tr>
            <td style="padding:8px; border-bottom:1px solid #e5e7eb;">{{ $baris->nama_produk }}</td>
            <td align="center" style="padding:8px; border-bottom:1px solid #e5e7eb;">{{ $baris->jumlah }}</td>
            <td align="right" style="padding:8px; border-bottom:1px solid #e5e7eb;">{{ $rp($baris->harga * $baris->jumlah) }}</td>
        </tr>
    @endforeach
    <tr>
        <td colspan="2" align="right" style="padding:8px;">Ongkos kirim
            @if ($pesanan->kurir) ({{ $pesanan->kurir }} {{ $pesanan->layanan_kurir }}) @endif
        </td>
        <td align="right" style="padding:8px;">{{ $rp($pesanan->ongkir) }}</td>
    </tr>
    <tr>
        <td colspan="2" align="right" style="padding:8px; font-weight:bold;">Total</td>
        <td align="right" style="padding:8px; font-weight:bold; color:#1F3864;">{{ $rp($pesanan->total) }}</td>
    </tr>
</table>

<p style="font-size:14px; line-height:1.6; margin:0;">
    <strong>Dikirim ke:</strong><br>
    {{ $pesanan->nama_pemesan }} · {{ $pesanan->telepon }}<br>
    {{ $pesanan->alamat }}<br>
    {{ collect([$pesanan->kecamatan, $pesanan->kota, $pesanan->provinsi, $pesanan->kode_pos])->filter()->implode(', ') }}
</p>
