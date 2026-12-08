<?php
$hari = (array)$hari;
$total_hari = array_sum($hari);
$nama = $this->session->userdata('nama');
?>

<div class="dash-hero mb-3">
    <span class="hero-chip"><i class="bi bi-stars"></i> Ringkasan Operasional</span>
    <h2>Selamat datang, <?= html_escape($nama) ?></h2>
    <p>Pantau kehadiran karyawan Yayasan dan PT Dolphin, susun formasi shift, serta verifikasi izin dalam satu tempat.</p>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url('dolphin/formasi') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-diagram-3-fill me-1"></i> Formasi Shift
        </a>
        <a href="<?= site_url('dolphin/jadwal') ?>" class="btn btn-outline-light btn-sm">
            <i class="bi bi-calendar-week-fill me-1"></i> Atur Shift Kerja
        </a>
        <a href="<?= site_url('dolphin/izin') ?>" class="btn btn-outline-light btn-sm">
            <i class="bi bi-journal-check me-1"></i> Kelola Izin
        </a>
    </div>
    <div class="hero-art"></div>
    <div class="hero-date"><strong><?= date('d') ?></strong><?= tgl_indo_hari() ?></div>
</div>

<div class="stat-grid mb-3">
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #0EA5E9;"><i class="bi bi-people-fill"></i></div>
        <div class="min-w-0">
            <div class="stat-label">Karyawan Yayasan</div>
            <div class="stat-value"><?= (int)$yayasan_aktif ?></div>
            <div class="stat-hint">aktif dari <?= (int)$yayasan_total ?> karyawan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #FF7A00;"><i class="bi bi-person-badge-fill"></i></div>
        <div class="min-w-0">
            <div class="stat-label">Karyawan PT Dolphin</div>
            <div class="stat-value"><?= (int)$dolphin_aktif ?></div>
            <div class="stat-hint">aktif dari <?= (int)$dolphin_total ?> karyawan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #F59E0B;"><i class="bi bi-hourglass-split"></i></div>
        <div class="min-w-0">
            <div class="stat-label">Izin Menunggu</div>
            <div class="stat-value"><?= (int)$menunggu ?></div>
            <div class="stat-hint">perlu verifikasi admin</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #EF4444;"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div class="min-w-0">
            <div class="stat-label">Alfa Bulan Ini</div>
            <div class="stat-value"><?= (int)$alfa_bulan ?></div>
            <div class="stat-hint">Yayasan <?= (int)$alfa_yayasan ?> &middot; Dolphin <?= (int)$alfa_dolphin ?></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-5">
        <div class="content-card h-100">
            <div class="panel-head">
                <h4>Komposisi Karyawan</h4>
                <span class="text-muted small">karyawan aktif</span>
            </div>
            <div class="chart-box"><canvas id="chartKomposisi"></canvas></div>
            <div class="d-flex justify-content-center gap-4 mt-2 small text-muted">
                <span><span class="mini-dot" style="background:#0EA5E9"></span>Yayasan <?= (int)$yayasan_aktif ?></span>
                <span><span class="mini-dot" style="background:#FF7A00"></span>PT Dolphin <?= (int)$dolphin_aktif ?></span>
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
                <h4>Aktivitas Terbaru</h4>
                <i class="bi bi-clock-history text-muted"></i>
            </div>
            <?php if (empty($aktivitas)): ?>
                <div class="text-muted small">Belum ada aktivitas tercatat.</div>
            <?php else: foreach ($aktivitas as $a): ?>
                <div class="activity-item">
                    <div class="activity-avatar"><i class="bi bi-activity"></i></div>
                    <div class="min-w-0">
                        <div class="activity-text"><?= html_escape($a->aktivitas) ?></div>
                        <div class="activity-meta"><?= html_escape($a->nama ?: 'Sistem') ?> &middot; <?= tgl_indo_singkat($a->created_at) ?></div>
                        <?php if (!empty($a->detail)): ?>
                            <div class="activity-meta text-truncate"><?= html_escape($a->detail) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    var el = document.getElementById('chartKomposisi');
    if (!el || typeof Chart === 'undefined') { return; }
    new Chart(el, {
        type: 'doughnut',
        data: {
            labels: ['Yayasan', 'PT Dolphin'],
            datasets: [{
                data: [<?= (int)$yayasan_aktif ?>, <?= (int)$dolphin_aktif ?>],
                backgroundColor: ['#0EA5E9', '#FF7A00'],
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
