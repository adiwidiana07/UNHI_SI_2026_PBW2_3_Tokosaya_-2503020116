<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesanWhatsapp extends Model
{
    protected $table = 'pesan_whatsapps';

    protected $fillable = [
        'pesanan_id', 'jenis', 'tujuan', 'isi',
        'berhasil', 'fonnte_id', 'alasan',
    ];

    protected $casts = [
        'berhasil' => 'boolean',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
