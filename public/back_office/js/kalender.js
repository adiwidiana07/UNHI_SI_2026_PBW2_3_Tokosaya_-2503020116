document.addEventListener('DOMContentLoaded', function () {
    const elKalender = document.getElementById('kalender');
    if (!elKalender) return;

    // ---------- Alamat dan token ----------
    const url = {
        data:   elKalender.dataset.urlData,
        simpan: elKalender.dataset.urlSimpan,
        agenda: elKalender.dataset.urlAgenda,
    };
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const alamatAgenda = (id, akhiran = '') => url.agenda.replace('ID_AGENDA', id) + akhiran;

    // ---------- Elemen halaman ----------
    const modal         = new bootstrap.Modal(document.getElementById('modalAgenda'));
    const form          = document.getElementById('formAgenda');
    const galat         = document.getElementById('galatAgenda');
    const tombolHapus   = document.getElementById('hapusAgenda');
    const pesan         = document.getElementById('pesanKalender');
    const tampilDikirim = document.getElementById('tampilDikirim'); // Pengembangan N.1.4

    // ---------- Fungsi bantu ----------

    /** Mengirim permintaan JSON ke Laravel; melempar Error berisi pesan galat */
    async function kirim(metode, alamat, data = null) {
        const jawaban = await fetch(alamat, {
            method: metode,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: data ? JSON.stringify(data) : null,
        });

        const isi = await jawaban.json().catch(() => ({}));

        if (!jawaban.ok) {
            const daftar = isi.errors ? Object.values(isi.errors).flat() : [isi.message || 'Terjadi kesalahan.'];
            throw new Error(daftar.join(' '));
        }

        return isi;
    }

    /** '2026-12-27' + (-1) → '2026-12-26' */
    function geserHari(tanggal, hari) {
        const d = new Date(tanggal + 'T00:00:00');
        d.setDate(d.getDate() + hari);
        return [d.getFullYear(), String(d.getMonth() + 1).padStart(2, '0'), String(d.getDate()).padStart(2, '0')].join('-');
    }

    function tampilkanPesan(teks, jenis) {
        pesan.textContent = teks;
        pesan.className = 'alert py-2 alert-' + jenis;
        clearTimeout(tampilkanPesan.waktu);
        tampilkanPesan.waktu = setTimeout(() => pesan.classList.add('d-none'), 4000);
    }

    function bukaModal(isian) {
        form.reset();
        galat.classList.add('d-none');
        form.elements.id.value              = isian.id ?? '';
        form.elements.judul.value           = isian.judul ?? '';
        form.elements.jenis.value           = isian.jenis ?? 'promosi';
        form.elements.tanggal_mulai.value   = isian.mulai;
        form.elements.tanggal_selesai.value = isian.selesai;
        form.elements.keterangan.value      = isian.keterangan ?? '';
        tombolHapus.classList.toggle('d-none', !isian.id);
        document.getElementById('judulModalAgenda').textContent = isian.id ? 'Ubah Agenda' : 'Tambah Agenda';
        modal.show();
    }

    // ---------- Kalender ----------
    const kalender = new FullCalendar.Calendar(elKalender, {
        locale: 'id',
        initialView: 'dayGridMonth',
        height: 'auto',
        headerToolbar: { start: 'title', end: 'today prev,next dayGridMonth,listMonth' },

        events: {
            url: url.data,
            // Pengembangan N.1.4: ikut kirim ?dikirim=1 bila kotak centang aktif
            extraParams: () => ({ dikirim: tampilDikirim && tampilDikirim.checked ? 1 : 0 }),
        },

        selectable: true,   // pilih tanggal → tambah
        editable: true,     // seret dan tarik ujung → geser

        // 1. TAMBAH: admin memilih satu tanggal atau menyeret beberapa tanggal
        select(info) {
            bukaModal({ mulai: info.startStr, selesai: geserHari(info.endStr, -1) });
            kalender.unselect();
        },

        // 2. UBAH: admin mengklik agenda
        eventClick(info) {
            const ev = info.event;
            if (ev.extendedProps.sumber !== 'agenda') return;   // pesanan: biarkan url dibuka

            info.jsEvent.preventDefault();
            bukaModal({
                id: ev.id,
                judul: ev.title,
                jenis: ev.extendedProps.jenis,
                mulai: ev.startStr,
                selesai: ev.extendedProps.selesai,
                keterangan: ev.extendedProps.keterangan,
            });
        },

        // 3. GESER dan PERPANJANG: langsung disimpan
        eventDrop:   simpanGeser,
        eventResize: simpanGeser,
    });

    async function simpanGeser(info) {
        try {
            const isi = await kirim('PATCH', alamatAgenda(info.event.id, '/geser'), {
                start: info.event.startStr,
                end: info.event.endStr || null,
            });
            tampilkanPesan(isi.pesan, 'success');
            kalender.refetchEvents();
        } catch (e) {
            info.revert();                       // kembalikan ke tempat semula
            tampilkanPesan(e.message, 'danger');
        }
    }

    // ---------- Simpan dari modal (tambah atau ubah) ----------
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const data = Object.fromEntries(new FormData(form));
        const id = data.id;
        delete data.id;

        try {
            const isi = id
                ? await kirim('PUT', alamatAgenda(id), data)
                : await kirim('POST', url.simpan, data);

            modal.hide();
            tampilkanPesan(isi.pesan, 'success');
            kalender.refetchEvents();
        } catch (err) {
            galat.textContent = err.message;
            galat.classList.remove('d-none');
        }
    });

    // ---------- Hapus ----------
    tombolHapus.addEventListener('click', async function () {
        const id = form.elements.id.value;
        if (!id || !confirm('Hapus agenda ini?')) return;

        try {
            const isi = await kirim('DELETE', alamatAgenda(id));
            modal.hide();
            tampilkanPesan(isi.pesan, 'success');
            kalender.refetchEvents();
        } catch (err) {
            galat.textContent = err.message;
            galat.classList.remove('d-none');
        }
    });

    // ---------- Pengembangan N.1.4: sembunyikan/tampilkan pesanan dikirim ----------
    if (tampilDikirim) {
        tampilDikirim.addEventListener('change', () => kalender.refetchEvents());
    }

    kalender.render();
});
