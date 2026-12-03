<?php

namespace App\Services;

use App\Models\PesanWhatsapp;
use App\Models\Pesanan;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class WhatsApp
{
    /**
     * Merapikan nomor apa pun menjadi format 628xxxxxxxxx.
     * Mengembalikan null bila bukan nomor seluler Indonesia yang masuk akal.
     */
    public static function rapikanNomor(?string $nomor): ?string
    {
        // buang spasi, tanda +, tanda hubung, titik, dan kurung
        $angka = preg_replace('/\D/', '', (string) $nomor);

        if (str_starts_with($angka, '0')) {
            $angka = '62' . substr($angka, 1);
        } elseif (str_starts_with($angka, '8')) {
            $angka = '62' . $angka;
        }

        // 62 + 8 + 7 sampai 12 angka lagi
        return preg_match('/^628\d{7,12}$/', $angka) ? $angka : null;
    }

    /**
     * Mengirim satu pesan lalu mencatatnya.
     * Tidak pernah melempar exception: kegagalan hanya dicatat.
     */
    public static function kirim(string $nomor, string $isi, string $jenis, ?Pesanan $pesanan = null): PesanWhatsapp
    {
        $tujuan = self::rapikanNomor(config('fonnte.alihkan_ke') ?: $nomor);

        $catatan = new PesanWhatsapp([
            'pesanan_id' => $pesanan?->id,
            'jenis'      => $jenis,
            'tujuan'     => $tujuan ?? Str::limit(preg_replace('/\D/', '', $nomor), 20, ''),
            'isi'        => $isi,
        ]);

        try {
            $catatan->fill(self::kirimKeFonnte($tujuan, $isi));
        } catch (RuntimeException $e) {
            $catatan->fill(['berhasil' => false, 'alasan' => Str::limit($e->getMessage(), 250)]);

            Log::warning('WhatsApp gagal dikirim', [
                'jenis'  => $jenis,
                'tujuan' => $catatan->tujuan,
                'alasan' => $e->getMessage(),
            ]);
        }

        $catatan->save();

        return $catatan;
    }

    /** Satu-satunya tempat yang benar-benar berbicara dengan Fonnte */
    private static function kirimKeFonnte(?string $tujuan, string $isi): array
    {
        if (! $tujuan) {
            throw new RuntimeException('Nomor tujuan bukan nomor seluler Indonesia yang sah.');
        }

        if (! config('fonnte.aktif')) {
            return ['berhasil' => false, 'alasan' => 'Tidak dikirim: FONNTE_AKTIF=false.'];
        }

        // Batas wajar: jangan membanjiri satu nomor (lihat E.3)
        $sejamTerakhir = PesanWhatsapp::where('tujuan', $tujuan)
            ->where('berhasil', true)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($sejamTerakhir >= config('fonnte.batas_per_jam')) {
            throw new RuntimeException('Batas pesan per jam untuk nomor ini sudah tercapai.');
        }

        try {
            $jawaban = Http::withHeaders(['Authorization' => config('fonnte.token')])
                ->asForm()
                ->acceptJson()
                ->timeout(8)
                ->post(config('fonnte.url'), [
                    'target'  => $tujuan,
                    'message' => $isi,
                ]);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Fonnte tidak dapat dihubungi.', 0, $e);
        }

        if ($jawaban->failed() || $jawaban->json('status') !== true) {
            throw new RuntimeException($jawaban->json('reason') ?? "Fonnte menjawab {$jawaban->status()}.");
        }

        return [
            'berhasil'  => true,
            'fonnte_id' => (string) ($jawaban->json('id.0') ?? ''),
            'alasan'    => null,
        ];
    }
}
