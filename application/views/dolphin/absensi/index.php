<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Data Absensi</h3>
        <div class="d-flex gap-2">
            <a href="<?= site_url('dolphin/absensi/mesin') ?>" class="btn btn-outline-dark"><i class="bi bi-fingerprint"></i> Simulasi Mesin</a>
            <a href="<?= site_url('dolphin/absensi/import') ?>" class="btn btn-outline-dark"><i class="bi bi-upload"></i> Import CSV</a>
        </div>
    </div>

    <!-- Filter Tanggal & Proses -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="get" class="d-flex gap-2">
                <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>">
                <button class="btn btn-primary" style="background-color: #FF7A00;">Lihat Tanggal</button>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <form method="post" action="<?= site_url('dolphin/absensi/proses_absen') ?>">
                <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
                <button class="btn btn-success" onclick="return confirm('Tarik data absensi dari mesin untuk tanggal ini?')">
                    <i class="bi bi-arrow-repeat"></i> Proses Absensi (Tarik Data)
                </button>
            </form>
        </div>
    </div>

    <!-- Tabs Yayasan vs Dolphin -->
    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active fw-bold" id="yayasan-tab" data-bs-toggle="tab" data-bs-target="#yayasan" type="button" style="color: #FF7A00; border-bottom: 3px solid #FF7A00;">Karyawan Yayasan</button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-bold" id="dolphin-tab" data-bs-toggle="tab" data-bs-target="#dolphin" type="button">Karyawan PT Dolphin</button>
        </li>
    </ul>

    <div class="tab-content" id="myTabContent">
        <!-- TABEL YAYASAN -->
        <div class="tab-pane fade show active" id="yayasan" role="tabpanel">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nama</th>
                        <th>Bagian</th>
                        <th>Shift</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Terlambat (Menit)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($absensi_yayasan)): ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data absensi pada tanggal ini.</td></tr>
                    <?php else: foreach($absensi_yayasan as $a): ?>
                        <tr>
                            <td><?= html_escape($a->nama) ?></td>
                            <td><?= html_escape($a->bagian_nama ?? '-') ?></td>
                            <td><?= html_escape($a->shift_nama ?? '-') ?></td>
                            <td><?= $a->jam_masuk ?: '-' ?></td>
                            <td><?= $a->jam_pulang ?: '-' ?></td>
                            <td>
                                <span class="badge bg-<?= $a->status == 'hadir' ? 'success' : ($a->status == 'terlambat' ? 'warning text-dark' : 'danger') ?>">
                                    <?= strtoupper($a->status) ?>
                                </span>
                            </td>
                            <td><?= $a->menit_terlambat ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <!-- TABEL DOLPHIN -->
        <div class="tab-pane fade" id="dolphin" role="tabpanel">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nama</th>
                        <th>Bagian</th>
                        <th>Shift</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Terlambat (Menit)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($absensi_dolphin)): ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data absensi pada tanggal ini.</td></tr>
                    <?php else: foreach($absensi_dolphin as $a): ?>
                        <tr>
                            <td><?= html_escape($a->nama) ?></td>
                            <td><?= html_escape($a->bagian_nama ?? '-') ?></td>
                            <td><?= html_escape($a->shift_nama ?? '-') ?></td>
                            <td><?= $a->jam_masuk ?: '-' ?></td>
                            <td><?= $a->jam_pulang ?: '-' ?></td>
                            <td>
                                <span class="badge bg-<?= $a->status == 'hadir' ? 'success' : ($a->status == 'terlambat' ? 'warning text-dark' : 'danger') ?>">
                                    <?= strtoupper($a->status) ?>
                                </span>
                            </td>
                            <td><?= $a->menit_terlambat ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>