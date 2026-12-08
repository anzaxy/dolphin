<?php
$hari = (array)$hari;
$total_hari = array_sum($hari);
$nama = $this->session->userdata('nama');
$persen_fp = $aktif > 0 ? (int)round($fp_aktif / $aktif * 100) : 0;
?>

<div class="dash-hero mb-3">
    <span class="hero-chip"><i class="bi bi-shield-check"></i> Portal Yayasan</span>
    <h2>Selamat datang, <?= html_escape($nama) ?></h2>
    <p>Kelola data karyawan Yayasan, pantau absensi harian, dan unduh laporan kehadiran.</p>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url('yayasan/karyawan') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-people-fill me-1"></i> Data Karyawan
        </a>
        <a href="<?= site_url('yayasan/absensi/karyawan') ?>" class="btn btn-outline-light btn-sm">
            <i class="bi bi-clock-history me-1"></i> Data Absensi
        </a>
        <a href="<?= site_url('yayasan/laporan') ?>" class="btn btn-outline-light btn-sm">
            <i class="bi bi-bar-chart-line-fill me-1"></i> Laporan
        </a>
    </div>
    <div class="hero-art"></div>
    <div class="hero-date"><strong><?= date('d') ?></strong><?= tgl_indo_hari() ?></div>
</div>

<div class="stat-grid mb-3">
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #0F172A;"><i class="bi bi-people-fill"></i></div>
        <div class="min-w-0">
            <div class="stat-label">Total Karyawan</div>
            <div class="stat-value"><?= (int)$total ?></div>
            <div class="stat-hint">karyawan Yayasan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #10B981;"><i class="bi bi-person-check-fill"></i></div>
        <div class="min-w-0">
            <div class="stat-label">Aktif</div>
            <div class="stat-value"><?= (int)$aktif ?></div>
            <div class="stat-hint">siap dijadwalkan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #94A3B8;"><i class="bi bi-person-dash-fill"></i></div>
        <div class="min-w-0">
            <div class="stat-label">Nonaktif</div>
            <div class="stat-value"><?= (int)$nonaktif ?></div>
            <div class="stat-hint">tidak dijadwalkan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #EF4444;"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div class="min-w-0">
            <div class="stat-label">Alfa Bulan Ini</div>
            <div class="stat-value"><?= (int)$alfa ?></div>
            <div class="stat-hint">karyawan Yayasan</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-5">
        <div class="content-card h-100">
            <div class="panel-head">
                <h4>Status Karyawan</h4>
                <span class="text-muted small"><?= (int)$total ?> karyawan</span>
            </div>
            <div class="chart-box"><canvas id="chartStatus"></canvas></div>
            <div class="d-flex justify-content-center gap-4 mt-2 small text-muted">
                <span><span class="mini-dot" style="background:#FF7A00"></span>Aktif <?= (int)$aktif ?></span>
                <span><span class="mini-dot" style="background:#CBD5E1"></span>Nonaktif <?= (int)$nonaktif ?></span>
            </div>
        </div>
    </div>

    <div class="col-xl-3">
        <div class="content-card h-100">
            <div class="panel-head">
                <h4>Kehadiran Hari Ini</h4>
                <i class="bi bi-calendar-check text-muted"></i>
            </div>
            <div class="mini-row"><span><span class="mini-dot" style="background:#10B981"></span>Hadir</span><strong><?= (int)$hari['hadir'] ?></strong></div>
            <div class="mini-row"><span><span class="mini-dot" style="background:#F59E0B"></span>Terlambat</span><strong><?= (int)$hari['terlambat'] ?></strong></div>
            <div class="mini-row"><span><span class="mini-dot" style="background:#0EA5E9"></span>Izin / Sakit / Cuti</span><strong><?= (int)$hari['izin'] ?></strong></div>
            <div class="mini-row"><span><span class="mini-dot" style="background:#EF4444"></span>Alfa</span><strong><?= (int)$hari['alfa'] ?></strong></div>
            <?php if ($total_hari === 0): ?>
                <div class="text-muted small mt-2"><i class="bi bi-info-circle me-1"></i>Belum ada data absensi hari ini.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="content-card h-100">
            <div class="panel-head">
                <h4>Kelengkapan Fingerprint</h4>
                <span class="fw-bold"><?= $persen_fp ?>%</span>
            </div>
            <div class="d-flex align-items-end gap-2 mb-2">
                <div class="stat-value"><?= (int)$fp_aktif ?></div>
                <div class="text-muted small pb-2">dari <?= (int)$aktif ?> karyawan aktif</div>
            </div>
            <div class="progress-soft mb-3"><span style="width: <?= $persen_fp ?>%"></span></div>
            <?php if ($fp_aktif >= $aktif): ?>
                <div class="text-muted small"><i class="bi bi-check-circle-fill text-success me-1"></i>Semua karyawan aktif sudah memiliki ID fingerprint.</div>
            <?php else: ?>
                <div class="text-muted small"><i class="bi bi-exclamation-circle-fill text-warning me-1"></i><?= (int)($aktif - $fp_aktif) ?> karyawan aktif belum memiliki ID fingerprint.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-3">
        <a href="<?= site_url('yayasan/karyawan') ?>" class="quick-link">
            <div class="q-ico"><i class="bi bi-person-plus-fill"></i></div>
            <div>
                <div class="q-title">Data Karyawan</div>
                <div class="q-sub">Tambah, ubah, dan atur status</div>
            </div>
            <i class="bi bi-chevron-right q-arrow"></i>
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= site_url('yayasan/absensi/karyawan') ?>" class="quick-link">
            <div class="q-ico"><i class="bi bi-fingerprint"></i></div>
            <div>
                <div class="q-title">Data Absensi</div>
                <div class="q-sub">Riwayat kehadiran karyawan</div>
            </div>
            <i class="bi bi-chevron-right q-arrow"></i>
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= site_url('yayasan/laporan') ?>" class="quick-link">
            <div class="q-ico"><i class="bi bi-bar-chart-line-fill"></i></div>
            <div>
                <div class="q-title">Laporan Absensi</div>
                <div class="q-sub">Rekap bulanan &amp; ekspor</div>
            </div>
            <i class="bi bi-chevron-right q-arrow"></i>
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= site_url('yayasan/izin') ?>" class="quick-link">
            <div class="q-ico"><i class="bi bi-patch-check-fill"></i></div>
            <div>
                <div class="q-title">Verifikasi Izin</div>
                <div class="q-sub">Setujui / tolak pengajuan</div>
            </div>
            <i class="bi bi-chevron-right q-arrow"></i>
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    var el = document.getElementById('chartStatus');
    if (!el || typeof Chart === 'undefined') { return; }
    new Chart(el, {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Nonaktif'],
            datasets: [{
                data: [<?= (int)$aktif ?>, <?= (int)$nonaktif ?>],
                backgroundColor: ['#FF7A00', '#CBD5E1'],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            cutout: '70%',
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
})();
</script>
