<div class="content-card" style="max-width:720px">
    <h3 class="fw-bold">Import Data Fingerprint</h3><hr>
    <form method="post" action="<?= site_url('yayasan/absensi/proses_import') ?>" enctype="multipart/form-data">
        <label class="form-label">File CSV hasil ekspor mesin fingerprint</label>
        <input type="file" name="file" accept=".csv,.txt" class="form-control" required>
        <div class="form-text mb-3">Simpan file Excel sebagai <b>CSV</b>. Kolom 1 = ID fingerprint, kolom 2 = waktu scan, contoh:
            <code>101,2026-11-24 07:02:00</code> atau <code>101,24/11/2026 07:02</code>. Baris header dilewati dan data ganda diabaikan otomatis.</div>
        <button class="btn btn-primary">Import &amp; Proses Absensi</button>
        <a href="<?= site_url('yayasan/absensi') ?>" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
