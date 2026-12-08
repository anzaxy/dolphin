<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Simulasi Mesin Fingerprint</h3>
        <a href="<?= site_url('dolphin/absensi/yayasan') ?>" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0" style="background-color: #2C3E50; border-radius: 20px;">
                <div class="card-body text-center p-5">
                    <h1 class="display-1 text-white mb-4"><i class="bi bi-fingerprint"></i></h1>
                    <h5 class="text-white mb-4">SILAKAN SCAN JARI ANDA</h5>
                    
                    <form method="post" action="<?= site_url('dolphin/absensi/proses_scan') ?>">
                        <div class="mb-4">
                            <input type="text" name="id_fingerprint" class="form-control form-control-lg text-center" placeholder="Masukkan ID Fingerprint" autofocus autocomplete="off" required>
                            <small class="text-muted mt-2 d-block">*Karena simulasi, ketik ID Fingerprint lalu tekan Enter.</small>
                        </div>
                        <button type="submit" class="btn w-100" style="background-color: #FF7A00; color: white; font-size: 1.2rem; padding: 15px;">SCAN (ENTER)</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>