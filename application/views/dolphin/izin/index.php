<?php $bs = array('menunggu'=>'warning text-dark','terverifikasi'=>'success','ditolak'=>'danger'); ?>
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-0">Kelola Izin, Sakit &amp; Cuti</h3>
            <div class="text-muted small">Karyawan Yayasan: verifikasi Admin Yayasan. Karyawan Dolphin: langsung tercatat.</div>
        </div>
        <a href="<?= site_url('dolphin/izin/tambah') ?>" class="btn btn-primary">+ Catat Izin</a>
    </div>
    <form method="get" class="row g-2 mb-3">
        <div class="col-md-3"><select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            <?php foreach (array('menunggu','terverifikasi','ditolak') as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
        </select></div>
    </form>
    <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark"><tr><th>Karyawan</th><th>Asal</th><th>Jenis</th><th>Periode</th><th>Alasan</th><th>Status</th><th>Dicatat / Diverifikasi</th><th style="width:170px">Aksi</th></tr></thead>
        <tbody>
        <?php if (!$pengajuan): ?><tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr><?php endif; ?>
        <?php foreach ($pengajuan as $p): ?>
            <tr>
                <td><?= html_escape($p->nama) ?><br><small class="text-muted"><?= html_escape($p->nik_internal) ?></small></td>
                <td><span class="badge bg-<?= $p->tipe_karyawan === 'yayasan' ? 'secondary' : 'dark' ?>"><?= $p->tipe_karyawan === 'yayasan' ? 'Yayasan' : 'Dolphin' ?></span></td>
                <td><?= ucfirst($p->jenis) ?></td>
                <td><?= $p->tanggal_mulai ?><?= $p->tanggal_selesai !== $p->tanggal_mulai ? ' s/d '.$p->tanggal_selesai : '' ?></td>
                <td><?= html_escape($p->alasan) ?></td>
                <td><span class="badge bg-<?= $bs[$p->status_verifikasi] ?>"><?= ucfirst($p->status_verifikasi) ?></span></td>
                <td><small><?= html_escape($p->pencatat) ?><?php if ($p->tipe_karyawan === 'dolphin'): ?><br>Otomatis (PT Dolphin)<?php elseif ($p->verifikator): ?><br>Verif: <?= html_escape($p->verifikator) ?><?php endif; ?></small></td>
                <td>
                    <?php if ($p->status_verifikasi === 'menunggu' || $p->tipe_karyawan === 'dolphin'): ?>
                    <a href="<?= site_url('dolphin/izin/edit/'.$p->id) ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                    <form method="post" action="<?= site_url('dolphin/izin/hapus/'.$p->id) ?>" class="d-inline" onsubmit="return confirm('Hapus data izin ini?')"><button class="btn btn-sm btn-outline-secondary">Hapus</button></form>
                    <?php else: ?>
                    <span class="text-muted small"><i class="bi bi-lock"></i> Terkunci</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <p class="small text-muted mb-0">Pengajuan karyawan Yayasan hanya dapat diubah/dihapus selama <b>Menunggu</b> dan baru masuk rekap setelah disetujui. Izin karyawan Dolphin langsung tercatat dan tetap bisa diubah.</p>
</div>
