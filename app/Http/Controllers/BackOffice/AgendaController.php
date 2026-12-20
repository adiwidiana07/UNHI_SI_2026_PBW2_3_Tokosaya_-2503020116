<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AgendaController extends Controller
{
    /** GET — data kalender untuk rentang yang sedang tampil */
    public function data(Request $request)
    {
        $request->validate([
            'start'   => ['required', 'date'],
            'end'     => ['required', 'date', 'after:start'],
            'dikirim' => ['nullable', 'boolean'], // Pengembangan N.1.4
        ]);

        $awal  = Carbon::parse($request->start)->toDateString();
        $akhir = Carbon::parse($request->end)->toDateString();

        $agenda = Agenda::dalamRentang($awal, $akhir)
            ->orderBy('tanggal_mulai')
            ->get()
            ->map->keKalender();

        $pesanan = Pesanan::perluDikirim()
            ->whereNotNull('dibayar_pada')
            ->whereBetween('dibayar_pada', [$awal, $akhir])
            ->get(['id', 'kode_pesanan', 'kurir', 'layanan_kurir', 'dibayar_pada'])
            ->map(fn (Pesanan $p) => $this->pesananKeKalender($p));

        $hasil = $agenda->concat($pesanan);

        // Pengembangan N.1.4: pesanan yang sudah dikirim, abu muda, bisa disembunyikan
        if ($request->boolean('dikirim')) {
            $dikirim = Pesanan::where('status', 'dikirim')
                ->whereNotNull('dikirim_pada')
                ->whereBetween('dikirim_pada', [$awal, $akhir])
                ->get(['id', 'kode_pesanan', 'kurir', 'dikirim_pada'])
                ->map(fn (Pesanan $p) => $this->dikirimKeKalender($p));

            $hasil = $hasil->concat($dikirim);
        }

        return response()->json($hasil->values());
    }

    private function pesananKeKalender(Pesanan $pesanan): array
    {
        $terlambat = $pesanan->dibayar_pada->lt(now()->subDays(2)->startOfDay());

        return [
            'id'       => 'pesanan-' . $pesanan->id,
            'title'    => ($terlambat ? '⚠ ' : '') . 'Kirim ' . $pesanan->kode_pesanan
                          . ($pesanan->kurir ? " ({$pesanan->kurir})" : ''),
            'start'    => $pesanan->dibayar_pada->toDateString(),
            'allDay'   => true,
            'color'    => $terlambat ? '#7F1D1D' : '#C62828',
            'url'      => route('back-office.pesanan.show', $pesanan),
            'editable' => false,
            'extendedProps' => ['sumber' => 'pesanan'],
        ];
    }

    private function dikirimKeKalender(Pesanan $pesanan): array
    {
        return [
            'id'        => 'dikirim-' . $pesanan->id,
            'title'     => 'Dikirim ' . $pesanan->kode_pesanan
                           . ($pesanan->kurir ? " ({$pesanan->kurir})" : ''),
            'start'     => $pesanan->dikirim_pada->toDateString(),
            'allDay'    => true,
            'color'     => '#CED4DA',
            'textColor' => '#212529',
            'url'       => route('back-office.pesanan.show', $pesanan),
            'editable'  => false,
            'extendedProps' => ['sumber' => 'pesanan'],
        ];
    }

    /** Aturan validasi yang sama untuk tambah dan ubah */
    private function aturan(): array
    {
        return [
            'judul'           => ['required', 'string', 'max:100'],
            'jenis'           => ['required', 'in:promosi,pengiriman,lainnya'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'keterangan'      => ['nullable', 'string', 'max:500'],
        ];
    }

    /** POST — tambah */
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        $agenda = Agenda::create($data + ['user_id' => $request->user()->id]);

        return response()->json([
            'pesan' => 'Agenda ditambahkan.',
            'event' => $agenda->keKalender(),
        ], 201);
    }

    /** PUT — ubah dari formulir */
    public function update(Request $request, Agenda $agenda)
    {
        $agenda->update($request->validate($this->aturan()));

        return response()->json(['pesan' => 'Agenda diperbarui.', 'event' => $agenda->keKalender()]);
    }

    /** PATCH — digeser atau diperpanjang langsung di kalender */
    public function geser(Request $request, Agenda $agenda)
    {
        $data = $request->validate([
            'start' => ['required', 'date'],
            'end'   => ['nullable', 'date', 'after:start'],
        ]);

        $mulai = Carbon::parse($data['start'])->startOfDay();

        // end dari FullCalendar eksklusif; kosong berarti agenda satu hari
        $selesai = empty($data['end'])
            ? $mulai->copy()
            : Carbon::parse($data['end'])->startOfDay()->subDay();

        $agenda->update([
            'tanggal_mulai'   => $mulai->toDateString(),
            'tanggal_selesai' => $selesai->toDateString(),
        ]);

        return response()->json(['pesan' => 'Agenda dipindah.', 'event' => $agenda->keKalender()]);
    }

    /** DELETE — hapus */
    public function destroy(Agenda $agenda)
    {
        $agenda->delete();

        return response()->json(['pesan' => 'Agenda dihapus.']);
    }
}
