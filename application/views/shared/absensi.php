<?php
$st = array('hadir' => array('success', 'Hadir'), 'terlambat' => array('warning text-dark', 'Terlambat'), 'alfa' => array('danger', 'Alfa'),
            'izin' => array('info text-dark', 'Izin'), 'sakit' => array('secondary', 'Sakit'), 'cuti' => array('primary', 'Cuti'));
$prev = date('Y-m-d', strtotime($tanggal.' -1 day'));
$next = date('Y-m-d', strtotime($tanggal.' +1 day'));
$link = function ($t) use ($base_url, $q) { return site_url($base_url).'?tanggal='.$t.($q !== '' ? '&q='.urlencode($q) : ''); };
$export = ($this->session->userdata('role') === 'admin_dolphin')
    ? site_url('dolphin/absensi/export/'.$tipe.'?tanggal='.$tanggal) : site_url('yayasan/absensi/export?tanggal='.$tanggal);
$hari = array('Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu');
$label_tgl = $hari[(int)date('w', strtotime($tanggal))].', '.date('d-m-Y', strtotime($tanggal));
?>
<style>
    .abs-card { border-radius: 12px; }
    .abs-stat { border-radius: 12px; border: 1px solid #eee; padding: 12px 14px; background: #fff; }
    .abs-stat .n { font-size: 1.6rem; font-weight: 700; line-height: 1.1; }
    .abs-scroll { max-height: 420px; overflow-y: auto; }
    .abs-scroll thead th { position: sticky; top: 0; background: #f8f9fa; z-index: 1; }
</style>

<div class="content-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h3 class="fw-bold mb-0"><?= html_escape($title_tabel) ?></h3>
            <div class="text-muted"><?= $label_tgl ?></div>
        </div>
        <?php if ($can_proses): ?>
        <div class="d-flex gap-2">
            <a href="<?= site_url('dolphin/absensi/mesin') ?>" class="btn btn-outline-dark"><i class="bi bi-fingerprint"></i> Simulasi Mesin</a>
            <a href="<?= site_url('dolphin/absensi/import') ?>" class="btn btn-outline-dark"><i class="bi bi-upload"></i> Import CSV</a>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($tabs): ?>
    <ul class="nav nav-pills mb-3">
        <li class="nav-item"><a class="nav-link <?= $tipe === 'yayasan' ? 'active' : '' ?>" style="<?= $tipe === 'yayasan' ? 'background:#FF7A00' : 'color:#FF7A00' ?>" href="<?= site_url('dolphin/absensi/yayasan?tanggal='.$tanggal) ?>">Karyawan Yayasan</a></li>
        <li class="nav-item"><a class="nav-link <?= $tipe === 'dolphin' ? 'active' : '' ?>" style="<?= $tipe === 'dolphin' ? 'background:#FF7A00' : 'color:#FF7A00' ?>" href="<?= site_url('dolphin/absensi/dolphin?tanggal='.$tanggal) ?>">Karyawan PT Dolphin</a></li>
    </ul>
    <?php endif; ?>

    <!-- Navigasi tanggal, pencarian, aksi -->
    <div class="row g-2 align-items-center mb-3">
        <div class="col-lg-6">
            <form method="get" action="<?= site_url($base_url) ?>" class="d-flex gap-2 flex-wrap">
                <a href="<?= $link($prev) ?>" class="btn btn-outline-secondary" title="Hari sebelumnya"><i class="bi bi-chevron-left"></i></a>
                <input type="date" name="tanggal" class="form-control" style="max-width:170px" value="<?= html_escape($tanggal) ?>" onchange="this.form.submit()">
                <a href="<?= $link($next) ?>" class="btn btn-outline-secondary" title="Hari berikutnya"><i class="bi bi-chevron-right"></i></a>
                <a href="<?= $link(date('Y-m-d')) ?>" class="btn btn-outline-secondary">Hari ini</a>
                <input type="text" name="q" class="form-control" style="max-width:190px" placeholder="Cari nama / NIK" value="<?= html_escape($q) ?>">
                <button class="btn text-white" style="background:#FF7A00"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="col-lg-6 text-lg-end d-flex gap-2 justify-content-lg-end flex-wrap">
            <a href="<?= $export ?>" class="btn btn-outline-success"><i class="bi bi-filetype-csv"></i> Unduh CSV</a>
            <?php if ($can_proses): ?>
            <form method="post" action="<?= site_url('dolphin/absensi/proses_absen') ?>">
                <input type="hidden" name="tanggal" value="<?= html_escape($tanggal) ?>">
                <input type="hidden" name="tipe" value="<?= html_escape($tipe) ?>">
                <button class="btn btn-success" onclick="return confirm('Olah absensi tanggal ini dari data fingerprint?')"><i class="bi bi-arrow-repeat"></i> Proses Absensi</button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ringkasan -->
    <div class="row g-2 mb-4">
        <div class="col-6 col-md-2"><div class="abs-stat"><div class="text-muted small">Terjadwal</div><div class="n"><?= $ringkasan['total'] ?></div></div></div>
        <div class="col-6 col-md-2"><div class="abs-stat"><div class="text-muted small">Hadir</div><div class="n text-success"><?= $ringkasan['hadir'] ?></div></div></div>
        <div class="col-6 col-md-2"><div class="abs-stat"><div class="text-muted small">Terlambat</div><div class="n text-warning"><?= $ringkasan['terlambat'] ?></div></div></div>
        <div class="col-6 col-md-2"><div class="abs-stat"><div class="text-muted small">Alfa</div><div class="n text-danger"><?= $ringkasan['alfa'] ?></div></div></div>
        <div class="col-6 col-md-2"><div class="abs-stat"><div class="text-muted small">Izin / Sakit / Cuti</div><div class="n text-primary"><?= $ringkasan['izin'] + $ringkasan['sakit'] + $ringkasan['cuti'] ?></div></div></div>
        <div class="col-6 col-md-2"><div class="abs-stat"><div class="text-muted small">Kehadiran</div><div class="n"><?= $ringkasan['persen'] ?>%</div></div></div>
    </div>

    <?php if (empty($absensi)): ?>
        <div class="alert alert-warning text-center mb-0">
            <?= $q !== '' ? 'Tidak ada hasil untuk pencarian ini.' : 'Belum ada data absensi pada tanggal ini.' ?>
            <?php if ($can_proses && $q === ''): ?><br><small>Pastikan jadwal kerja sudah dibuat, lalu klik <b>Proses Absensi</b>.</small><?php endif; ?>
        </div>
    <?php else: ?>
    <div class="row g-3">
        <?php foreach ($absensi as $shift_id => $list):
            $s = isset($shifts[$shift_id]) ? $shifts[$shift_id] : NULL;
            $hit = array(); foreach ($list as $a) { $hit[$a->status] = isset($hit[$a->status]) ? $hit[$a->status] + 1 : 1; } ?>
        <div class="col-xl-4 col-lg-6">
            <div class="card abs-card h-100 shadow-sm border-0 border-top border-4" style="border-top-color:#FF7A00 !important">
                <div class="card-header bg-white border-0 pt-3 text-center">
                    <div class="fw-bold" style="color:#FF7A00"><?= html_escape($s ? $s->nama : 'Tanpa shift') ?></div>
                    <?php if ($s): ?><small class="text-muted"><?= substr($s->jam_masuk, 0, 5) ?> - <?= substr($s->jam_pulang, 0, 5) ?></small><?php endif; ?>
                    <div class="mt-1">
                        <span class="badge bg-light text-dark border"><?= count($list) ?> orang</span>
                        <?php foreach ($hit as $k => $v): ?><span class="badge bg-<?= $st[$k][0] ?>"><?= $st[$k][1] ?> <?= $v ?></span> <?php endforeach; ?>
                    </div>
                </div>
                <div class="card-body p-0 abs-scroll">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th class="ps-3">Nama</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php foreach ($list as $a): ?>
                            <tr>
                                <td class="ps-3"><strong><?= html_escape($a->nama_karyawan) ?></strong><br><small class="text-muted"><?= html_escape($a->nik_internal) ?></small></td>
                                <td><?= $a->jam_masuk ? substr($a->jam_masuk, 0, 5) : '-' ?></td>
                                <td><?= $a->jam_pulang ? substr($a->jam_pulang, 0, 5) : '-' ?></td>
                                <td><span class="badge bg-<?= $st[$a->status][0] ?>"><?= $st[$a->status][1] ?></span>
                                    <?php if ($a->status === 'terlambat'): ?><br><small class="text-muted"><?= (int)$a->menit_terlambat ?> mnt</small><?php endif; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
