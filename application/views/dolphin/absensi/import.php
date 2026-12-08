<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Import Absensi (CSV)</h3>
        <a href="<?= site_url('dolphin/absensi') ?>" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="alert alert-info">
        Format File CSV (tanpa header): <br>
        <code>ID_FINGERPRINT, WAKTU_SCAN (YYYY-MM-DD HH:MM:SS)</code><br>
        Contoh: <code>101, 2026-12-01 07:00:00</code>
    </div>

    <form method="post" action="<?= site_url('dolphin/absensi/proses_import') ?>" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label fw-bold">Pilih File CSV</label>
            <input class="form-control" type="file" name="file_csv" accept=".csv" required>
        </div>
        <button type="submit" class="btn btn-primary" style="background-color: #FF7A00;">Upload & Proses</button>
    </form>
</div>