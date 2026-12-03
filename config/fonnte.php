<?php

return [

    'token' => env('FONNTE_TOKEN'),

    'url'   => env('FONNTE_URL', 'https://api.fonnte.com/send'),

    // false: pesan hanya dicatat, tidak dikirim
    'aktif' => (bool) env('FONNTE_AKTIF', false),

    // diisi saat uji coba: semua pesan dialihkan ke nomor ini
    'alihkan_ke' => env('FONNTE_ALIHKAN_KE'),

    // batas wajar pesan terkirim ke satu nomor dalam satu jam
    'batas_per_jam' => 5,

];
