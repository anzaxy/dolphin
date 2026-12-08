<?php
if (!function_exists('tgl_indo_hari')) {
    function tgl_indo_hari($waktu = NULL) {
        $ts = $waktu ? strtotime($waktu) : time();
        $hari = array('Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu');
        $bulan = array(1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
        return $hari[(int)date('w', $ts)].', '.(int)date('j', $ts).' '.$bulan[(int)date('n', $ts)].' '.date('Y', $ts);
    }
}
if (!function_exists('tgl_indo_singkat')) {
    function tgl_indo_singkat($waktu) {
        if (!$waktu) { return '-'; }
        $ts = strtotime($waktu);
        if (!$ts) { return '-'; }
        $bulan = array(1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des');
        return date('j', $ts).' '.$bulan[(int)date('n', $ts)].' '.date('Y', $ts).' '.date('H:i', $ts);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape(isset($title) ? $title : 'Sistem Absensi') ?> | Sistem Absensi Dolphin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --dolphin-orange: #FF7A00;
            --dolphin-orange-dark: #E66E00;
            --dolphin-dark: #1E293B;
            --dolphin-ink: #0F172A;
            --dolphin-muted: #64748B;
            --dolphin-bg: #F4F6FA;
            --dolphin-border: #E7EBF0;
            --dolphin-shadow: 0 1px 2px rgba(15,23,42,.04), 0 10px 30px rgba(15,23,42,.06);
        }
        html, body { height: 100%; }
        body {
            background:
                radial-gradient(1100px 520px at 100% -10%, rgba(255,122,0,.06), transparent 60%),
                radial-gradient(900px 480px at -10% 110%, rgba(14,165,233,.05), transparent 55%),
                var(--dolphin-bg);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dolphin-ink);
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4, h5, h6 { letter-spacing: -.01em; }

        /* ===== Tombol & Form ===== */
        .btn { border-radius: 10px; font-weight: 600; }
        .btn-sm { border-radius: 9px; }
        .btn-primary {
            background: linear-gradient(135deg, #FF8A1E, #FF6A00) !important;
            border: 0 !important;
            box-shadow: 0 6px 14px rgba(255,122,0,.25);
        }
        .btn-primary:hover, .btn-primary:focus {
            background: linear-gradient(135deg, #FF7A00, #E85F00) !important;
            box-shadow: 0 8px 18px rgba(255,122,0,.32);
        }
        .form-control, .form-select {
            border-radius: 10px;
            border-color: #DDE3EB;
            font-size: .9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #FFB067;
            box-shadow: 0 0 0 .2rem rgba(255,122,0,.12);
        }
        .form-check-input:checked { background-color: var(--dolphin-orange); border-color: var(--dolphin-orange); }

        /* ===== Tabel ===== */
        .table > :not(caption) > * > * { padding: .6rem .7rem; }
        .table thead th {
            font-size: .76rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            font-weight: 700;
            color: #475569;
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
        }
        .table-dark th { background-color: var(--dolphin-dark) !important; color: #fff !important; }

        /* ===== Kartu konten ===== */
        .content-card {
            background: #fff;
            border-radius: 18px;
            padding: 24px;
            border: 1px solid var(--dolphin-border);
            box-shadow: var(--dolphin-shadow);
        }
        .content-card h3 { font-weight: 800; }

        /* ===== Sidebar ===== */
        .sidebar-modern {
            background:
                radial-gradient(620px 320px at 18% -6%, rgba(255,122,0,.12), transparent 62%),
                linear-gradient(180deg, #0F1B2A 0%, #0B1420 100%);
            border-right: 1px solid rgba(148,163,184,.10);
            padding: 22px 0 14px;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow-y: auto;
            position: sticky;
            top: 0;
        }
        .sidebar-modern::-webkit-scrollbar { width: 5px; }
        .sidebar-modern::-webkit-scrollbar-thumb { background: rgba(148,163,184,.25); border-radius: 99px; }

        .sidebar-brand { display: flex; align-items: center; gap: 12px; padding: 0 20px; margin-bottom: 18px; }
        .brand-mark {
            width: 42px; height: 42px; border-radius: 13px; flex-shrink: 0;
            display: grid; place-items: center; font-size: 1.3rem; color: #fff;
            background: linear-gradient(135deg, #FF9A3D, #FF6A00);
            box-shadow: 0 8px 18px rgba(255,122,0,.35);
        }
        .brand-title {
            font-weight: 800; letter-spacing: .06em; color: #fff;
            font-size: 1.05rem; line-height: 1.1; text-transform: uppercase;
        }
        .brand-sub {
            color: rgba(226,232,240,.55); font-size: .7rem;
            letter-spacing: .16em; text-transform: uppercase; margin-top: 3px;
        }
        .sidebar-user {
            margin: 0 14px 16px; padding: 12px 14px; border-radius: 14px;
            background: rgba(255,255,255,.045); border: 1px solid rgba(255,255,255,.07);
            display: flex; align-items: center; gap: 12px;
        }
        .avatar-ring {
            width: 40px; height: 40px; border-radius: 12px; flex-shrink: 0;
            background: linear-gradient(135deg, #FF9A3D, #FF6A00);
            display: grid; place-items: center; color: #fff; font-weight: 800; font-size: .95rem;
        }
        .sidebar-user .u-name {
            color: #fff; font-weight: 700; font-size: .85rem; line-height: 1.25;
            max-width: 130px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .sidebar-user .u-role { color: rgba(226,232,240,.52); font-size: .72rem; }
        .sidebar-section {
            padding: 0 24px; margin: 14px 0 8px;
            font-size: .66rem; font-weight: 700; letter-spacing: .16em;
            text-transform: uppercase; color: rgba(148,163,184,.55);
        }
        .sidebar-menu { list-style: none; padding: 0 12px; margin: 0; width: 100%; }
        .sidebar-menu li { margin-bottom: 2px; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 12px; border-radius: 11px;
            color: #B6C2D2; font-weight: 600; font-size: .9rem;
            text-decoration: none; transition: all .18s ease;
        }
        .sidebar-menu a i:first-child {
            width: 20px; text-align: center; font-size: 1.05rem;
            color: rgba(148,163,184,.85); transition: color .18s ease;
        }
        .sidebar-menu a:hover { background: rgba(255,255,255,.06); color: #fff; }
        .sidebar-menu a:hover i:first-child { color: #FFB067; }
        .sidebar-menu a.active-menu {
            background: linear-gradient(90deg, rgba(255,122,0,.22), rgba(255,122,0,.07));
            color: #FFB067;
            box-shadow: inset 0 0 0 1px rgba(255,122,0,.25);
        }
        .sidebar-menu a.active-menu i:first-child { color: #FF9A3D; }
        .menu-arrow {
            margin-left: auto; font-size: .72rem !important;
            color: rgba(148,163,184,.6); transition: transform .25s;
        }
        .menu-arrow.rotate { transform: rotate(90deg); }
        .submenu { list-style: none; padding: 0; margin: 2px 0 4px; }
        .submenu li a {
            padding: 7px 12px 7px 44px; font-size: .83rem;
            color: rgba(182,194,210,.8); border-radius: 10px; position: relative;
        }
        .submenu li a::before {
            content: ""; position: absolute; left: 27px; top: 50%;
            width: 5px; height: 5px; border-radius: 50%;
            background: rgba(148,163,184,.4); transform: translateY(-50%);
        }
        .submenu li a:hover { color: #fff; background: rgba(255,255,255,.04); }
        .submenu li a.active-menu {
            color: #FFB067; background: rgba(255,122,0,.08); font-weight: 700;
        }
        .submenu li a.active-menu::before {
            background: #FF9A3D; box-shadow: 0 0 0 3px rgba(255,122,0,.18);
        }
        .sidebar-foot { margin-top: auto; padding: 8px 12px 0; }
        .sidebar-foot .divider { border-top: 1px solid rgba(148,163,184,.12); margin: 8px 8px 10px; }
        .sidebar-menu a.logout-btn { color: #FCA5A5; }
        .sidebar-menu a.logout-btn:hover { background: rgba(239,68,68,.14); color: #fff; }
        .sidebar-foot .version {
            font-size: .66rem; color: rgba(148,163,184,.35);
            text-align: center; margin-top: 8px; letter-spacing: .08em;
        }

        /* ===== Kolom konten & topbar ===== */
        .content-col { height: 100vh; overflow-y: auto; }
        .content-topbar {
            position: sticky; top: 0; z-index: 20;
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 14px 28px;
            background: rgba(244,246,250,.82);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(15,23,42,.06);
        }
        .topbar-title { font-weight: 800; font-size: 1.02rem; line-height: 1.2; color: var(--dolphin-ink); }
        .topbar-sub { font-size: .74rem; color: var(--dolphin-muted); }
        .topbar-date {
            display: inline-flex; align-items: center; gap: 7px;
            font-size: .8rem; color: #475569; background: #fff;
            border: 1px solid var(--dolphin-border); padding: 6px 12px;
            border-radius: 99px; box-shadow: 0 1px 2px rgba(15,23,42,.04);
        }
        .role-badge {
            font-size: .72rem; font-weight: 700; letter-spacing: .03em;
            padding: 7px 12px; border-radius: 99px;
            background: rgba(255,122,0,.12); color: #C2410C;
            border: 1px solid rgba(255,122,0,.25);
        }
        .content-body { padding: 22px 28px 30px; }

        /* ===== Dashboard ===== */
        .dash-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            padding: 26px 28px; color: #fff;
            background:
                radial-gradient(700px 320px at 86% -20%, rgba(255,122,0,.35), transparent 60%),
                linear-gradient(120deg, #0F1B2A 0%, #16273A 55%, #1C2F45 100%);
            box-shadow: 0 18px 40px rgba(15,23,42,.18);
            border: 1px solid rgba(255,255,255,.06);
        }
        .dash-hero h2 { font-weight: 800; font-size: 1.5rem; margin: 12px 0 6px; color: #fff; }
        .dash-hero p { color: rgba(226,232,240,.72); max-width: 580px; margin-bottom: 16px; font-size: .92rem; }
        .hero-chip {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: .7rem; font-weight: 700; letter-spacing: .09em; text-transform: uppercase;
            color: #FFB067; background: rgba(255,122,0,.14);
            border: 1px solid rgba(255,122,0,.28); padding: 5px 11px; border-radius: 99px;
        }
        .hero-art {
            position: absolute; right: -40px; top: -50px; width: 250px; height: 250px;
            border-radius: 50%; border: 36px solid rgba(255,255,255,.045); pointer-events: none;
        }
        .hero-art::after {
            content: ""; position: absolute; inset: 42px; border-radius: 50%;
            border: 20px solid rgba(255,255,255,.035);
        }
        .hero-date {
            position: absolute; right: 26px; bottom: 20px; text-align: right;
            color: rgba(226,232,240,.6); font-size: .78rem; line-height: 1.2;
        }
        .hero-date strong { display: block; color: #fff; font-size: 1.55rem; font-weight: 800; }

        .stat-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
        .stat-card {
            background: #fff; border: 1px solid var(--dolphin-border); border-radius: 16px;
            padding: 18px; display: flex; align-items: flex-start; gap: 14px;
            box-shadow: 0 1px 2px rgba(15,23,42,.03);
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(15,23,42,.08); }
        .stat-icon {
            width: 46px; height: 46px; border-radius: 14px; flex-shrink: 0;
            display: grid; place-items: center; font-size: 1.3rem; color: #fff;
            background-image: linear-gradient(135deg, rgba(255,255,255,.22), rgba(255,255,255,0));
            background-color: var(--accent, var(--dolphin-orange));
            box-shadow: 0 8px 16px color-mix(in srgb, var(--accent, #FF7A00) 30%, transparent);
        }
        .stat-label { font-size: .74rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--dolphin-muted); }
        .stat-value { font-size: 1.75rem; font-weight: 800; letter-spacing: -.02em; line-height: 1.15; color: var(--dolphin-ink); }
        .stat-hint { font-size: .76rem; color: #94A3B8; margin-top: 2px; }

        .panel-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .panel-head h4 { font-size: 1rem; font-weight: 800; margin: 0; }
        .chart-box { position: relative; height: 220px; }

        .mini-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 9px 0; border-bottom: 1px dashed #EDF1F6; font-size: .87rem;
        }
        .mini-row:last-child { border-bottom: 0; }
        .mini-row strong { font-weight: 800; }
        .mini-dot { width: 9px; height: 9px; border-radius: 50%; display: inline-block; margin-right: 8px; }

        .progress-soft { height: 8px; background: #EEF2F6; border-radius: 99px; overflow: hidden; }
        .progress-soft > span {
            display: block; height: 100%; border-radius: 99px;
            background: linear-gradient(90deg, #FF9A3D, #FF6A00);
        }

        .activity-item { display: flex; gap: 12px; padding: 9px 0; border-bottom: 1px dashed #EDF1F6; }
        .activity-item:last-child { border-bottom: 0; }
        .activity-avatar {
            width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
            background: #F1F5F9; color: #475569; display: grid; place-items: center; font-size: .85rem;
        }
        .activity-text { font-size: .86rem; font-weight: 600; line-height: 1.3; }
        .activity-meta { font-size: .74rem; color: #94A3B8; }

        .quick-link {
            display: flex; align-items: center; gap: 12px; padding: 12px;
            border: 1px solid var(--dolphin-border); border-radius: 14px;
            text-decoration: none; color: var(--dolphin-ink); background: #fff;
            transition: all .18s ease;
        }
        .quick-link:hover { border-color: #FFD3A8; background: #FFF9F3; transform: translateY(-1px); box-shadow: 0 8px 18px rgba(255,122,0,.08); }
        .quick-link .q-ico {
            width: 38px; height: 38px; border-radius: 11px; flex-shrink: 0;
            display: grid; place-items: center; font-size: 1.05rem;
            background: rgba(255,122,0,.10); color: var(--dolphin-orange-dark);
        }
        .quick-link .q-title { font-weight: 700; font-size: .88rem; line-height: 1.2; }
        .quick-link .q-sub { font-size: .73rem; color: #94A3B8; }
        .quick-link .q-arrow { margin-left: auto; color: #CBD5E1; }

        .text-orange { color: var(--dolphin-orange) !important; }
        .min-w-0 { min-width: 0; }

        @media (max-width: 1199.98px) { .stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 575.98px) { .stat-grid { grid-template-columns: 1fr; } }
        @media (max-width: 991.98px) {
            .hero-date { display: none; }
        }
        @media (max-width: 767.98px) {
            .sidebar-modern { height: auto; position: relative; padding-bottom: 10px; }
            .sidebar-brand { margin-bottom: 10px; }
            .sidebar-section, .sidebar-user, .sidebar-foot { display: none; }
            .sidebar-menu { display: flex; flex-wrap: wrap; gap: 4px; padding: 0 10px; }
            .sidebar-menu li { width: auto; }
            .sidebar-menu a { padding: 8px 10px; font-size: .82rem; }
            .content-topbar { padding: 12px 16px; }
            .content-body { padding: 16px; }
            .topbar-sub { display: none; }
            .hero-art { display: none; }
        }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0">
