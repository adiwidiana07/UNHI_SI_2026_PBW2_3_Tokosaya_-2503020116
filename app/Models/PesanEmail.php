<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesanEmail extends Model
{
    protected $table = 'pesan_emails';

    protected $fillable = [
        'pesanan_id', 'jenis', 'tujuan', 'subjek', 'berhasil', 'alasan',
    ];

    protected $casts = [
        'berhasil' => 'boolean',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
