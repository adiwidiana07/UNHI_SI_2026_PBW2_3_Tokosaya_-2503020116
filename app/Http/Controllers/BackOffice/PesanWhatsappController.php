<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\PesanWhatsapp;
use App\Services\WhatsApp;
use Illuminate\Http\Request;

class PesanWhatsappController extends Controller
{
    public function index()
    {
        $daftarPesan = PesanWhatsapp::with('pesanan:id,kode_pesanan')
            ->latest()
            ->paginate(20);

        return view('back_office.whatsapp.index', compact('daftarPesan'));
    }

    /** Mengirim ulang pesan yang gagal, dengan isi yang sama persis */
    public function kirimUlang(PesanWhatsapp $pesan)
    {
        if ($pesan->berhasil) {
            return back()->with('gagal', 'Pesan ini sudah terkirim. Tidak perlu dikirim ulang.');
        }

        $baru = WhatsApp::kirim($pesan->tujuan, $pesan->isi, $pesan->jenis, $pesan->pesanan);

        return $baru->berhasil
            ? back()->with('sukses', 'Pesan berhasil dikirim ulang.')
            : back()->with('gagal', 'Masih gagal: ' . $baru->alasan);
    }

    /** Mengirim satu pesan uji untuk memastikan sambungan Fonnte */
    public function kirimUji(Request $request)
    {
        $data = $request->validate([
            'nomor' => ['required', 'string', 'max:20'],
            'isi'   => ['required', 'string', 'max:500'],
        ]);

        if (! WhatsApp::rapikanNomor($data['nomor'])) {
            return back()->withInput()->with('gagal', 'Nomor bukan nomor seluler Indonesia yang sah.');
        }

        $pesan = WhatsApp::kirim($data['nomor'], $data['isi'], 'uji');

        return $pesan->berhasil
            ? back()->with('sukses', "Pesan uji masuk antrean Fonnte ke {$pesan->tujuan}.")
            : back()->withInput()->with('gagal', 'Gagal: ' . $pesan->alasan);
    }
}
