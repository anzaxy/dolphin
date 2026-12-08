<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Simulasi Mesin Fingerprint</h4>
        <div class="text-muted small">Mesin ini hanya memproses absensi karyawan Yayasan.</div>
    </div>
    <a href="<?= site_url('yayasan/absensi/karyawan') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Absensi
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="content-card h-100">
            <div class="card shadow-lg border-0 mx-auto" style="max-width: 460px; background: linear-gradient(145deg, #232B3A 0%, #2C3E50 100%); border-radius: 22px;">
                <div class="card-body text-center p-5">
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center"
                         style="width: 96px; height: 96px; border-radius: 50%; background: rgba(255,122,0,.15); border: 2px solid rgba(255,122,0,.45);">
                        <i class="bi bi-fingerprint" style="font-size: 3rem; color: var(--dolphin-orange);"></i>
                    </div>
                    <h5 class="text-white mb-1">SILAKAN SCAN JARI ANDA</h5>
                    <p class="mb-4" style="color: rgba(255,255,255,.55); font-size: .85rem;">Tempelkan jari pada sensor, atau ketik ID Fingerprint untuk simulasi.</p>

                    <form method="post" action="<?= site_url('yayasan/absensi/proses_scan') ?>">
                        <div class="mb-3">
                            <input type="text" name="id_fingerprint" class="form-control form-control-lg text-center"
                                   placeholder="Masukkan ID Fingerprint" autofocus autocomplete="off" required>
                        </div>
                        <button type="submit" class="btn w-100 fw-semibold"
                                style="background: var(--dolphin-orange); color: #fff; font-size: 1.05rem; padding: 13px;">
                            <i class="bi bi-upc-scan me-1"></i> SCAN (ENTER)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="content-card mb-4">
            <div class="panel-head mb-3"><h6 class="fw-bold mb-0"><i class="bi bi-info-circle me-1"></i> Cara Simulasi</h6></div>
            <ol class="text-muted small mb-0 ps-3">
                <li class="mb-2">Ketik ID Fingerprint karyawan pada mesin di samping, lalu tekan <strong>Enter</strong>.</li>
                <li class="mb-2">Sistem mencatat scan dan memproses ulang absensi hari ini (serta kemarin untuk shift malam).</li>
                <li>Hanya karyawan Yayasan yang aktif yang diterima mesin ini.</li>
            </ol>
        </div>

        <div class="content-card">
            <div class="panel-head mb-3"><h6 class="fw-bold mb-0"><i class="bi bi-people me-1"></i> Contoh ID Fingerprint</h6></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th>Nama</th><th>Bagian</th><th class="text-end">ID</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($contoh)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada karyawan dengan fingerprint.</td></tr>
                    <?php else: foreach ($contoh as $c): ?>
                        <tr>
                            <td class="text-truncate" style="max-width: 150px;"><?= html_escape($c->nama) ?></td>
                            <td class="text-muted small"><?= html_escape($c->bagian) ?></td>
                            <td class="text-end"><code><?= html_escape($c->id_fingerprint) ?></code></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
