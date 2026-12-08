<?php $nm = array('01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember');
$tot = array('hadir'=>0,'terlambat'=>0,'alfa'=>0,'izin'=>0,'sakit'=>0,'cuti'=>0); ?>
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h3 class="fw-bold mb-0"><?= html_escape($title) ?></h3>
            <div class="text-muted"><?= $nm[sprintf('%02d', (int)$bulan)] ?> <?= (int)$tahun ?></div></div>
        <button class="btn btn-outline-dark d-print-none" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
    </div>
    <?php if ($tabs): ?>
    <ul class="nav nav-pills mb-3 d-print-none">
        <?php foreach (array('yayasan' => 'Karyawan Yayasan', 'dolphin' => 'Karyawan PT Dolphin') as $t => $lb): ?>
        <li class="nav-item"><a class="nav-link <?= $tipe === $t ? 'active' : '' ?>" style="<?= $tipe === $t ? 'background:#FF7A00' : 'color:#FF7A00' ?>" href="<?= site_url($base.'?tipe='.$t.'&bulan='.$bulan.'&tahun='.$tahun) ?>"><?= $lb ?></a></li>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <form method="get" class="row g-2 mb-3 d-print-none">
        <input type="hidden" name="tipe" value="<?= html_escape($tipe) ?>">
        <div class="col-auto"><select name="bulan" class="form-select">
            <?php foreach ($nm as $n => $label): ?><option value="<?= $n ?>" <?= (int)$bulan === (int)$n ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div>
        <div class="col-auto"><input type="number" name="tahun" class="form-control" value="<?= (int)$tahun ?>" min="2020" max="2100"></div>
        <div class="col-auto"><button class="btn text-white" style="background:#FF7A00">Tampilkan</button></div>
    </form>
    <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark"><tr><th>NIK</th><th>Nama</th><th class="text-center">Hadir</th><th class="text-center">Terlambat</th><th class="text-center">Alfa</th><th class="text-center">Izin</th><th class="text-center">Sakit</th><th class="text-center">Cuti</th><th class="text-center">% Hadir</th></tr></thead>
        <tbody>
        <?php if (!$rekap): ?><tr><td colspan="9" class="text-center text-muted">Belum ada data pada periode ini.</td></tr><?php endif; ?>
        <?php foreach ($rekap as $r):
            $t = (int)$r->total_hadir + (int)$r->total_terlambat + (int)$r->total_alfa + (int)$r->total_izin + (int)$r->total_sakit + (int)$r->total_cuti;
            $pct = $t ? round(((int)$r->total_hadir + (int)$r->total_terlambat) / $t * 100) : 0;
            $tot['hadir'] += $r->total_hadir; $tot['terlambat'] += $r->total_terlambat; $tot['alfa'] += $r->total_alfa;
            $tot['izin'] += $r->total_izin; $tot['sakit'] += $r->total_sakit; $tot['cuti'] += $r->total_cuti; ?>
            <tr><td><?= html_escape($r->nik_internal) ?></td><td><?= html_escape($r->nama_karyawan) ?></td>
                <td class="text-center"><?= (int)$r->total_hadir ?></td><td class="text-center"><?= (int)$r->total_terlambat ?></td>
                <td class="text-center <?= $r->total_alfa > 0 ? 'text-danger fw-bold' : '' ?>"><?= (int)$r->total_alfa ?></td>
                <td class="text-center"><?= (int)$r->total_izin ?></td><td class="text-center"><?= (int)$r->total_sakit ?></td><td class="text-center"><?= (int)$r->total_cuti ?></td>
                <td class="text-center"><span class="badge bg-<?= $pct >= 90 ? 'success' : ($pct >= 75 ? 'warning text-dark' : 'danger') ?>"><?= $pct ?>%</span></td></tr>
        <?php endforeach; ?>
        </tbody>
        <?php if ($rekap): ?>
        <tfoot class="table-light fw-bold"><tr><td colspan="2" class="text-end">Total</td>
            <td class="text-center"><?= $tot['hadir'] ?></td><td class="text-center"><?= $tot['terlambat'] ?></td><td class="text-center"><?= $tot['alfa'] ?></td>
            <td class="text-center"><?= $tot['izin'] ?></td><td class="text-center"><?= $tot['sakit'] ?></td><td class="text-center"><?= $tot['cuti'] ?></td><td></td></tr></tfoot>
        <?php endif; ?>
    </table>
    </div>
</div>
