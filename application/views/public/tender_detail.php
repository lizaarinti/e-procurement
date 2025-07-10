<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= base_url('templates/') ?>assets/images/favicon.ico">

    <!-- App css -->
    <link href="<?= base_url('templates/') ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('templates/') ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('templates/') ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />
    
    <!-- FontAwesome for modern icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #3b82f6;
            --primary-dark: #1e40af;
            --secondary-color: #64748b;
            --accent-color: #f59e0b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1e293b;
            --light-color: #f8fafc;
            --border-radius: 12px;
            --box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --box-shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            background-color: #ffffff;
        }

        /* Modern Navbar */
        .navbar-modern {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand-modern {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-link-modern {
            font-weight: 500;
            color: var(--secondary-color) !important;
            padding: 0.75rem 1.25rem !important;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin: 0 0.25rem;
        }

        .nav-link-modern:hover {
            color: var(--primary-color) !important;
            background-color: rgba(59, 130, 246, 0.1);
        }

        /* Modern Hero Section */
        .detail-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 3rem 0;
            position: relative;
            overflow: hidden;
        }

        .detail-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="white" opacity="0.1"/><circle cx="80" cy="80" r="1" fill="white" opacity="0.1"/><circle cx="40" cy="60" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            color: white;
        }

        .tender-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .meta-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            color: white;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Modern Cards */
        .card-modern {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            border: 1px solid #f1f5f9;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .card-modern:hover {
            box-shadow: var(--box-shadow-lg);
            transform: translateY(-1px);
            transition: all 0.3s ease;
        }

        .card-header-modern {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
            color: white !important;
            padding: 1.5rem 2rem;
            border: none;
        }

        .card-header-modern h5 {
            margin: 0 !important;
            font-weight: 600 !important;
            display: flex !important;
            align-items: center !important;
            gap: 0.5rem !important;
            color: white !important;
        }

        .card-header-modern h5 i {
            color: white !important;
        }

        .card-header-modern * {
            color: white !important;
        }

        .card-body-modern {
            padding: 2rem;
        }

        /* Countdown Timer */
        .countdown-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow-lg);
            margin-bottom: 2rem;
        }

        .countdown-header {
            padding: 1.5rem 2rem;
            text-align: center;
            color: white;
        }

        .countdown-status {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.75rem;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .countdown-item {
            text-align: center;
            padding: 1rem 0.5rem;
            background: white;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 1px solid rgba(59, 130, 246, 0.1);
            position: relative;
            overflow: hidden;
        }

        .countdown-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        }

        .countdown-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15);
            border-color: var(--primary-color);
        }

        .countdown-number {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary-color);
            display: block;
            line-height: 1;
            font-family: 'Courier New', monospace;
        }

        .countdown-label {
            font-size: 0.7rem;
            color: var(--secondary-color);
            text-transform: uppercase;
            font-weight: 600;
            margin-top: 0.5rem;
            letter-spacing: 0.5px;
        }

        .countdown-expired-content {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1rem;
        }

        .deadline-info {
            text-align: center;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.95);
            color: var(--dark-color);
            font-size: 0.875rem;
            font-weight: 500;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }

        /* Status Classes */
        .countdown-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .countdown-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            animation: pulse-urgent 2s infinite;
        }

        .countdown-expired {
            background: linear-gradient(135deg, #6b7280 0%, #374151 100%);
        }

        @keyframes pulse-urgent {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
            50% { box-shadow: 0 0 0 15px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        /* Badges */
        .badge-modern {
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .badge-primary-modern {
            background: rgba(59, 130, 246, 0.1);
            color: var(--primary-color);
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .badge-success-modern {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .badge-warning-modern {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .badge-danger-modern {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        /* Buttons */
        .btn-modern {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-modern {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary-modern:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            color: white;
        }

        .btn-success-modern {
            background: var(--success-color);
            color: white;
        }

        .btn-success-modern:hover {
            background: #059669;
            transform: translateY(-1px);
            color: white;
        }

        .btn-outline-modern {
            background: transparent;
            border: 2px solid #e2e8f0;
            color: var(--secondary-color);
        }

        .btn-outline-modern:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background: rgba(59, 130, 246, 0.05);
        }

        /* Document Items */
        .document-item {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .document-item:hover {
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
        }

        .document-icon {
            width: 48px;
            height: 48px;
            background: rgba(239, 68, 68, 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc2626;
            font-size: 1.5rem;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-item {
            background: white !important;
            padding: 1.5rem !important;
            border-radius: 8px !important;
            border-left: 4px solid var(--primary-color) !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05) !important;
            border: 1px solid #e2e8f0 !important;
            border-left: 4px solid var(--primary-color) !important;
        }

        .info-label {
            font-size: 0.875rem !important;
            color: #64748b !important;
            font-weight: 600 !important;
            margin-bottom: 0.75rem !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }

        .info-value {
            font-weight: 700 !important;
            color: #1e293b !important;
            font-size: 1rem !important;
            line-height: 1.4 !important;
        }

        .info-value.text-danger {
            color: #dc2626 !important;
            font-weight: 700 !important;
        }

        .info-value.text-success {
            color: #059669 !important;
            font-weight: 700 !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .countdown-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.5rem;
                padding: 1rem;
            }
            
            .countdown-item {
                padding: 0.75rem 0.25rem;
            }
            
            .countdown-number {
                font-size: 1.5rem;
            }
            
            .countdown-label {
                font-size: 0.65rem;
            }
            
            .tender-meta {
                flex-direction: column;
            }
            
            .countdown-status {
                font-size: 1rem;
            }
            
            .countdown-header {
                padding: 1rem 1.5rem;
            }
        }

        /* Print Styles */
        @media print {
            .navbar-modern, .btn, .countdown-card { display: none !important; }
            .card-modern { border: 1px solid #000 !important; page-break-inside: avoid; }
            .detail-hero { background: #f8f9fa !important; color: #000 !important; }
            body { font-size: 12px; }
        }
    </style>
</head>
<body>
    <!-- Modern Navigation -->
    <nav class="navbar navbar-expand-lg navbar-modern fixed-top">
        <div class="container">
            <a class="navbar-brand navbar-brand-modern" href="<?= base_url('tender') ?>">
                <i class="fas fa-clipboard-list"></i>
                Portal Tender Publik
            </a>
            
            <div class="navbar-nav ml-auto">
                <a class="nav-link nav-link-modern" href="<?= base_url('tender') ?>">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </nav>

    <!-- Detail Hero Section -->
    <section class="detail-hero" style="margin-top: 80px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <div class="tender-meta">
                            <div class="meta-item">
                                <i class="fas fa-hashtag"></i>
                                <?= $tender->tender_number ?>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-tag"></i>
                                <?= ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan)) ?>
                            </div>
                            <?php if ($tender->status == 'published'): ?>
                                <div class="meta-item">
                                    <i class="fas fa-megaphone"></i>
                                    Dipublikasi
                                </div>
                            <?php elseif ($tender->status == 'submission_open'): ?>
                                <div class="meta-item">
                                    <i class="fas fa-door-open"></i>
                                    Buka Penawaran
                                </div>
                            <?php endif; ?>
                        </div>
                        <h1 class="hero-title"><?= htmlspecialchars($tender->title) ?></h1>
                        <?php if ($tender->description): ?>
                            <p class="hero-subtitle"><?= substr(htmlspecialchars($tender->description), 0, 150) ?>...</p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <?php
                    // Initialize default values
                    $countdown_class = 'countdown-card';
                    $status_text = 'Masih Tersedia';
                    $status_icon = 'fas fa-check-circle';
                    $remaining = 0;
                    $days = 0;
                    $hours = 0;
                    $minutes = 0;
                    $seconds = 0;
                    $show_countdown = false;
                    
                    if ($tender->submission_deadline) {
                        $deadline = strtotime($tender->submission_deadline);
                        $now = time();
                        $remaining = $deadline - $now;
                        
                        if ($remaining < 0) {
                            $countdown_class = 'countdown-card countdown-expired';
                            $status_text = 'Tender Ditutup';
                            $status_icon = 'fas fa-times-circle';
                            $show_countdown = false;
                        } elseif ($remaining < 86400) { // < 1 day
                            $countdown_class = 'countdown-card countdown-danger';
                            $status_text = 'Segera Ditutup';
                            $status_icon = 'fas fa-clock';
                            $show_countdown = true;
                        } elseif ($remaining < 259200) { // < 3 days
                            $countdown_class = 'countdown-card countdown-warning';
                            $status_text = 'Mendesak';
                            $status_icon = 'fas fa-exclamation-triangle';
                            $show_countdown = true;
                        } else {
                            $countdown_class = 'countdown-card';
                            $status_text = 'Masih Tersedia';
                            $status_icon = 'fas fa-check-circle';
                            $show_countdown = true;
                        }
                        
                        if ($remaining > 0) {
                            $days = floor($remaining / 86400);
                            $hours = floor(($remaining % 86400) / 3600);
                            $minutes = floor(($remaining % 3600) / 60);
                            $seconds = $remaining % 60;
                        }
                    }
                    ?>
                    
                    <div class="<?= $countdown_class ?>">
                        <div class="countdown-header">
                            <div class="countdown-status">
                                <i class="<?= $status_icon ?> mr-2"></i>
                                <?= $status_text ?>
                            </div>
                        </div>
                        
                        <?php if ($show_countdown): ?>
                            <div class="countdown-grid">
                                <div class="countdown-item">
                                    <span class="countdown-number" id="days"><?= str_pad($days, 2, '0', STR_PAD_LEFT) ?></span>
                                    <span class="countdown-label">Hari</span>
                                </div>
                                <div class="countdown-item">
                                    <span class="countdown-number" id="hours"><?= str_pad($hours, 2, '0', STR_PAD_LEFT) ?></span>
                                    <span class="countdown-label">Jam</span>
                                </div>
                                <div class="countdown-item">
                                    <span class="countdown-number" id="minutes"><?= str_pad($minutes, 2, '0', STR_PAD_LEFT) ?></span>
                                    <span class="countdown-label">Menit</span>
                                </div>
                                <div class="countdown-item">
                                    <span class="countdown-number" id="seconds"><?= str_pad($seconds, 2, '0', STR_PAD_LEFT) ?></span>
                                    <span class="countdown-label">Detik</span>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="countdown-expired-content">
                                <div class="text-center py-4">
                                    <i class="fas fa-ban fa-3x text-white mb-3" style="opacity: 0.7;"></i>
                                    <h5 class="text-white mb-2">Deadline Berakhir</h5>
                                    <p class="text-white mb-0" style="opacity: 0.9;">Tender telah ditutup</p>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($tender->submission_deadline): ?>
                            <div class="deadline-info">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                <strong>Deadline:</strong> <?= date('d/m/Y H:i', strtotime($tender->submission_deadline)) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Left Column - Tender Details -->
                <div class="col-lg-8">
                    <!-- Basic Information -->
                    <div class="card-modern">
                        <div class="card-header-modern">
                            <h5><i class="fas fa-info-circle"></i> Informasi Tender</h5>
                        </div>
                        <div class="card-body-modern">
                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="info-label">Nomor Tender</div>
                                    <div class="info-value"><?= $tender->tender_number ?></div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Status</div>
                                    <div class="info-value">
                                        <?php if ($tender->status == 'published'): ?>
                                            <span class="badge-modern badge-primary-modern">
                                                <i class="fas fa-megaphone"></i> Dipublikasi
                                            </span>
                                        <?php elseif ($tender->status == 'submission_open'): ?>
                                            <span class="badge-modern badge-success-modern">
                                                <i class="fas fa-door-open"></i> Buka Penawaran
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Tanggal Publikasi</div>
                                    <div class="info-value"><?= $tender->publish_date ? date('d/m/Y H:i', strtotime($tender->publish_date)) : '-' ?></div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Deadline Penawaran</div>
                                    <div class="info-value text-danger"><?= $tender->submission_deadline ? date('d/m/Y H:i', strtotime($tender->submission_deadline)) : '-' ?></div>
                                </div>
                                <?php if ($tender->estimated_budget > 0): ?>
                                    <div class="info-item">
                                        <div class="info-label">Estimasi Budget</div>
                                        <div class="info-value text-success">Rp <?= number_format($tender->estimated_budget, 0, ',', '.') ?></div>
                                    </div>
                                <?php endif; ?>
                                <?php if ($tender->pr_number): ?>
                                    <div class="info-item">
                                        <div class="info-label">Nomor PR</div>
                                        <div class="info-value"><?= $tender->pr_number ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <?php if ($tender->description): ?>
                        <div class="card-modern">
                            <div class="card-header-modern">
                                <h5><i class="fas fa-file-alt"></i> Deskripsi Tender</h5>
                            </div>
                            <div class="card-body-modern">
                                <div class="text-justify">
                                    <?= nl2br(htmlspecialchars($tender->description)) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Specifications -->
                    <?php if ($tender->specifications): ?>
                        <div class="card-modern">
                            <div class="card-header-modern">
                                <h5><i class="fas fa-list-ul"></i> Spesifikasi Teknis</h5>
                            </div>
                            <div class="card-body-modern">
                                <div class="text-justify">
                                    <?= nl2br(htmlspecialchars($tender->specifications)) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Terms & Conditions -->
                    <?php if ($tender->terms_conditions): ?>
                        <div class="card-modern">
                            <div class="card-header-modern">
                                <h5><i class="fas fa-gavel"></i> Syarat & Ketentuan</h5>
                            </div>
                            <div class="card-body-modern">
                                <div class="text-justify">
                                    <?= nl2br(htmlspecialchars($tender->terms_conditions)) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Documents -->
                    <?php if (!empty($documents)): ?>
                        <div class="card-modern">
                            <div class="card-header-modern">
                                <h5><i class="fas fa-download"></i> Dokumen Tender</h5>
                            </div>
                            <div class="card-body-modern">
                                <?php foreach ($documents as $doc): ?>
                                    <div class="document-item">
                                        <div class="d-flex align-items-center">
                                            <div class="document-icon mr-3">
                                                <i class="fas fa-file-pdf"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1"><?= htmlspecialchars($doc->document_name) ?></h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar mr-1"></i>
                                                    <?= date('d/m/Y H:i', strtotime($doc->upload_date)) ?>
                                                    <span class="mx-2">|</span>
                                                    <i class="fas fa-hdd mr-1"></i>
                                                    <?= number_format($doc->file_size / 1024, 0) ?> KB
                                                </small>
                                            </div>
                                            <a href="<?= base_url('public_tender/download_document/' . $doc->id_document) ?>"
                                               class="btn btn-outline-modern btn-sm ml-3">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <div class="mt-4">
                                    <a href="<?= base_url('public_tender/download_documents/' . $tender->id_tender) ?>"
                                       class="btn btn-success-modern">
                                        <i class="fas fa-download"></i> Download Semua Dokumen
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right Column - Actions & Info -->
                <div class="col-lg-4">
                    <!-- Action Panel -->
                    <div class="card-modern">
                        <div class="card-header-modern">
                            <h5><i class="fas fa-cogs"></i> Aksi</h5>
                        </div>
                        <div class="card-body-modern">
                            <?php if ($is_vendor_logged_in): ?>
                                <?php if ($vendor_can_submit && $tender->status == 'submission_open' && $remaining_time > 0): ?>
                                    <a href="<?= base_url('vendors/submit_quotation/' . $tender->id_tender) ?>"
                                       class="btn btn-primary-modern btn-block btn-lg mb-3">
                                        <i class="fas fa-paper-plane"></i> Submit Penawaran
                                    </a>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <?php if (!$vendor_can_submit): ?>
                                            Kategori bisnis Anda tidak sesuai dengan tender ini.
                                        <?php elseif ($tender->status != 'submission_open'): ?>
                                            Tender belum dibuka untuk penawaran.
                                        <?php else: ?>
                                            Deadline penawaran telah berakhir.
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="alert alert-info mb-3">
                                    <i class="fas fa-info-circle"></i>
                                    Untuk submit penawaran, Anda harus login sebagai vendor terverifikasi.
                                </div>
                                <a href="<?= base_url('auth') ?>" class="btn btn-primary-modern btn-block mb-2">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                                <a href="<?= base_url('vendors/register') ?>" class="btn btn-outline-modern btn-block mb-3">
                                    <i class="fas fa-user-plus"></i> Daftar Sebagai Vendor
                                </a>
                            <?php endif; ?>

                            <hr>

                            <!-- Additional Actions -->
                            <?php if (!empty($documents)): ?>
                                <a href="<?= base_url('public_tender/download_documents/' . $tender->id_tender) ?>"
                                   class="btn btn-success-modern btn-block mb-2">
                                    <i class="fas fa-download"></i> Download Dokumen
                                </a>
                            <?php endif; ?>

                            <a href="javascript:window.print()" class="btn btn-outline-modern btn-block mb-2">
                                <i class="fas fa-print"></i> Print Detail
                            </a>

                            <button type="button" class="btn btn-outline-modern btn-block" onclick="shareThis()">
                                <i class="fas fa-share-alt"></i> Share Tender
                            </button>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="card-modern">
                        <div class="card-header-modern">
                            <h5><i class="fas fa-info"></i> Informasi Tambahan</h5>
                        </div>
                        <div class="card-body-modern">
                            <?php if ($tender->delivery_date): ?>
                                <div class="info-item mb-3">
                                    <div class="info-label">Tanggal Pengiriman</div>
                                    <div class="info-value"><?= date('d/m/Y', strtotime($tender->delivery_date)) ?></div>
                                </div>
                            <?php endif; ?>

                            <?php if ($tender->evaluation_deadline): ?>
                                <div class="info-item mb-3">
                                    <div class="info-label">Deadline Evaluasi</div>
                                    <div class="info-value"><?= date('d/m/Y H:i', strtotime($tender->evaluation_deadline)) ?></div>
                                </div>
                            <?php endif; ?>

                            <div class="info-item mb-3">
                                <div class="info-label">Dipublikasi oleh</div>
                                <div class="info-value"><?= $tender->created_by_name ?: 'Admin' ?></div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Terakhir diupdate</div>
                                <div class="info-value"><?= date('d/m/Y H:i', strtotime($tender->updated_at ?: $tender->created_at)) ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="card-modern">
                        <div class="card-header-modern">
                            <h5><i class="fas fa-phone"></i> Kontak & Bantuan</h5>
                        </div>
                        <div class="card-body-modern">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-envelope text-primary mr-3"></i>
                                <a href="mailto:procurement@company.com" class="text-decoration-none">procurement@company.com</a>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-phone text-success mr-3"></i>
                                <a href="tel:+6221xxxxxxx" class="text-decoration-none">+62-21-XXXXXXX</a>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-clock text-info mr-3"></i>
                                <span>Jam Kerja: 08:00 - 17:00 WIB</span>
                            </div>

                            <hr>

                            <small class="text-muted">
                                <i class="fas fa-info-circle mr-1"></i>
                                Untuk pertanyaan teknis mengenai tender ini, silahkan hubungi tim procurement.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="<?= base_url('templates/') ?>assets/js/jquery.min.js"></script>
    <script src="<?= base_url('templates/') ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('templates/') ?>assets/js/app.min.js"></script>

    <script>
        // Enhanced countdown timer
        function updateCountdown() {
            <?php if ($tender->submission_deadline && $show_countdown): ?>
                var deadline = new Date('<?= date('c', strtotime($tender->submission_deadline)) ?>').getTime();
                var now = new Date().getTime();
                var remaining = deadline - now;

                if (remaining > 0) {
                    var days = Math.floor(remaining / (1000 * 60 * 60 * 24));
                    var hours = Math.floor((remaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));
                    var seconds = Math.floor((remaining % (1000 * 60)) / 1000);

                    // Update countdown numbers with proper padding
                    var daysEl = document.getElementById('days');
                    var hoursEl = document.getElementById('hours');
                    var minutesEl = document.getElementById('minutes');
                    var secondsEl = document.getElementById('seconds');
                    
                    if (daysEl) daysEl.textContent = days.toString().padStart(2, '0');
                    if (hoursEl) hoursEl.textContent = hours.toString().padStart(2, '0');
                    if (minutesEl) minutesEl.textContent = minutes.toString().padStart(2, '0');
                    if (secondsEl) secondsEl.textContent = seconds.toString().padStart(2, '0');

                    // Update styling based on remaining time
                    var countdownCard = document.querySelector('.countdown-card');
                    if (countdownCard) {
                        if (remaining < 86400000) { // < 1 day
                            countdownCard.className = 'countdown-card countdown-danger';
                        } else if (remaining < 259200000) { // < 3 days
                            countdownCard.className = 'countdown-card countdown-warning';
                        } else {
                            countdownCard.className = 'countdown-card';
                        }
                    }
                } else {
                    // Deadline expired - reload page to show expired state
                    window.location.reload();
                }
            <?php endif; ?>
        }

        // Update every second
        <?php if ($tender->submission_deadline && $show_countdown): ?>
            var countdownInterval = setInterval(updateCountdown, 1000);
            updateCountdown();
        <?php endif; ?>

        // Share function
        function shareThis() {
            if (navigator.share) {
                navigator.share({
                    title: '<?= addslashes($tender->title) ?>',
                    text: 'Tender: <?= addslashes($tender->tender_number) ?> - <?= addslashes($tender->title) ?>',
                    url: window.location.href
                });
            } else {
                // Fallback - copy to clipboard
                navigator.clipboard.writeText(window.location.href).then(function() {
                    alert('Link tender telah disalin ke clipboard!');
                }, function() {
                    // Fallback for older browsers
                    var tempInput = document.createElement('input');
                    tempInput.value = window.location.href;
                    document.body.appendChild(tempInput);
                    tempInput.select();
                    document.execCommand('copy');
                    document.body.removeChild(tempInput);
                    alert('Link tender telah disalin ke clipboard!');
                });
            }
        }

        // Smooth scrolling for internal links
        document.addEventListener('DOMContentLoaded', function() {
            // Add any initialization code here
            console.log('Tender detail page loaded');
        });

        // Auto-refresh for deadline updates (every 5 minutes for urgent deadlines)
        <?php if ($tender->submission_deadline && isset($remaining) && $remaining > 0 && $remaining < 86400): ?>
            setInterval(function() {
                window.location.reload();
            }, 300000);
        <?php endif; ?>
    </script>
</body>
</html>