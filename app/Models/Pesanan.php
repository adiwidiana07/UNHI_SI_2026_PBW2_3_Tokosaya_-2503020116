<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
    'kode_pesanan', 'nama_pemesan', 'email', 'telepon',
    'alamat', 'kota', 'kode_pos', 'catatan',
    'subtotal', 'ongkir', 'total', 'status',
    'status_bayar', 'midtrans_order_id', 'midtrans_redirect_url',
    'batas_bayar', 'metode_bayar', 'dibayar_pada', 'stok_dikembalikan',
    // ---- baru di Pertemuan 11 ----
    'provinsi', 'kecamatan', 'kecamatan_id',
    'kurir', 'layanan_kurir', 'estimasi_kirim', 'berat_total',
    // ---- baru di Pertemuan 12 ----
    'kabari_whatsapp',
    // ---- baru di Pertemuan 14 ----
    'dikirim_pada',
];

    protected $casts = [
        'batas_bayar'       => 'datetime',
        'dibayar_pada'      => 'datetime',
        'dikirim_pada'      => 'datetime',
        'stok_dikembalikan' => 'boolean',
        'kabari_whatsapp'   => 'boolean',
    ];

    

    /** Satu pesanan punya banyak baris rincian */
    public function detail()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    /** Riwayat notifikasi pembayaran pesanan ini */
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class)->latest();
    }

    /** Riwayat pesan WhatsApp untuk pesanan ini (Pertemuan 12) */
    public function pesanWhatsapp()
    {
        return $this->hasMany(PesanWhatsapp::class);
    }

    /** Riwayat email untuk pesanan ini (Pertemuan 13) */
    public function pesanEmail()
    {
        return $this->hasMany(PesanEmail::class);
    }

    public function totalRupiah(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    /** Benar bila uangnya sudah masuk */
    public function sudahLunas(): bool
    {
        return $this->status_bayar === 'lunas';
    }

    /**
     * Mengembalikan stok pesanan ini ke etalase — paling banyak satu kali.
     * Panggil di dalam DB::transaction, lalu save() pesanannya.
     * Dipakai webhook (pembayaran gagal/kedaluwarsa) dan back office (admin membatalkan).
     */
    public function kembalikanStok(): void
    {
        if ($this->stok_dikembalikan) {
            return;
        }

        $this->loadMissing('detail');

        foreach ($this->detail as $baris) {
            if (! $baris->produk_id) {
                continue;   // produknya sudah dihapus, tidak ada yang bisa dikembalikan
            }

            Produk::lockForUpdate()->find($baris->produk_id)?->increment('stok', $baris->jumlah);
        }

        $this->stok_dikembalikan = true;
    }

    /** Benar bila pesanan ini masih boleh dibayar */
    public function bisaDibayar(): bool
    {
        return in_array($this->status_bayar, ['belum_bayar', 'pending'], true)
            && $this->status !== 'batal';
    }

    /** Warna lencana status untuk tampilan back office */
    public function warnaStatus(): string
    {
        return match ($this->status) {
            'baru'     => 'text-bg-warning',
            'diproses' => 'text-bg-primary',
            'dikirim'  => 'text-bg-info',
            'selesai'  => 'text-bg-success',
            'batal'    => 'text-bg-secondary',
            default    => 'text-bg-secondary',
        };
    }

    /** Label (dua bahasa, kuncinya ditambahkan di J.1) dan jenis warnanya */
    public function labelBayar(): array
    {
        return match ($this->status_bayar) {
            'lunas'       => [__('web.lunas'),         'success'],
            'pending'     => [__('web.menunggu'),      'warning'],
            'gagal'       => [__('web.gagal'),         'danger'],
            'kedaluwarsa' => [__('web.kedaluwarsa'),   'secondary'],
            default       => [__('web.belum_dibayar'), 'secondary'],
        };
    }
    /** Sudah lunas, belum dikirim, dan tidak dibatalkan (Pertemuan 14) */
    public function scopePerluDikirim(Builder $query): Builder
    {
        return $query->where('status_bayar', 'lunas')
                     ->whereNotIn('status', ['dikirim', 'selesai', 'batal']);
    }
}


