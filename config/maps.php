<?php

return [
    'kunci'  => env('GOOGLE_MAPS_KEY'),
    'map_id' => env('GOOGLE_MAPS_MAP_ID', 'DEMO_MAP_ID'),
    // false bila memakai Maps Demo Key (Embed API tidak termasuk)
    'embed'  => (bool) env('GOOGLE_MAPS_EMBED', true),
    // Titik awal sebelum admin menentukan lokasi toko: pusat Kota Denpasar
    'awal'   => ['lintang' => -8.6566, 'bujur' => 115.2163, 'zoom' => 16],
];
