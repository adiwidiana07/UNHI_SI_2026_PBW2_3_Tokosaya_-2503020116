<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $table = 'agendas';

    protected $fillable = [
        'judul',
        'jenis',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    /** Satu tempat untuk warna setiap jenis jadwal */
    public const WARNA = [
        'promosi'    => '#2E7D32',
        'pengiriman' => '#1565C0',
        'lainnya'    => '#6C757D',
    ];

    public const LABEL = [
        'promosi'    => 'Promosi',
        'pengiriman' => 'Pengiriman',
        'lainnya'    => 'Lainnya',
    ];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Agenda yang beririsan dengan rentang [awal, akhir).
     * $akhir eksklusif, sama seperti yang dikirim FullCalendar.
     */
    public function scopeDalamRentang(Builder $query, string $awal, string $akhir): Builder
    {
        return $query->where('tanggal_mulai', '<', $akhir)
            ->where('tanggal_selesai', '>=', $awal);
    }

    /** Bentuk yang dipahami FullCalendar */
    public function keKalender(): array
    {
        return [
            'id'     => (string) $this->id,
            'title'  => $this->judul,
            'start'  => $this->tanggal_mulai->toDateString(),
            'end'    => $this->tanggal_selesai->copy()->addDay()->toDateString(), // eksklusif
            'allDay' => true,
            'color'  => self::WARNA[$this->jenis] ?? self::WARNA['lainnya'],
            'extendedProps' => [
                'sumber'     => 'agenda',
                'jenis'      => $this->jenis,
                'selesai'    => $this->tanggal_selesai->toDateString(), // inklusif, untuk formulir
                'keterangan' => $this->keterangan,
            ],
        ];
    }
}
