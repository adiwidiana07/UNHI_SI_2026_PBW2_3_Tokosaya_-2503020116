<?php

namespace App\Services;

use App\Models\PesanEmail;
use App\Models\Pesanan;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mime\Exception\RfcComplianceException;

class Email
{
    /**
     * Mengirim satu Mailable lalu mencatatnya.
     * Tidak pernah melempar exception: kegagalan hanya dicatat.
     */
    public static function kirim(string $alamat, Mailable $surat, string $jenis, ?Pesanan $pesanan = null): PesanEmail
    {
        // Yang benar-benar dituju: alamat pengalihan bila sedang uji coba
        $tujuan = config('mail.alihkan_ke') ?: $alamat;

        $catatan = new PesanEmail([
            'pesanan_id' => $pesanan?->id,
            'jenis'      => $jenis,
            'tujuan'     => Str::limit($tujuan, 100, ''),
            'subjek'     => Str::limit($surat->envelope()->subject ?? '-', 250),
        ]);

        try {
            self::periksa($alamat);

            Mail::to($alamat)->send($surat);

            $catatan->berhasil = true;
        } catch (TransportExceptionInterface | RfcComplianceException | RuntimeException $e) {
            $catatan->berhasil = false;
            $catatan->alasan   = Str::limit(self::ringkas($e->getMessage()), 250);

            Log::warning('Email gagal dikirim', [
                'jenis'  => $jenis,
                'tujuan' => $tujuan,
                'alasan' => $e->getMessage(),
            ]);
        }

        $catatan->save();

        return $catatan;
    }

    /** Pemeriksaan sebelum menghubungi Gmail */
    private static function periksa(string $alamat): void
    {
        if (! filter_var($alamat, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Alamat email tidak sah.');
        }

        $hariIni = PesanEmail::where('berhasil', true)
            ->where('created_at', '>=', now()->subDay())
            ->count();

        if ($hariIni >= config('mail.batas_harian')) {
            throw new RuntimeException('Batas email harian sudah tercapai.');
        }
    }

    /** Galat SMTP sering panjang beberapa baris; ambil intinya saja */
    private static function ringkas(string $pesan): string
    {
        if (str_contains($pesan, '535')) {
            return 'Gmail menolak login (535): periksa MAIL_USERNAME dan App Password.';
        }

        if (str_contains($pesan, 'Connection could not be established')) {
            return 'Tidak dapat terhubung ke server SMTP: periksa MAIL_HOST, MAIL_PORT, dan jaringan.';
        }

        return trim(strtok($pesan, "\n"));
    }
}
