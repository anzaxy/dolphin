<?php $bs = array('menunggu'=>'warning text-dark','terverifikasi'=>'success','ditolak'=>'danger'); ?>
<div class="content-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="fw-bold mb-0">Verifikasi Izin, Sakit &amp; Cuti</h3>
            <div class="text-muted small">Khusus karyawan Yayasan. Izin karyawan PT Dolphin tercatat otomatis tanpa verifikasi.</div>
        </div>
        <span class="badge bg-warning text-dark fs-6"><i class="bi bi-hourglass-split me-1"></i><?= (int)$jml_menunggu ?> menunggu</span>
    </div>

    <form method="get" class="row g-2 mb-3">
        <div class="col-md-3"><select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            <?php foreach (array('menunggu','terverifikasi','ditolak') as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
        </select></div>
    </form>

    <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark"><tr><th>Karyawan</th><th>Asal</th><th>Jenis</th><th>Periode</th><th>Alasan</th><th>Status</th><th>Dicatat oleh</th><th style="width:190px">Verifikasi</th></tr></thead>
        <tbody>
        <?php if (!$pengajuan): ?><tr><td colspan="8" class="text-center text-muted">Belum ada pengajuan.</td></tr><?php endif; ?>
        <?php foreach ($pengajuan as $p): ?>
            <tr>
                <td><?= html_escape($p->nama) ?><br><small class="text-muted"><?= html_escape($p->nik_internal) ?></small></td>
                <td><span class="badge bg-<?= $p->tipe_karyawan === 'yayasan' ? 'secondary' : 'dark' ?>"><?= $p->tipe_karyawan === 'yayasan' ? 'Yayasan' : 'Dolphin' ?></span></td>
                <td><?= ucfirst($p->jenis) ?></td>
                <td><?= $p->tanggal_mulai ?><?= $p->tanggal_selesai !== $p->tanggal_mulai ? ' s/d '.$p->tanggal_selesai : '' ?></td>
                <td><?= html_escape($p->alasan) ?></td>
                <td><span class="badge bg-<?= $bs[$p->status_verifikasi] ?>"><?= ucfirst($p->status_verifikasi) ?></span></td>
                <td><small><?= html_escape($p->pencatat) ?><br><?= date('d-m-Y H:i', strtotime($p->created_at)) ?></small></td>
                <td>
                    <?php if ($p->status_verifikasi !== 'terverifikasi'): ?>
                    <form method="post" action="<?= site_url('yayasan/izin/verifikasi/'.$p->id.'/terverifikasi') ?>" class="d-inline"><button class="btn btn-sm btn-success">Setujui</button></form>
                    <?php endif; ?>
                    <?php if ($p->status_verifikasi !== 'ditolak'): ?>
                    <form method="post" action="<?= site_url('yayasan/izin/verifikasi/'.$p->id.'/ditolak') ?>" class="d-inline" onsubmit="return confirm('Tolak pengajuan ini?')"><button class="btn btn-sm btn-outline-danger">Tolak</button></form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <p class="small text-muted mb-0">Setelah disetujui, status izin/sakit/cuti otomatis masuk ke rekap absensi karyawan (termasuk di luar jadwal shift, mengikuti formasi).</p>
</div>
