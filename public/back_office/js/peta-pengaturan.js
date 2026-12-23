(function () {
    const wadah = document.getElementById('petaPengaturan');
    if (!wadah) return;

    const isianLintang = document.getElementById('lintang');
    const isianBujur   = document.getElementById('bujur');
    const isianZoom    = document.getElementById('zoom');

    let peta = null;
    let penanda = null;
    let sudahGagal = false;

    // ---------- Fungsi bantu ----------

    /** Posisi dari Google bisa berupa objek LatLng (fungsi) atau objek biasa (angka) */
    function bacaPosisi(p) {
        return {
            lat: typeof p.lat === 'function' ? p.lat() : p.lat,
            lng: typeof p.lng === 'function' ? p.lng() : p.lng,
        };
    }

    function tulisIsian(posisi) {
        isianLintang.value = posisi.lat.toFixed(7);
        isianBujur.value   = posisi.lng.toFixed(7);
    }

    function posisiDariIsian() {
        const lat = parseFloat(isianLintang.value);
        const lng = parseFloat(isianBujur.value);
        return Number.isFinite(lat) && Number.isFinite(lng) ? { lat, lng } : null;
    }

    /** Pindahkan isian, penanda, dan peta ke satu titik (penanda/peta hanya bila peta sudah tampil) */
    function pindahkanKe(posisi) {
        tulisIsian(posisi);
        if (peta && penanda) {
            penanda.position = posisi;
            peta.panTo(posisi);
        }
    }

    /** Pesan cadangan bila peta gagal dimuat; isian manual tetap bisa dipakai */
    function tampilkanGagal() {
        if (sudahGagal) return;
        sudahGagal = true;

        wadah.innerHTML = '';
        const kotak = document.createElement('div');
        kotak.className = 'd-flex flex-column align-items-center justify-content-center p-4 text-center text-secondary';
        kotak.style.height = '100%';
        kotak.innerHTML = '<i class="bi bi-map fs-1 d-block mb-2"></i>';

        const judul = document.createElement('p');
        judul.className = 'fw-semibold mb-1 text-dark';
        judul.textContent = 'Peta tidak dapat dimuat.';

        const ket = document.createElement('p');
        ket.className = 'mb-0 small';
        ket.textContent = 'Periksa kunci API dan koneksi internet. Lintang dan bujur tetap bisa diisi manual di sebelah kiri.';

        kotak.append(judul, ket);
        wadah.append(kotak);
    }

    // ---------- Dipanggil Google setelah script siap ----------
    window.siapkanPeta = async function () {
        if (sudahGagal) return;

        try {
            const { Map } = await google.maps.importLibrary('maps');
            const { AdvancedMarkerElement } = await google.maps.importLibrary('marker');

            const awal = posisiDariIsian() ?? { lat: -8.6566, lng: 115.2163 };

            peta = new Map(wadah, {
                center: awal,
                zoom: parseInt(isianZoom.value, 10) || 16,
                mapId: wadah.dataset.mapId,
                gestureHandling: 'cooperative',
                streetViewControl: false,
                mapTypeControl: false,
            });

            penanda = new AdvancedMarkerElement({
                map: peta,
                position: awal,
                gmpDraggable: true,
                title: 'Seret untuk memindahkan lokasi toko',
            });

            // 1. Penanda selesai diseret → isian ikut berubah
            penanda.addListener('dragend', function () {
                tulisIsian(bacaPosisi(penanda.position));
            });

            // 2. Peta diklik → penanda pindah ke titik itu
            peta.addListener('click', function (e) {
                penanda.position = e.latLng;
                tulisIsian(bacaPosisi(e.latLng));
            });

            // 3. Zoom diubah → isian zoom ikut berubah
            peta.addListener('zoom_changed', function () {
                isianZoom.value = peta.getZoom();
            });

            // 4. Isian diketik manual → penanda dan peta mengikuti
            [isianLintang, isianBujur].forEach(function (el) {
                el.addEventListener('change', function () {
                    const posisi = posisiDariIsian();
                    if (!posisi) return;
                    penanda.position = posisi;
                    peta.panTo(posisi);
                });
            });
        } catch (e) {
            console.error(e);
            tampilkanGagal();
        }
    };

    // ---------- Penanganan gagal ----------

    // Dipicu gm_authFailure (kunci ditolak) dan onerror script Google (internet putus)
    window.addEventListener('peta-gagal', tampilkanGagal);

    // Tidak ada kunci, atau Google tidak menjawab dalam 10 detik
    setTimeout(function () {
        if (!peta) tampilkanGagal();
    }, 10000);

    // ---------- Pengembangan: Gunakan Lokasi Saya ----------
    const tombolLokasi = document.getElementById('tombolLokasiSaya');
    const statusLokasi = document.getElementById('statusLokasiSaya');

    if (tombolLokasi) {
        if (!('geolocation' in navigator)) {
            tombolLokasi.disabled = true;
            statusLokasi.textContent = 'Browser ini tidak mendukung lokasi perangkat.';
        } else {
            tombolLokasi.addEventListener('click', function () {
                // Browser hanya mengizinkan geolocation di https:// atau localhost
                if (!window.isSecureContext) {
                    statusLokasi.textContent = 'Lokasi perangkat hanya bisa dipakai lewat https:// atau localhost.';
                    return;
                }

                tombolLokasi.disabled = true;
                statusLokasi.textContent = 'Mencari lokasi…';

                navigator.geolocation.getCurrentPosition(
                    function (hasil) {
                        tombolLokasi.disabled = false;

                        const posisi = { lat: hasil.coords.latitude, lng: hasil.coords.longitude };
                        pindahkanKe(posisi);

                        const akurasi = Math.round(hasil.coords.accuracy);
                        statusLokasi.textContent = 'Lokasi ditemukan (akurasi ± ' + akurasi + ' m). '
                            + 'Seret penanda bila titiknya kurang tepat, lalu Simpan.';
                    },
                    function (galat) {
                        tombolLokasi.disabled = false;

                        const pesan = {
                            1: 'Izin lokasi ditolak. Izinkan akses lokasi di pengaturan browser.',
                            2: 'Lokasi tidak tersedia. Pastikan layanan lokasi perangkat aktif.',
                            3: 'Waktu habis saat mencari lokasi. Coba lagi.',
                        };
                        statusLokasi.textContent = pesan[galat.code] || 'Lokasi tidak dapat dibaca.';
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                );
            });
        }
    }
})();
