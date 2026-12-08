<?php
// Menu aktif: cocokkan URL tanpa parameter / halaman anak.
function is_active($url) {
    $current = rtrim(current_url(), '/');
    $target  = rtrim(site_url($url), '/');
    if ($current === $target) { return 'active-menu'; }
    if (strpos($current, $target.'?') !== false) { return 'active-menu'; }
    if (strpos($current, $target.'/') !== false) { return 'active-menu'; }
    return '';
}

$is_karyawan_active = (strpos(current_url(), '/dolphin/karyawan') !== false);
$is_absensi_active  = (strpos(current_url(), '/dolphin/absensi') !== false);

$nama = (string)$this->session->userdata('nama');
$inisial = function_exists('mb_substr') ? mb_substr($nama, 0, 1) : substr($nama, 0, 1);
?>
<div class="col-md-2 sidebar-modern">
    <div class="sidebar-brand">
        <div class="brand-mark"><i class="bi bi-water"></i></div>
        <div>
            <div class="brand-title">PT Dolphin</div>
            <div class="brand-sub">Food &amp; Beverage</div>
        </div>
    </div>

    <div class="sidebar-user">
        <div class="avatar-ring"><?= html_escape(strtoupper($inisial)) ?></div>
        <div class="min-w-0">
            <div class="u-name"><?= html_escape($nama) ?></div>
            <div class="u-role">Administrator</div>
        </div>
    </div>

    <div class="sidebar-section">Menu Utama</div>
    <ul class="sidebar-menu">
        <li>
            <a href="<?= site_url('dolphin/dashboard') ?>" class="<?= is_active('dolphin/dashboard') ?>">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?= site_url('dolphin/formasi') ?>" class="<?= is_active('dolphin/formasi') ?>">
                <i class="bi bi-diagram-3-fill"></i> Formasi Shift
            </a>
        </li>
        <li>
            <a href="<?= site_url('dolphin/jadwal') ?>" class="<?= is_active('dolphin/jadwal') ?>">
                <i class="bi bi-calendar-week-fill"></i> Atur Shift Kerja
            </a>
        </li>
    </ul>

    <div class="sidebar-section">Manajemen</div>
    <ul class="sidebar-menu">
        <li>
            <a href="#menuKaryawan" data-bs-toggle="collapse" role="button"
               aria-expanded="<?= $is_karyawan_active ? 'true' : 'false' ?>" aria-controls="menuKaryawan"
               class="<?= $is_karyawan_active ? 'active-menu' : '' ?>">
                <i class="bi bi-people-fill"></i> Data Karyawan
                <i class="bi bi-chevron-right menu-arrow <?= $is_karyawan_active ? 'rotate' : '' ?>"></i>
            </a>
            <div class="collapse <?= $is_karyawan_active ? 'show' : '' ?>" id="menuKaryawan">
                <ul class="submenu">
                    <li><a href="<?= site_url('dolphin/karyawan') ?>" class="<?= is_active('dolphin/karyawan') ?>">Karyawan Yayasan</a></li>
                    <li><a href="<?= site_url('dolphin/karyawan_dolphin') ?>" class="<?= is_active('dolphin/karyawan_dolphin') ?>">Karyawan Dolphin</a></li>
                </ul>
            </div>
        </li>
        <li>
            <a href="#menuAbsensi" data-bs-toggle="collapse" role="button"
               aria-expanded="<?= $is_absensi_active ? 'true' : 'false' ?>" aria-controls="menuAbsensi"
               class="<?= $is_absensi_active ? 'active-menu' : '' ?>">
                <i class="bi bi-fingerprint"></i> Absensi
                <i class="bi bi-chevron-right menu-arrow <?= $is_absensi_active ? 'rotate' : '' ?>"></i>
            </a>
            <div class="collapse <?= $is_absensi_active ? 'show' : '' ?>" id="menuAbsensi">
                <ul class="submenu">
                    <li><a href="<?= site_url('dolphin/absensi/yayasan') ?>" class="<?= is_active('dolphin/absensi/yayasan') ?>">Absensi Yayasan</a></li>
                    <li><a href="<?= site_url('dolphin/absensi/dolphin') ?>" class="<?= is_active('dolphin/absensi/dolphin') ?>">Absensi Dolphin</a></li>
                    <li><a href="<?= site_url('dolphin/absensi/mesin') ?>" class="<?= is_active('dolphin/absensi/mesin') ?>">Simulasi Mesin</a></li>
                    <li><a href="<?= site_url('dolphin/absensi/import') ?>" class="<?= is_active('dolphin/absensi/import') ?>">Import CSV</a></li>
                </ul>
            </div>
        </li>
        <li>
            <a href="<?= site_url('dolphin/izin') ?>" class="<?= is_active('dolphin/izin') ?>">
                <i class="bi bi-journal-check"></i> Kelola Izin &amp; Cuti
            </a>
        </li>
        <li>
            <a href="<?= site_url('dolphin/laporan') ?>" class="<?= is_active('dolphin/laporan') ?>">
                <i class="bi bi-bar-chart-line-fill"></i> Rekap Laporan
            </a>
        </li>
    </ul>

    <div class="sidebar-foot">
        <div class="divider"></div>
        <ul class="sidebar-menu" style="padding: 0;">
            <li>
                <a href="<?= site_url('auth/logout') ?>" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </li>
        </ul>
        <div class="version">Absensi Dolphin &middot; v1.0</div>
    </div>
</div>

<!-- Kolom konten -->
<div class="col-md-10 content-col">
    <div class="content-topbar">
        <div>
            <div class="topbar-title"><?= html_escape(isset($title) ? $title : 'Dashboard') ?></div>
            <div class="topbar-sub">Sistem Absensi &amp; Shift Karyawan</div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="topbar-date d-none d-lg-inline-flex"><i class="bi bi-calendar3"></i> <?= tgl_indo_hari() ?></span>
            <span class="role-badge">Admin PT Dolphin</span>
        </div>
    </div>
    <div class="content-body">
