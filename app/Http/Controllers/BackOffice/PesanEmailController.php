<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Mail\PembayaranLunas;
use App\Mail\PesananDikirim;
use App\Mail\PesananDiterima;
use App\Models\PesanEmail;
use App\Models\Pesanan;
use App\Services\Email;

class PesanEmailController extends Controller
{
    public function index()
    {
        $daftarEmail = PesanEmail::with('pesanan:id,kode_pesanan')
            ->latest()
            ->paginate(20);

        $terkirimHariIni = PesanEmail::where('berhasil', true)
            ->where('created_at', '>=', now()->subDay())
            ->count();

        return view('back_office.email.index', compact('daftarEmail', 'terkirimHariIni'));
    }

    /** Membangun ulang email dari data pesanan terbaru lalu mengirimnya lagi */
    public function kirimUlang(PesanEmail $email)
    {
        if ($email->berhasil) {
            return back()->with('gagal', 'Email ini sudah terkirim. Tidak perlu dikirim ulang.');
        }

        $pesanan = $email->pesanan?->load('detail');

        $surat = $pesanan ? match ($email->jenis) {
            'pesanan_dibuat'   => new PesananDiterima($pesanan),
            'pembayaran_lunas' => new PembayaranLunas($pesanan),
            'pesanan_dikirim'  => new PesananDikirim($pesanan),
            default            => null,
        } : null;

        if (! $surat) {
            return back()->with('gagal', 'Email jenis ini tidak bisa dikirim ulang.');
        }

        $baru = Email::kirim($pesanan->email, $surat, $email->jenis, $pesanan);

        return $baru->berhasil
            ? back()->with('sukses', 'Email berhasil dikirim ulang.')
            : back()->with('gagal', 'Masih gagal: ' . $baru->alasan);
    }

    /** Menampilkan email di browser tanpa mengirim apa pun */
    public function pratinjau(string $jenis, Pesanan $pesanan)
    {
        $pesanan->load('detail');

        return match ($jenis) {
            'diterima' => new PesananDiterima($pesanan),
            'lunas'    => new PembayaranLunas($pesanan),
            'dikirim'  => new PesananDikirim($pesanan),
            default    => abort(404),
        };
    }
}
