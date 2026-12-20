<div class="modal fade" id="modalAgenda" tabindex="-1" aria-labelledby="judulModalAgenda" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formAgenda" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulModalAgenda">Agenda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <div id="galatAgenda" class="alert alert-danger d-none py-2"></div>

                <input type="hidden" name="id">

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis</label>
                    <select name="jenis" class="form-select">
                        @foreach (\App\Models\Agenda::LABEL as $nilai => $label)
                            <option value="{{ $nilai }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col">
                        <label class="form-label">Tanggal mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" required>
                    </div>
                    <div class="col">
                        <label class="form-label">Tanggal selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" required>
                    </div>
                </div>

                <div>
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" rows="2" class="form-control" maxlength="500"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" id="hapusAgenda" class="btn btn-outline-danger me-auto">Hapus</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
