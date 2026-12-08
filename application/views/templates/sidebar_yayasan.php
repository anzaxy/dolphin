<?php
// Menu aktif berdasarkan segmen URL.
function is_active($url) {
    return (strpos(current_url(), $url) !== false) ? 'active-menu' : '';
}

$nama = (string)$this->session->userdata('nama');
$inisial = function_exists('mb_substr') ? mb_substr($nama, 0, 1) : substr($nama, 0, 1);
?>
<div class="col-md-2 sidebar-modern">
    <div class="sidebar-brand">
        <div class="brand-mark"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="brand-title">Yayasan</div>
            <div class="brand-sub">Rajawali</div>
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
            <a href="<?= site_url('yayasan/dashboard') ?>" class="<?= is_active('yayasan/dashboard') ?>">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?= site_url('yayasan/laporan') ?>" class="<?= is_active('yayasan/laporan') ?>">
                <i class="bi bi-bar-chart-line-fill"></i> Laporan Absensi
            </a>
        </li>
    </ul>

    <div class="sidebar-section">Persetujuan</div>
    <ul class="sidebar-menu">
        <li>
            <a href="<?= site_url('yayasan/izin') ?>" class="<?= is_active('yayasan/izin') ?>">
                <i class="bi bi-patch-check-fill"></i> Verifikasi Izin
            </a>
        </li>
    </ul>

    <div class="sidebar-section">Data Karyawan</div>
    <ul class="sidebar-menu">
        <li>
            <a href="<?= site_url('yayasan/karyawan') ?>" class="<?= is_active('yayasan/karyawan') ?>">
                <i class="bi bi-people-fill"></i> Data Karyawan
            </a>
        </li>
        <li>
            <a href="<?= site_url('yayasan/absensi/karyawan') ?>" class="<?= (is_active('yayasan/absensi') && strpos(current_url(), 'yayasan/absensi/mesin') === false) ? 'active-menu' : '' ?>">
                <i class="bi bi-clock-history"></i> Data Absensi
            </a>
        </li>
        <li>
            <a href="<?= site_url('yayasan/absensi/mesin') ?>" class="<?= is_active('yayasan/absensi/mesin') ?>">
                <i class="bi bi-fingerprint"></i> Simulasi Mesin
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
            <span class="role-badge">Admin Yayasan</span>
        </div>
    </div>
    <div class="content-body">
