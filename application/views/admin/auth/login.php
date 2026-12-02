<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <title><?= isset($title) ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . ' | ' : '' ?>E-Procurement — RS PT Bakti Timah Pangkal Pinang</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Portal E-Procurement Rumah Sakit PT Bakti Timah Pangkal Pinang (IHC PT Bakti Timah Medika)." name="description" />
        <meta content="IHC PT Bakti Timah Medika" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="<?= base_url('templates/') ?>assets/images/favicon.ico">

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

        <!-- App css -->
        <link href="<?= base_url('templates/') ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('templates/') ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('templates/') ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />

        <style>
            :root {
                --eproc-primary: #348cd4;
                --eproc-primary-hover: #21649b;
                --eproc-corp-blue: #0b4d8c;
                --eproc-primary-deep: #0f3b68;
                --eproc-primary-navy: #092544;
                --eproc-info: #45bbe0;
                --eproc-teal: #02a8b5;
                --eproc-leaf-green: #78c350;
                --eproc-leaf-dark: #5ca336;
                --eproc-dark: #323a46;
                --eproc-muted: #6c757d;
                --eproc-border: #e2e8f0;
                --eproc-surface: #f4f7fb;
            }

            * {
                box-sizing: border-box;
            }

            html, body {
                min-height: 100%;
                margin: 0;
                padding: 0;
                font-family: 'Plus Jakarta Sans', 'Mulish', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                color: var(--eproc-dark);
                background-color: var(--eproc-surface);
                -webkit-font-smoothing: antialiased;
            }

            .login-viewport {
                position: relative;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem 1.25rem;
                overflow-x: hidden;
                background:
                    radial-gradient(circle at 12% 16%, rgba(11, 77, 140, 0.14) 0%, transparent 42%),
                    radial-gradient(circle at 88% 84%, rgba(120, 195, 80, 0.16) 0%, transparent 42%),
                    radial-gradient(circle at 82% 16%, rgba(52, 140, 212, 0.12) 0%, transparent 36%),
                    linear-gradient(135deg, #edf3fa 0%, #f8fbfe 52%, #eef6f1 100%);
            }

            /* Subtle animated background orbs */
            .bg-orb {
                position: fixed;
                border-radius: 50%;
                filter: blur(62px);
                opacity: 0.48;
                pointer-events: none;
                z-index: 0;
                animation: orbFloat 14s ease-in-out infinite alternate;
            }

            .bg-orb-1 {
                width: 340px;
                height: 340px;
                background: rgba(52, 140, 212, 0.22);
                top: -90px;
                left: -80px;
            }

            .bg-orb-2 {
                width: 300px;
                height: 300px;
                background: rgba(120, 195, 80, 0.2);
                bottom: -80px;
                right: -60px;
                animation-delay: -5s;
            }

            @keyframes orbFloat {
                0% { transform: translate(0, 0) scale(1); }
                100% { transform: translate(24px, 18px) scale(1.06); }
            }

            /* Main Elevated Split Card */
            .login-shell {
                position: relative;
                z-index: 1;
                width: 100%;
                max-width: 1040px;
                background: rgba(255, 255, 255, 0.97);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border-radius: 24px;
                border: 1px solid rgba(255, 255, 255, 0.88);
                box-shadow:
                    0 24px 60px rgba(11, 77, 140, 0.12),
                    0 8px 24px rgba(52, 140, 212, 0.08);
                overflow: hidden;
                display: grid;
                grid-template-columns: 1.02fr 1fr;
                opacity: 0;
                transform: translateY(20px);
                animation: cardEnter 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            }

            @keyframes cardEnter {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Left Brand Showcase Panel */
            .login-showcase {
                position: relative;
                padding: 3rem 2.75rem;
                color: #ffffff;
                background: linear-gradient(145deg, var(--eproc-primary-navy) 0%, var(--eproc-corp-blue) 48%, var(--eproc-primary) 100%);
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                overflow: hidden;
            }

            .login-showcase::before {
                content: '';
                position: absolute;
                inset: 0;
                background-image:
                    radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px);
                background-size: 24px 24px;
                opacity: 0.35;
                pointer-events: none;
            }

            .login-showcase::after {
                content: '';
                position: absolute;
                width: 360px;
                height: 360px;
                right: -115px;
                bottom: -115px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(120, 195, 80, 0.38) 0%, rgba(69, 187, 224, 0.14) 55%, transparent 75%);
                pointer-events: none;
            }

            .showcase-content {
                position: relative;
                z-index: 2;
            }

            .showcase-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 6px 14px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.13);
                border: 1px solid rgba(255, 255, 255, 0.22);
                font-size: 0.75rem;
                font-weight: 600;
                letter-spacing: 0.04em;
                text-transform: uppercase;
                color: #e8f5ff;
                margin-bottom: 1.75rem;
                backdrop-filter: blur(6px);
            }

            .showcase-pill-dot {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: var(--eproc-leaf-green);
                box-shadow: 0 0 0 4px rgba(120, 195, 80, 0.28);
            }

            .showcase-title {
                font-size: 1.85rem;
                font-weight: 800;
                line-height: 1.25;
                margin: 0 0 1rem;
                color: #ffffff;
                letter-spacing: -0.02em;
            }

            .showcase-desc {
                font-size: 0.925rem;
                line-height: 1.7;
                color: rgba(235, 244, 255, 0.9);
                margin-bottom: 2rem;
            }

            .showcase-features {
                display: flex;
                flex-direction: column;
                gap: 0.95rem;
                margin: 0;
                padding: 0;
                list-style: none;
            }

            .showcase-feature-item {
                display: flex;
                align-items: flex-start;
                gap: 12px;
                padding: 0.85rem 1rem;
                border-radius: 14px;
                background: rgba(255, 255, 255, 0.09);
                border: 1px solid rgba(255, 255, 255, 0.14);
                transition: transform 0.25s ease, background 0.25s ease;
            }

            .showcase-feature-item:hover {
                transform: translateX(4px);
                background: rgba(255, 255, 255, 0.14);
            }

            .showcase-feature-icon {
                flex-shrink: 0;
                width: 34px;
                height: 34px;
                border-radius: 10px;
                background: rgba(120, 195, 80, 0.22);
                color: #c8f5ad;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .showcase-feature-text strong {
                display: block;
                font-size: 0.85rem;
                font-weight: 700;
                color: #ffffff;
                margin-bottom: 2px;
            }

            .showcase-feature-text span {
                display: block;
                font-size: 0.78rem;
                color: rgba(230, 241, 252, 0.82);
                line-height: 1.45;
            }

            .showcase-footer {
                position: relative;
                z-index: 2;
                margin-top: 2.25rem;
                padding-top: 1.25rem;
                border-top: 1px solid rgba(255, 255, 255, 0.15);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                font-size: 0.78rem;
                color: rgba(226, 239, 252, 0.82);
            }

            /* Right Form Panel */
            .login-panel {
                position: relative;
                padding: 2.75rem 2.75rem 2.25rem;
                display: flex;
                flex-direction: column;
                justify-content: center;
                background: #ffffff;
            }

            .login-panel::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, var(--eproc-corp-blue) 0%, var(--eproc-primary) 55%, var(--eproc-leaf-green) 100%);
            }

            /* Official Single Logo Container */
            .brand-logo-wrap {
                display: flex;
                justify-content: center;
                margin-bottom: 1.35rem;
                opacity: 0;
                transform: translateY(10px);
                animation: fadeSlideUp 0.6s 0.15s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            }

            .brand-logo-card {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 10px 22px;
                border-radius: 16px;
                background: #ffffff;
                border: 1px solid #e6eef5;
                box-shadow: 0 8px 22px rgba(11, 77, 140, 0.06);
                transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            }

            .brand-logo-card:hover {
                transform: translateY(-2px);
                border-color: rgba(120, 195, 80, 0.45);
                box-shadow: 0 10px 26px rgba(11, 77, 140, 0.1);
            }

            .brand-logo-img {
                max-width: 240px;
                max-height: 66px;
                width: auto;
                height: auto;
                object-fit: contain;
                display: block;
            }

            /* Portal Heading */
            .portal-header {
                text-align: center;
                margin-bottom: 1.65rem;
                opacity: 0;
                transform: translateY(10px);
                animation: fadeSlideUp 0.6s 0.25s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            }

            .portal-title {
                font-size: 1.75rem;
                font-weight: 800;
                letter-spacing: -0.025em;
                margin: 0 0 0.35rem;
                background: linear-gradient(135deg, var(--eproc-corp-blue) 0%, var(--eproc-primary) 68%, var(--eproc-leaf-dark) 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .portal-subtitle {
                font-size: 0.92rem;
                font-weight: 700;
                color: var(--eproc-dark);
                letter-spacing: 0.01em;
                margin: 0 0 0.25rem;
            }

            .portal-org-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 3px 10px;
                border-radius: 999px;
                background: rgba(120, 195, 80, 0.12);
                color: #467f28;
                font-size: 0.74rem;
                font-weight: 700;
                letter-spacing: 0.02em;
                margin-bottom: 0.55rem;
            }

            .portal-caption {
                font-size: 0.8125rem;
                color: var(--eproc-muted);
                margin: 0;
            }

            @keyframes fadeSlideUp {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Alert Message Styling */
            #infoMessage:not(:empty) {
                margin-bottom: 1.15rem;
                animation: fadeSlideUp 0.4s ease forwards;
            }

            #infoMessage .alert {
                border: none;
                border-radius: 12px;
                padding: 0.78rem 1rem;
                font-size: 0.83rem;
                font-weight: 600;
                margin-bottom: 0;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            }

            #infoMessage .alert-danger {
                background-color: #fff2f0;
                color: #cf3413;
                border-left: 4px solid #f7531f;
            }

            #infoMessage .alert-success {
                background-color: #f1faec;
                color: #3d7d1f;
                border-left: 4px solid #78c350;
            }

            /* Form Controls */
            .login-form-wrap {
                opacity: 0;
                transform: translateY(10px);
                animation: fadeSlideUp 0.6s 0.35s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            }

            .form-group-modern {
                margin-bottom: 1.2rem;
            }

            .form-label-modern {
                display: block;
                font-size: 0.8125rem;
                font-weight: 700;
                color: #3b4656;
                margin-bottom: 0.45rem;
            }

            .input-shell {
                position: relative;
                display: flex;
                align-items: center;
                border-radius: 12px;
                background: #f8fafd;
                border: 1.5px solid var(--eproc-border);
                transition: border-color 0.22s ease, background-color 0.22s ease, box-shadow 0.22s ease, transform 0.18s ease;
            }

            .input-shell:hover {
                border-color: #cbd8e6;
                background: #ffffff;
            }

            .input-shell.is-focused {
                background: #ffffff;
                border-color: var(--eproc-primary);
                box-shadow: 0 0 0 4px rgba(52, 140, 212, 0.14);
            }

            .input-icon-left {
                position: absolute;
                left: 14px;
                color: #8b98a9;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                pointer-events: none;
                transition: color 0.22s ease;
            }

            .input-shell.is-focused .input-icon-left {
                color: var(--eproc-corp-blue);
            }

            .form-control-modern {
                width: 100%;
                height: 48px;
                padding: 0.65rem 1rem 0.65rem 2.75rem;
                font-size: 0.9rem;
                font-weight: 500;
                color: var(--eproc-dark);
                background: transparent;
                border: none;
                outline: none;
                border-radius: 12px;
            }

            .form-control-modern--password {
                padding-right: 3rem;
            }

            .form-control-modern::placeholder {
                color: #9aa7b8;
                font-weight: 400;
            }

            .btn-toggle-password {
                position: absolute;
                right: 10px;
                width: 34px;
                height: 34px;
                border: none;
                border-radius: 8px;
                background: transparent;
                color: #7e8c9f;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: color 0.2s ease, background-color 0.2s ease;
            }

            .btn-toggle-password:hover {
                color: var(--eproc-corp-blue);
                background-color: rgba(52, 140, 212, 0.1);
            }

            .btn-toggle-password:focus {
                outline: none;
                box-shadow: 0 0 0 3px rgba(52, 140, 212, 0.18);
            }

            .field-error-msg small {
                display: block;
                margin-top: 0.35rem;
                padding-left: 0.25rem !important;
                font-size: 0.78rem;
                font-weight: 600;
            }

            /* Remember Row */
            .form-meta-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 1.4rem;
            }

            .remember-check {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                cursor: pointer;
                font-size: 0.82rem;
                font-weight: 500;
                color: var(--eproc-muted);
                user-select: none;
            }

            .remember-check input[type="checkbox"] {
                width: 16px;
                height: 16px;
                accent-color: var(--eproc-corp-blue);
                cursor: pointer;
            }

            .security-note {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                font-size: 0.76rem;
                font-weight: 600;
                color: #4f6b56;
            }

            .security-note svg {
                color: var(--eproc-leaf-dark);
            }

            /* Submit Button with Hover & Loading State */
            .btn-login-modern {
                position: relative;
                width: 100%;
                height: 50px;
                border: none;
                border-radius: 12px;
                background: linear-gradient(135deg, var(--eproc-corp-blue) 0%, var(--eproc-primary) 100%);
                color: #ffffff;
                font-size: 0.95rem;
                font-weight: 700;
                letter-spacing: 0.02em;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                cursor: pointer;
                box-shadow: 0 10px 24px rgba(11, 77, 140, 0.24);
                transition: transform 0.2s ease, box-shadow 0.22s ease, background 0.25s ease, opacity 0.2s ease;
            }

            .btn-login-modern:hover:not(:disabled) {
                transform: translateY(-2px);
                background: linear-gradient(135deg, #093e72 0%, var(--eproc-primary-hover) 100%);
                box-shadow: 0 14px 28px rgba(11, 77, 140, 0.32);
            }

            .btn-login-modern:active:not(:disabled) {
                transform: translateY(0);
                box-shadow: 0 6px 14px rgba(11, 77, 140, 0.24);
            }

            .btn-login-modern:disabled,
            .btn-login-modern.is-loading {
                cursor: wait;
                opacity: 0.9;
                transform: none;
            }

            .btn-spinner {
                display: none;
                width: 18px;
                height: 18px;
                border: 2.5px solid rgba(255, 255, 255, 0.35);
                border-top-color: #ffffff;
                border-radius: 50%;
                animation: spinLoader 0.75s linear infinite;
            }

            .btn-login-modern.is-loading .btn-spinner {
                display: inline-block;
            }

            .btn-login-modern.is-loading .btn-arrow {
                display: none;
            }

            @keyframes spinLoader {
                to { transform: rotate(360deg); }
            }

            .panel-footer-note {
                margin-top: 1.6rem;
                padding-top: 1.15rem;
                border-top: 1px solid #edf2f7;
                text-align: center;
                font-size: 0.76rem;
                color: #8290a2;
                line-height: 1.5;
            }

            /* Responsive Layout */
            @media (max-width: 991.98px) {
                .login-shell {
                    max-width: 520px;
                    grid-template-columns: 1fr;
                }

                .login-showcase {
                    padding: 1.85rem 1.75rem;
                }

                .showcase-features,
                .showcase-footer {
                    display: none;
                }

                .showcase-pill {
                    margin-bottom: 0.9rem;
                }

                .showcase-title {
                    font-size: 1.35rem;
                    margin-bottom: 0.45rem;
                }

                .showcase-desc {
                    font-size: 0.84rem;
                    margin-bottom: 0;
                }

                .login-panel {
                    padding: 2rem 1.75rem 1.75rem;
                }
            }

            @media (max-width: 575.98px) {
                .login-viewport {
                    padding: 1rem 0.75rem;
                }

                .login-shell {
                    border-radius: 18px;
                }

                .login-panel {
                    padding: 1.6rem 1.25rem 1.4rem;
                }

                .brand-logo-img {
                    max-width: 195px;
                    max-height: 54px;
                }

                .portal-title {
                    font-size: 1.5rem;
                }

                .portal-subtitle {
                    font-size: 0.84rem;
                }
            }
        </style>
    </head>

    <body>
        <?php
            // Prioritaskan logo-btm.avif (dan ekstensi umum lainnya) di assets/img/,
            // lalu fallback ke logo resmi IHC PT Bakti Timah Medika di templates/assets/images/
            $btm_logo_candidates = [
                'assets/img/logo-btm.avif',
                'assets/img/logo-btm.webp',
                'assets/img/logo-btm.png',
                'assets/img/logo-btm.svg',
                'assets/img/logo-btm.jpg',
                'assets/img/logo-btm.jpeg',
                'templates/assets/images/logo_kepegawaian.jpeg',
            ];

            $btm_logo_url = base_url('templates/assets/images/logo_kepegawaian.jpeg');
            foreach ($btm_logo_candidates as $candidate) {
                if (defined('FCPATH') && file_exists(FCPATH . $candidate)) {
                    $btm_logo_url = base_url($candidate);
                    break;
                }
            }
        ?>

        <div class="login-viewport">
            <div class="bg-orb bg-orb-1"></div>
            <div class="bg-orb bg-orb-2"></div>

            <main class="login-shell">
                <!-- Panel Kiri: Identitas & Nilai Sistem -->
                <section class="login-showcase" aria-label="Informasi Portal E-Procurement">
                    <div class="showcase-content">
                        <div class="showcase-pill">
                            <span class="showcase-pill-dot"></span>
                            <span>Sistem Pengadaan Elektronik</span>
                        </div>

                        <h2 class="showcase-title">Pengadaan Modern, Transparan &amp; Terintegrasi</h2>
                        <p class="showcase-desc">
                            Portal resmi <strong>E-Procurement</strong> Rumah Sakit PT Bakti Timah Pangkal Pinang
                            (<strong>IHC PT Bakti Timah Medika</strong>) untuk mendukung pengelolaan pengadaan barang
                            dan jasa secara cepat, akuntabel, dan terukur.
                        </p>

                        <ul class="showcase-features">
                            <li class="showcase-feature-item">
                                <span class="showcase-feature-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                </span>
                                <div class="showcase-feature-text">
                                    <strong>Tata Kelola &amp; Audit Trail</strong>
                                    <span>Persetujuan berjenjang dan dokumentasi pengadaan yang terjaga.</span>
                                </div>
                            </li>
                            <li class="showcase-feature-item">
                                <span class="showcase-feature-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                </span>
                                <div class="showcase-feature-text">
                                    <strong>Tender, Evaluasi &amp; Negosiasi</strong>
                                    <span>Pengajuan penawaran vendor, penilaian skor, dan negosiasi terpadu.</span>
                                </div>
                            </li>
                            <li class="showcase-feature-item">
                                <span class="showcase-feature-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                </span>
                                <div class="showcase-feature-text">
                                    <strong>Monitoring PO &amp; Pengiriman</strong>
                                    <span>Pelacakan Purchase Order, pengiriman, serta BAST &amp; NPP digital.</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="showcase-footer">
                        <span>RS PT Bakti Timah Pangkal Pinang</span>
                        <span>IHC PT Bakti Timah Medika</span>
                    </div>
                </section>

                <!-- Panel Kanan: Form Login -->
                <section class="login-panel" aria-label="Form Masuk Portal">
                    <!-- Logo Resmi Tunggal IHC PT Bakti Timah Medika -->
                    <div class="brand-logo-wrap">
                        <div class="brand-logo-card">
                            <img
                                src="<?= $btm_logo_url ?>"
                                alt="Logo IHC PT Bakti Timah Medika"
                                class="brand-logo-img"
                            >
                        </div>
                    </div>

                    <!-- Judul & Subjudul Portal -->
                    <header class="portal-header">
                        <h1 class="portal-title">E-Procurement</h1>
                        <p class="portal-subtitle">RS PT Bakti Timah Pangkal Pinang</p>
                        <div class="portal-org-badge">IHC PT Bakti Timah Medika</div>
                        <p class="portal-caption">Silakan masuk menggunakan akun terdaftar Anda</p>
                    </header>

                    <!-- Pesan Session/Validasi Backend -->
                    <div id="infoMessage"><?php echo $this->session->userdata('message') <> '' ? $this->session->userdata('message') : ''; ?></div>

                    <!-- Form Login (Atribut backend dipertahankan 100%) -->
                    <div class="login-form-wrap">
                        <form class="user" id="loginForm" method="post" action="<?= base_url('auth'); ?>">

                            <div class="form-group-modern">
                                <label class="form-label-modern" for="email">Alamat Email</label>
                                <div class="input-shell" id="emailShell">
                                    <span class="input-icon-left" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                    </span>
                                    <input
                                        class="form-control-modern"
                                        type="email"
                                        id="email"
                                        name="email"
                                        placeholder="nama@baktitimah.co.id"
                                        value="<?= set_value('email'); ?>"
                                        autocomplete="email"
                                        required
                                    >
                                </div>
                                <div class="field-error-msg">
                                    <?= form_error('email', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                            </div>

                            <div class="form-group-modern">
                                <label class="form-label-modern" for="password">Kata Sandi</label>
                                <div class="input-shell" id="passwordShell">
                                    <span class="input-icon-left" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    </span>
                                    <input
                                        class="form-control-modern form-control-modern--password"
                                        type="password"
                                        required
                                        id="password"
                                        name="password"
                                        placeholder="Masukkan kata sandi Anda"
                                        autocomplete="current-password"
                                    >
                                    <button
                                        type="button"
                                        class="btn-toggle-password"
                                        id="togglePassword"
                                        aria-label="Lihat kata sandi"
                                        aria-pressed="false"
                                        title="Tampilkan / Sembunyikan Kata Sandi"
                                    >
                                        <svg id="iconEyeOpen" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <svg id="iconEyeClosed" style="display: none;" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="form-meta-row">
                                <label class="remember-check" for="checkbox-signin">
                                    <input type="checkbox" id="checkbox-signin" name="remember" checked>
                                    <span>Ingat sesi saya</span>
                                </label>
                                <span class="security-note">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    Akses Terenkripsi
                                </span>
                            </div>

                            <button class="btn-login-modern" id="btnSubmitLogin" type="submit">
                                <span class="btn-spinner" aria-hidden="true"></span>
                                <span class="btn-label" id="btnSubmitLabel">Masuk ke Portal</span>
                                <svg class="btn-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </button>

                        </form>
                    </div>

                    <footer class="panel-footer-note">
                        &copy; <?= date('Y') ?> E-Procurement RS PT Bakti Timah Pangkal Pinang &bull; IHC PT Bakti Timah Medika
                    </footer>
                </section>
            </main>
        </div>

        <!-- Vendor js -->
        <script src="<?= base_url('templates/') ?>assets/js/vendor.min.js"></script>

        <script>
            (function () {
                // 1. Efek fokus interaktif pada wrapper input
                var inputs = document.querySelectorAll('.form-control-modern');
                inputs.forEach(function (input) {
                    var shell = input.closest('.input-shell');
                    if (!shell) return;

                    input.addEventListener('focus', function () {
                        shell.classList.add('is-focused');
                    });

                    input.addEventListener('blur', function () {
                        shell.classList.remove('is-focused');
                    });
                });

                // 2. Toggle lihat / sembunyikan password
                var toggleBtn = document.getElementById('togglePassword');
                var passwordInput = document.getElementById('password');
                var iconOpen = document.getElementById('iconEyeOpen');
                var iconClosed = document.getElementById('iconEyeClosed');

                if (toggleBtn && passwordInput) {
                    toggleBtn.addEventListener('click', function () {
                        var isHidden = passwordInput.getAttribute('type') === 'password';
                        passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
                        toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                        toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Lihat kata sandi');

                        if (iconOpen && iconClosed) {
                            iconOpen.style.display = isHidden ? 'none' : 'block';
                            iconClosed.style.display = isHidden ? 'block' : 'none';
                        }
                    });
                }

                // 3. Loading state saat form Login disubmit
                var loginForm = document.getElementById('loginForm');
                var submitBtn = document.getElementById('btnSubmitLogin');
                var submitLabel = document.getElementById('btnSubmitLabel');

                if (loginForm && submitBtn) {
                    loginForm.addEventListener('submit', function (e) {
                        if (typeof loginForm.checkValidity === 'function' && !loginForm.checkValidity()) {
                            return;
                        }
                        if (submitBtn.classList.contains('is-loading')) {
                            e.preventDefault();
                            return;
                        }
                        submitBtn.classList.add('is-loading');
                        submitBtn.setAttribute('disabled', 'disabled');
                        if (submitLabel) {
                            submitLabel.textContent = 'Memproses...';
                        }
                    });
                }
            })();
        </script>
    </body>
</html>
