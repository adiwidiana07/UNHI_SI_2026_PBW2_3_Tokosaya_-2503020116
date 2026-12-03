<?php

namespace App\Services;

use App\Models\Pesanan;

class Notifikasi
{
    public static function pesananDibuat(Pesanan $pesanan): void
    {
        self::whatsappSekali($pesanan, 'pesanan_dibuat', implode("\n", [
            "Halo {$pesanan->nama_pemesan},",
            '',
            "Pesanan *{$pesanan->kode_pesanan}* di " . config('app.name') . ' sudah kami terima.',
            '',
            'Total: ' . $pesanan->totalRupiah(),
            'Pengiriman: ' . self::kurir($pesanan),
            '',
            'Mohon selesaikan pembayaran dalam 24 jam. Kami akan mengabari Anda begitu pembayaran diterima.',
        ]));
    }

    public static function pembayaranLunas(Pesanan $pesanan): void
    {
        self::whatsappSekali($pesanan, 'pembayaran_lunas', implode("\n", [
            "Halo {$pesanan->nama_pemesan},",
            '',
            "Pembayaran pesanan *{$pesanan->kode_pesanan}* sebesar {$pesanan->totalRupiah()} sudah kami terima. Terima kasih!",
            '',
            'Pesanan Anda segera kami kemas dan kirim dengan ' . self::kurir($pesanan) . '.',
        ]));
    }

    public static function pesananDikirim(Pesanan $pesanan): void
    {
        self::whatsappSekali($pesanan, 'pesanan_dikirim', implode("\n", [
            "Halo {$pesanan->nama_pemesan},",
            '',
            "Pesanan *{$pesanan->kode_pesanan}* sudah kami serahkan ke " . self::kurir($pesanan) . '.',
            'Perkiraan tiba: ' . ($pesanan->estimasi_kirim ?: '—'),
            '',
            'Terima kasih sudah berbelanja di ' . config('app.name') . '.',
        ]));
    }

    /** Mengirim satu jenis pesan paling banyak satu kali per pesanan */
    private static function whatsappSekali(Pesanan $pesanan, string $jenis, string $isi): void
    {
        // Hanya kepada pembeli yang mencentang persetujuan
        if (! $pesanan->kabari_whatsapp) {
            return;
        }

        $sudahTerkirim = $pesanan->pesanWhatsapp()
            ->where('jenis', $jenis)
            ->where('berhasil', true)
            ->exists();

        if ($sudahTerkirim) {
            return;
        }

        WhatsApp::kirim($pesanan->telepon, $isi, $jenis, $pesanan);
    }

    private static function kurir(Pesanan $pesanan): string
    {
        return trim("{$pesanan->kurir} {$pesanan->layanan_kurir}") ?: 'kurir pilihan Anda';
    }
}
