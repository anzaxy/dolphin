<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Sistem Absensi Dolphin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --dolphin-orange: #FF7A00;
            --dolphin-orange-dark: #E66E00;
            --dolphin-orange-light: #FFB25E;
            --dolphin-dark: #1F2A37;
            --dolphin-muted: #6B7280;
            --dolphin-border: #E5E7EB;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { height: 100%; }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, sans-serif;
            color: var(--dolphin-dark);
            background: #F7F8FA;
            -webkit-font-smoothing: antialiased;
        }

        .login-shell {
            display: flex;
            min-height: 100vh;
        }

        /* ---------- LEFT: Branding panel ---------- */
        .brand-panel {
            position: relative;
            flex: 1 1 46%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 56px;
            overflow: hidden;
            color: #fff;
            background:
                radial-gradient(1200px 600px at -10% -20%, rgba(255,255,255,0.22), transparent 60%),
                linear-gradient(150deg, #FF8A1F 0%, #FF7A00 45%, #E85D00 100%);
        }

        .brand-panel::before,
        .brand-panel::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.10);
            filter: blur(2px);
        }
        .brand-panel::before {
            width: 420px; height: 420px;
            right: -140px; top: -120px;
        }
        .brand-panel::after {
            width: 300px; height: 300px;
            left: -120px; bottom: -100px;
            background: rgba(255, 255, 255, 0.07);
        }

        .brand-top { position: relative; z-index: 1; }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: #fff;
        }

        .brand-logo-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(6px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .brand-logo-text strong {
            display: block;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: 0.02em;
        }
        .brand-logo-text span {
            font-size: 12.5px;
            font-weight: 500;
            opacity: 0.85;
        }

        .brand-hero {
            position: relative;
            z-index: 1;
            max-width: 440px;
            margin: 40px 0;
        }

        .brand-hero h1 {
            font-size: clamp(30px, 3.2vw, 42px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 16px;
        }

        .brand-hero p {
            font-size: 15.5px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.88);
        }

        .brand-features {
            position: relative;
            z-index: 1;
            display: grid;
            gap: 12px;
            margin-top: 28px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.94);
        }

        .feature-check {
            flex: 0 0 auto;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.35);
        }

        .brand-footer {
            position: relative;
            z-index: 1;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.75);
        }

        /* ---------- RIGHT: Form panel ---------- */
        .form-panel {
            position: relative;
            overflow: hidden;
            flex: 1 1 54%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 24px;
            background:
                radial-gradient(700px 400px at 110% 0%, rgba(255, 122, 0, 0.07), transparent 60%),
                radial-gradient(600px 400px at -10% 100%, rgba(255, 122, 0, 0.06), transparent 60%),
                #FBFBFD;
        }

        .form-panel .deco {
            position: absolute;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 122, 0, 0.14);
            pointer-events: none;
            z-index: 0;
        }
        .form-panel .deco-1 {
            width: 340px; height: 340px;
            top: -130px; right: -100px;
        }
        .form-panel .deco-2 {
            width: 210px; height: 210px;
            top: -40px; right: -30px;
            border-color: rgba(255, 122, 0, 0.09);
        }
        .form-panel .deco-3 {
            width: 420px; height: 420px;
            bottom: -230px; left: -160px;
            border-color: rgba(31, 42, 55, 0.05);
        }

        .form-wrap {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
        }

        .form-mobile-brand {
            display: none;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
        }
        .form-mobile-brand .brand-logo-icon {
            width: 44px; height: 44px;
            background: linear-gradient(150deg, var(--dolphin-orange-light), var(--dolphin-orange));
            border: none;
            color: #fff;
        }
        .form-mobile-brand strong { font-size: 15px; font-weight: 800; }
        .form-mobile-brand span { display: block; font-size: 12px; color: var(--dolphin-muted); }

        .form-head { margin-bottom: 30px; }

        .form-head h2 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }

        .form-head p {
            font-size: 14.5px;
            color: var(--dolphin-muted);
            line-height: 1.6;
        }

        .alert-modern {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 16px;
            margin-bottom: 22px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 500;
            color: #B42318;
            background: #FEF3F2;
            border: 1px solid #FECDCA;
        }

        .field { margin-bottom: 20px; }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #374151;
        }

        .input-group-modern {
            position: relative;
        }

        .input-group-modern .field-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            display: flex;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-group-modern input {
            width: 100%;
            height: 52px;
            padding: 0 48px;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 500;
            color: var(--dolphin-dark);
            background: #fff;
            border: 1.5px solid var(--dolphin-border);
            border-radius: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input-group-modern input::placeholder {
            color: #B3B9C4;
            font-weight: 400;
        }

        .input-group-modern input:focus {
            border-color: var(--dolphin-orange);
            box-shadow: 0 0 0 4px rgba(255, 122, 0, 0.14);
        }

        .input-group-modern:focus-within .field-icon {
            color: var(--dolphin-orange);
        }

        .toggle-pass {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border: none;
            border-radius: 10px;
            background: transparent;
            color: #9CA3AF;
            cursor: pointer;
            transition: color 0.2s ease, background 0.2s ease;
        }

        .toggle-pass:hover {
            color: var(--dolphin-orange);
            background: rgba(255, 122, 0, 0.08);
        }

        .btn-login {
            width: 100%;
            height: 54px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 6px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.01em;
            color: #fff;
            background: linear-gradient(135deg, #FF8A1F 0%, var(--dolphin-orange) 55%, var(--dolphin-orange-dark) 100%);
            border: none;
            border-radius: 14px;
            cursor: pointer;
            box-shadow: 0 10px 24px -8px rgba(255, 122, 0, 0.55);
            transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-login:hover {
            filter: brightness(1.03);
            box-shadow: 0 14px 30px -8px rgba(255, 122, 0, 0.6);
        }

        .btn-login:active {
            transform: translateY(1px);
        }

        .footer-help {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 14px;
            font-size: 12.5px;
            color: var(--dolphin-muted);
        }

        .footer-help svg { color: var(--dolphin-orange); flex-shrink: 0; }

        .form-foot {
            margin-top: 26px;
            text-align: center;
            font-size: 12.5px;
            color: var(--dolphin-muted);
        }

        .form-foot strong { color: #4B5563; font-weight: 700; }

        /* ---------- Responsive ---------- */
        @media (max-width: 991.98px) {
            .brand-panel { display: none; }
            .form-mobile-brand { display: flex; }
            .form-panel {
                min-height: 100vh;
                padding: 36px 22px;
            }
            .form-wrap {
                background: #fff;
                border-radius: 24px;
                padding: 34px 28px;
                box-shadow: 0 24px 60px -20px rgba(31, 42, 55, 0.18);
                border: 1px solid #F0F1F4;
            }
            .form-head h2 { font-size: 24px; }
        }

        @media (max-width: 420px) {
            .form-wrap { padding: 28px 20px; }
            .input-group-modern input { height: 50px; }
            .btn-login { height: 52px; }
        }
    </style>
</head>
<body>

<div class="login-shell">

    <!-- Branding panel -->
    <section class="brand-panel">
        <div class="brand-top">
            <a href="<?= site_url('auth') ?>" class="brand-logo">
                <span class="brand-logo-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M8 13.5c1.2 1.5 2.6 2.5 4 2.5s2.8-1 4-2.5"></path>
                        <circle cx="9" cy="9.5" r="0.6" fill="currentColor"></circle>
                        <circle cx="15" cy="9.5" r="0.6" fill="currentColor"></circle>
                    </svg>
                </span>
                <span class="brand-logo-text">
                    <strong>SISTEM ABSENSI</strong>
                    <span>PT Dolphin &amp; Yayasan Rajawali</span>
                </span>
            </a>
        </div>

        <div class="brand-hero">
            <h1>Kelola kehadiran lebih cepat, rapi, dan transparan.</h1>
            <p>Satu platform terpadu untuk pencatatan absensi, izin, jadwal, dan laporan karyawan.</p>

            <div class="brand-features">
                <div class="feature-item">
                    <span class="feature-check">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg>
                    </span>
                    Absensi harian otomatis &amp; akurat
                </div>
                <div class="feature-item">
                    <span class="feature-check">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg>
                    </span>
                    Pengajuan izin &amp; jadwal terpusat
                </div>
                <div class="feature-item">
                    <span class="feature-check">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg>
                    </span>
                    Laporan siap cetak kapan saja
                </div>
            </div>
        </div>

        <div class="brand-footer">
            &copy; <?= date('Y') ?> PT Dolphin &amp; Yayasan Rajawali. All rights reserved.
        </div>
    </section>

    <!-- Login form -->
    <main class="form-panel">
        <span class="deco deco-1" aria-hidden="true"></span>
        <span class="deco deco-2" aria-hidden="true"></span>
        <span class="deco deco-3" aria-hidden="true"></span>

        <div class="form-wrap">

            <div class="form-mobile-brand">
                <span class="brand-logo-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M8 13.5c1.2 1.5 2.6 2.5 4 2.5s2.8-1 4-2.5"></path>
                    </svg>
                </span>
                <div>
                    <strong>SISTEM ABSENSI</strong>
                    <span>PT Dolphin &amp; Yayasan Rajawali</span>
                </div>
            </div>

            <div class="form-head">
                <h2>Selamat datang kembali</h2>
                <p>Masuk ke akun Anda untuk melanjutkan.</p>
            </div>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert-modern" role="alert">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>
                    <span><?= $this->session->flashdata('error') ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('auth/proses') ?>" method="post" autocomplete="on">
                <div class="field">
                    <label for="username">Username</label>
                    <div class="input-group-modern">
                        <span class="field-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input type="text" id="username" name="username" placeholder="Masukkan username" autocomplete="username" required autofocus>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-group-modern">
                        <span class="field-icon">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                        <button type="button" class="toggle-pass" id="togglePass" aria-label="Tampilkan password">
                            <svg id="eyeIcon" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Masuk ke Dashboard
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"></path>
                        <path d="M13 6l6 6-6 6"></path>
                    </svg>
                </button>
            </form>

            <div class="footer-help">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                    <path d="M12 17h.01"></path>
                </svg>
                Mengalami kendala? Hubungi admin instansi Anda.
            </div>

            <div class="form-foot">
                &copy; <?= date('Y') ?> <strong>PT Dolphin &amp; Yayasan Rajawali</strong>
            </div>

        </div>
    </main>

</div>

<script>
    (function () {
        var input = document.getElementById('password');
        var btn = document.getElementById('togglePass');
        var icon = document.getElementById('eyeIcon');

        var eyeOpen = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
        var eyeClosed = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';

        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.innerHTML = show ? eyeClosed : eyeOpen;
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            input.focus();
        });
    })();
</script>

</body>
</html>
