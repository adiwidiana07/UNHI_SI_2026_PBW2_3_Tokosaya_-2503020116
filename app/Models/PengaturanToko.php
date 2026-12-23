<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PengaturanToko extends Model
{
    protected $table = 'pengaturan_tokos';

    protected $fillable = ['nama_toko', 'alamat', 'telepon', 'email', 'lintang', 'bujur', 'zoom'];

    protected $casts = [
        'lintang' => 'float',
        'bujur'   => 'float',
        'zoom'    => 'integer',
    ];

    /** Satu-satunya baris pengaturan; dibuat otomatis dengan nilai awal bila belum ada */
    public static function utama(): self
    {
        // Yang disimpan di cache hanya array kolom, bukan objek Model:
        // config/cache.php memakai 'serializable_classes' => false, sehingga
        // objek yang di-cache kembali sebagai __PHP_Incomplete_Class.
        $kolom = Cache::rememberForever('pengaturan_toko', function () {
            return static::firstOrCreate(['id' => 1], [
                'nama_toko' => config('app.name'),
                'alamat'    => 'Alamat toko belum diatur',
                'lintang'   => config('maps.awal.lintang'),
                'bujur'     => config('maps.awal.bujur'),
                'zoom'      => config('maps.awal.zoom'),
            ])->getAttributes();
        });

        return (new static)->newFromBuilder($kolom);
    }

    protected static function booted(): void
    {
        // Setiap kali pengaturan disimpan, salinan di cache dibuang
        static::saved(fn () => Cache::forget('pengaturan_toko'));
    }

    /** Koordinat dalam bentuk "lintang,bujur" — selalu dengan titik desimal */
    public function koordinat(): string
    {
        return sprintf('%.7F,%.7F', $this->lintang, $this->bujur);
    }

    /** Tautan Maps URLs: tidak butuh kunci API */
    public function urlBukaPeta(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($this->koordinat());
    }

    public function urlPetunjukArah(): string
    {
        return 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($this->koordinat());
    }

    /** Alamat iframe Maps Embed API, atau null bila tidak bisa dipakai */
    public function urlSematan(): ?string
    {
        if (! config('maps.kunci') || ! config('maps.embed')) {
            return null;
        }

        return 'https://www.google.com/maps/embed/v1/place?' . http_build_query([
            'key'      => config('maps.kunci'),
            'q'        => $this->koordinat(),
            'zoom'     => $this->zoom,
            'language' => 'id',
            'region'   => 'ID',
        ]);
    }
}
