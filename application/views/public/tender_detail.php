<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>

    <!-- Bootstrap 4 CSS - Prioritas: Local dulu, CDN sebagai backup -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" 
          onerror="this.onerror=null; this.href='https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css';">
    
    <!-- Font Awesome - Prioritas: Local dulu, CDN sebagai backup -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>" 
          onerror="this.onerror=null; this.href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css';">


    <style>
        .tender-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
        }

        .info-card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        /* Enhanced Deadline Counter Styles */
        .deadline-card {
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border: none;
            position: relative;
        }

        .deadline-safe {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }

        .deadline-warning {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        }

        .deadline-counter {
            background: linear-gradient(135deg, #ff6b6b 0%, #ffa500 100%);
            animation: pulse-urgent 2s infinite;
        }

        .deadline-expired {
            background: linear-gradient(135deg, #dc3545 0%, #6c757d 100%);
        }

        @keyframes pulse-urgent {
            0% { box-shadow: 0 10px 30px rgba(255, 107, 107, 0.3); }
            50% { box-shadow: 0 15px 40px rgba(255, 107, 107, 0.6); }
            100% { box-shadow: 0 10px 30px rgba(255, 107, 107, 0.3); }
        }

        .deadline-header {
            color: white;
            padding: 1.5rem;
            text-align: center;
            position: relative;
            border-radius: 15px 15px 0 0;
        }

        .deadline-status {
            font-size: 1.4rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .deadline-icon {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 1.5rem;
            opacity: 0.8;
        }

        .countdown-container {
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            padding: 1.5rem;
            border-radius: 0 0 5px 5px;
        }

        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(60px, 1fr));
            gap: 10px;
            margin-bottom: 1rem;
        }

        .countdown-item {
            text-align: center;
            padding: 0.8rem 0.5rem;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .countdown-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .countdown-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
            display: block;
            line-height: 1;
        }

        .countdown-label {
            font-size: 0.75rem;
            color: #666;
            text-transform: uppercase;
            font-weight: 500;
            margin-top: 4px;
        }

        .deadline-info {
            font-size: 0.9rem;
            color: #666;
            text-align: center;
        }

        .deadline-date {
            font-weight: 600;
            color: #333;
        }

        .progress-bar-custom {
            height: 6px;
            border-radius: 3px;
            background: #e9ecef;
            margin: 1rem 0;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #28a745, #20c997);
            border-radius: 3px;
            transition: width 1s ease;
        }

        .warning-fill {
            background: linear-gradient(90deg, #ffc107, #fd7e14);
        }

        .urgent-fill {
            background: linear-gradient(90deg, #ff6b6b, #ffa500);
        }

        .expired-fill {
            background: linear-gradient(90deg, #dc3545, #6c757d);
        }

        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
            animation: blink 1.5s infinite;
        }

        .status-safe { background: #28a745; animation: none; }
        .status-warning { background: #ffc107; }
        .status-urgent { background: #ff6b6b; }
        .status-expired { background: #dc3545; animation: none; }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0.3; }
        }

        @media (max-width: 576px) {
            .countdown-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .countdown-number {
                font-size: 1.5rem;
            }
            .deadline-status {
                font-size: 1.1rem;
            }
        }

        .document-item {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 1rem;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .document-item:hover {
            background-color: #f8f9fa;
            border-color: #007bff;
        }

        .status-badge {
            font-size: 1rem;
            padding: 0.5rem 1rem;
        }

        .section-title {
            border-bottom: 2px solid #007bff;
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        /* Fallback styling jika Bootstrap tidak load */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 15px; }
        .row { display: flex; flex-wrap: wrap; margin: 0 -15px; }
        .col-lg-8 { flex: 0 0 66.666667%; max-width: 66.666667%; padding: 0 15px; }
        .col-lg-4 { flex: 0 0 33.333333%; max-width: 33.333333%; padding: 0 15px; }
        .col-md-6 { flex: 0 0 50%; max-width: 50%; padding: 0 15px; }
        .col-md-12 { flex: 0 0 100%; max-width: 100%; padding: 0 15px; }
        .card { border: 1px solid #dee2e6; border-radius: 0.25rem; background: white; }
        .card-header { padding: 0.75rem 1.25rem; background: #f8f9fa; border-bottom: 1px solid #dee2e6; }
        .card-body { padding: 1.25rem; }
        .btn { display: inline-block; padding: 0.375rem 0.75rem; text-decoration: none; border-radius: 0.25rem; }
        .btn-primary { background: #007bff; color: white; border: 1px solid #007bff; }
        .btn-success { background: #28a745; color: white; border: 1px solid #28a745; }
        .btn-outline-primary { background: transparent; color: #007bff; border: 1px solid #007bff; }
        .navbar { background: #343a40 !important; padding: 0.5rem 1rem; }
        .navbar-brand { color: white !important; font-size: 1.25rem; text-decoration: none; }
        .nav-link { color: white !important; text-decoration: none; padding: 0.5rem 1rem; }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('public_tender') ?>">
                <i class="fas fa-gavel"></i> Portal Tender Publik
            </a>

            <div class="navbar-nav ml-auto">
                <a class="nav-link" href="<?= base_url('public_tender') ?>">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </nav>

    <!-- Tender Header -->
    <section class="tender-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="h2 mb-2"><?= $tender->title ?></h1>
                    <p class="mb-1">
                        <span class="badge badge-light status-badge">
                            <?= $tender->tender_number ?>
                        </span>
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-tag"></i>
                        <?= ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan)) ?>
                    </p>
                </div>
                <div class="col-lg-4">
                    <?php
                    $deadline_class = 'deadline-safe';
                    $deadline_text = 'Masih Tersedia';
                    $countdown_text = '';
                    $icon_class = 'fas fa-check-circle';
                    $status_class = 'status-safe';
                    $progress_class = 'progress-fill';
                    $progress_width = '75%';

                    if ($tender->submission_deadline) {
                        $deadline = strtotime($tender->submission_deadline);
                        $now = time();
                        $remaining = $deadline - $now;

                        if ($remaining < 0) {
                            $deadline_class = 'deadline-expired';
                            $deadline_text = 'TENDER DITUTUP';
                            $countdown_text = 'Deadline telah berakhir';
                            $icon_class = 'fas fa-times-circle';
                            $status_class = 'status-expired';
                            $progress_class = 'progress-fill expired-fill';
                            $progress_width = '0%';
                        } elseif ($remaining < 86400) { // < 1 day
                            $deadline_class = 'deadline-counter';
                            $deadline_text = 'SEGERA DITUTUP';
                            $icon_class = 'fas fa-clock';
                            $status_class = 'status-urgent';
                            $progress_class = 'progress-fill urgent-fill';
                            $progress_width = '15%';
                            $hours = floor($remaining / 3600);
                            $minutes = floor(($remaining % 3600) / 60);
                            $seconds = $remaining % 60;
                        } elseif ($remaining < 259200) { // < 3 days
                            $deadline_class = 'deadline-warning';
                            $deadline_text = 'MENDESAK';
                            $icon_class = 'fas fa-exclamation-triangle';
                            $status_class = 'status-warning';
                            $progress_class = 'progress-fill warning-fill';
                            $progress_width = '35%';
                            $days = floor($remaining / 86400);
                            $hours = floor(($remaining % 86400) / 3600);
                            $minutes = floor(($remaining % 3600) / 60);
                            $seconds = $remaining % 60;
                        } else {
                            $deadline_class = 'deadline-safe';
                            $deadline_text = 'MASIH TERSEDIA';
                            $icon_class = 'fas fa-check-circle';
                            $status_class = 'status-safe';
                            $progress_class = 'progress-fill';
                            $progress_width = '75%';
                            $days = floor($remaining / 86400);
                            $hours = floor(($remaining % 86400) / 3600);
                            $minutes = floor(($remaining % 3600) / 60);
                            $seconds = $remaining % 60;
                        }
                    }
                    ?>

                    <div class="deadline-card <?= $deadline_class ?>">
                        <?php if ($remaining >= 0): ?>
                            <div class="deadline-header">
                                <i class="<?= $icon_class ?> deadline-icon"></i>
                                <div class="deadline-status">
                                    <span class="status-indicator <?= $status_class ?>"></span>
                                    <?= $deadline_text ?>
                                </div>
                            </div>
                            <div class="countdown-container">
                                <div class="countdown-grid">
                                    <div class="countdown-item">
                                        <span class="countdown-number" id="days"><?= isset($days) ? $days : 0 ?></span>
                                        <span class="countdown-label">Hari</span>
                                    </div>
                                    <div class="countdown-item">
                                        <span class="countdown-number" id="hours"><?= isset($hours) ? $hours : 0 ?></span>
                                        <span class="countdown-label">Jam</span>
                                    </div>
                                    <div class="countdown-item">
                                        <span class="countdown-number" id="minutes"><?= isset($minutes) ? $minutes : 0 ?></span>
                                        <span class="countdown-label">Menit</span>
                                    </div>
                                    <div class="countdown-item">
                                        <span class="countdown-number" id="seconds"><?= isset($seconds) ? $seconds : 0 ?></span>
                                        <span class="countdown-label">Detik</span>
                                    </div>
                                </div>
                                <div class="progress-bar-custom">
                                    <div class="<?= $progress_class ?>" style="width: <?= $progress_width ?>;"></div>
                                </div>
                                <?php if ($tender->submission_deadline): ?>
                                    <div class="deadline-info">
                                        Deadline: <span class="deadline-date"><?= date('d/m/Y H:i', strtotime($tender->submission_deadline)) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="deadline-header">
                                <i class="<?= $icon_class ?> deadline-icon"></i>
                                <div class="deadline-status">
                                    <span class="status-indicator <?= $status_class ?>"></span>
                                    <?= $deadline_text ?>
                                </div>
                            </div>
                            <div class="countdown-container">
                                <div class="text-center py-3">
                                    <i class="fas fa-ban fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Deadline Berakhir</h5>
                                    <p class="text-muted mb-0">Tender telah ditutup pada:</p>
                                    <?php if ($tender->submission_deadline): ?>
                                        <p class="deadline-date mb-0"><?= date('d/m/Y H:i', strtotime($tender->submission_deadline)) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-4">
        <div class="container">
            <div class="row">
                <!-- Left Column - Tender Details -->
                <div class="col-lg-8">
                    <!-- Basic Information -->
                    <div class="card info-card">
                        <div class="card-header">
                            <h5 class="section-title mb-0">
                                <i class="fas fa-info-circle"></i> Informasi Tender
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>Nomor Tender:</strong><br>
                                    <span class="text-primary"><?= $tender->tender_number ?></span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Status:</strong><br>
                                    <?php if ($tender->status == 'published'): ?>
                                        <span class="badge badge-info">Dipublikasi</span>
                                    <?php elseif ($tender->status == 'submission_open'): ?>
                                        <span class="badge badge-success">Buka Penawaran</span>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Tanggal Publikasi:</strong><br>
                                    <?= $tender->publish_date ? date('d/m/Y H:i', strtotime($tender->publish_date)) : '-' ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Deadline Penawaran:</strong><br>
                                    <span class="text-danger font-weight-bold">
                                        <?= $tender->submission_deadline ? date('d/m/Y H:i', strtotime($tender->submission_deadline)) : '-' ?>
                                    </span>
                                </div>
                                <?php if ($tender->estimated_budget > 0): ?>
                                    <div class="col-md-12 mb-3">
                                        <strong>Estimasi Budget:</strong><br>
                                        <span class="text-success font-weight-bold">
                                            Rp <?= number_format($tender->estimated_budget, 0, ',', '.') ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <?php if ($tender->description): ?>
                        <div class="card info-card">
                            <div class="card-header">
                                <h5 class="section-title mb-0">
                                    <i class="fas fa-file-alt"></i> Deskripsi Tender
                                </h5>
                            </div>
                            <div class="card-body">
                                <p><?= nl2br(htmlspecialchars($tender->description)) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Specifications -->
                    <?php if ($tender->specifications): ?>
                        <div class="card info-card">
                            <div class="card-header">
                                <h5 class="section-title mb-0">
                                    <i class="fas fa-list-ul"></i> Spesifikasi Teknis
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="text-justify">
                                    <?= nl2br(htmlspecialchars($tender->specifications)) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Terms & Conditions -->
                    <?php if ($tender->terms_conditions): ?>
                        <div class="card info-card">
                            <div class="card-header">
                                <h5 class="section-title mb-0">
                                    <i class="fas fa-gavel"></i> Syarat & Ketentuan
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="text-justify">
                                    <?= nl2br(htmlspecialchars($tender->terms_conditions)) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Documents -->
                    <?php if (!empty($documents)): ?>
                        <div class="card info-card">
                            <div class="card-header">
                                <h5 class="section-title mb-0">
                                    <i class="fas fa-download"></i> Dokumen Tender
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php foreach ($documents as $doc): ?>
                                    <div class="document-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">
                                                    <i class="fas fa-file-pdf text-danger"></i>
                                                    <?= $doc->document_name ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar"></i>
                                                    <?= date('d/m/Y H:i', strtotime($doc->upload_date)) ?>
                                                    |
                                                    <i class="fas fa-hdd"></i>
                                                    <?= number_format($doc->file_size / 1024, 0) ?> KB
                                                </small>
                                            </div>
                                            <a href="<?= base_url('public_tender/download_document/' . $doc->id_document) ?>"
                                                class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <div class="mt-3">
                                    <a href="<?= base_url('public_tender/download_documents/' . $tender->id_tender) ?>"
                                        class="btn btn-success">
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
                    <div class="card info-card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-cogs"></i> Aksi
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if ($is_vendor_logged_in): ?>
                                <?php if ($vendor_can_submit && $tender->status == 'submission_open' && $remaining_time > 0): ?>
                                    <a href="<?= base_url('vendors/submit_quotation/' . $tender->id_tender) ?>"
                                        class="btn btn-primary btn-block btn-lg mb-3">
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
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    Untuk submit penawaran, Anda harus login sebagai vendor terverifikasi.
                                </div>
                                <a href="<?= base_url('auth') ?>" class="btn btn-primary btn-block mb-2">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                                <a href="<?= base_url('vendors/register') ?>" class="btn btn-outline-primary btn-block">
                                    <i class="fas fa-user-plus"></i> Daftar Sebagai Vendor
                                </a>
                            <?php endif; ?>

                            <hr>

                            <!-- Download Actions -->
                            <?php if (!empty($documents)): ?>
                                <a href="<?= base_url('public_tender/download_documents/' . $tender->id_tender) ?>"
                                    class="btn btn-success btn-block mb-2">
                                    <i class="fas fa-download"></i> Download Dokumen
                                </a>
                            <?php endif; ?>

                            <a href="javascript:window.print()" class="btn btn-outline-secondary btn-block mb-2">
                                <i class="fas fa-print"></i> Print Detail
                            </a>

                            <button type="button" class="btn btn-outline-info btn-block" onclick="shareThis()">
                                <i class="fas fa-share-alt"></i> Share Tender
                            </button>
                        </div>
                    </div>

                    <!-- Related Information -->
                    <div class="card info-card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info"></i> Informasi Tambahan
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if ($tender->pr_number): ?>
                                <div class="mb-3">
                                    <strong>Nomor PR:</strong><br>
                                    <span class="text-muted"><?= $tender->pr_number ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($tender->delivery_date): ?>
                                <div class="mb-3">
                                    <strong>Tanggal Pengiriman:</strong><br>
                                    <span class="text-muted"><?= date('d/m/Y', strtotime($tender->delivery_date)) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($tender->evaluation_deadline): ?>
                                <div class="mb-3">
                                    <strong>Deadline Evaluasi:</strong><br>
                                    <span class="text-muted"><?= date('d/m/Y H:i', strtotime($tender->evaluation_deadline)) ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="mb-3">
                                <strong>Dipublikasi oleh:</strong><br>
                                <span class="text-muted"><?= $tender->created_by_name ?: 'Admin' ?></span>
                            </div>

                            <div class="mb-0">
                                <strong>Terakhir diupdate:</strong><br>
                                <small class="text-muted">
                                    <?= date('d/m/Y H:i', strtotime($tender->updated_at ?: $tender->created_at)) ?>
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="card info-card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-phone"></i> Kontak & Bantuan
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-2">
                                <i class="fas fa-envelope text-primary"></i>
                                <a href="mailto:procurement@company.com">procurement@company.com</a>
                            </p>
                            <p class="mb-2">
                                <i class="fas fa-phone text-success"></i>
                                <a href="tel:+6221xxxxxxx">+62-21-XXXXXXX</a>
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-clock text-info"></i>
                                Jam Kerja: 08:00 - 17:00 WIB
                            </p>

                            <hr>

                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i>
                                Untuk pertanyaan teknis mengenai tender ini, silahkan hubungi tim procurement.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Tenders -->
    <section class="py-4 bg-light">
        <div class="container">
            <h4 class="mb-4">
                <i class="fas fa-list"></i> Tender Lainnya
            </h4>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Tender Serupa</h6>
                            <p class="card-text">Lihat tender lain dengan kategori yang sama</p>
                            <a href="<?= base_url('public_tender?category=' . $tender->jenis_pengadaan) ?>"
                                class="btn btn-outline-primary btn-sm">
                                Lihat Semua
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Tender Aktif</h6>
                            <p class="card-text">Semua tender yang sedang buka penawaran</p>
                            <a href="<?= base_url('public_tender?status=submission_open') ?>"
                                class="btn btn-outline-success btn-sm">
                                Lihat Semua
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Kalender Tender</h6>
                            <p class="card-text">Lihat jadwal semua tender dalam kalender</p>
                            <a href="<?= base_url('public_tender/calendar') ?>"
                                class="btn btn-outline-info btn-sm">
                                Buka Kalender
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h6>Portal Tender Publik</h6>
                    <p class="mb-0">Sistem Pengadaan Elektronik yang Transparan dan Terpercaya</p>
                </div>
                <div class="col-md-6 text-md-right">
                    <p class="mb-0">
                        <i class="fas fa-phone"></i> +62-21-XXXXXXX |
                        <i class="fas fa-envelope"></i> procurement@company.com
                    </p>
                    <p class="mb-0">
                        <small>&copy; <?= date('Y') ?> Company Name. All rights reserved.</small>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Local scripts (fallback) -->
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>" onerror="console.log('Local jQuery not found, using CDN')"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>" onerror="console.log('Local Bootstrap not found, using CDN')"></script>

    <script>
        // Enhanced countdown timer with real-time updates
        function updateCountdown() {
            <?php if ($tender->submission_deadline && $remaining_time > 0): ?>
                var deadline = new Date('<?= date('c', strtotime($tender->submission_deadline)) ?>').getTime();
                var now = new Date().getTime();
                var remaining = deadline - now;

                if (remaining > 0) {
                    var days = Math.floor(remaining / (1000 * 60 * 60 * 24));
                    var hours = Math.floor((remaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));
                    var seconds = Math.floor((remaining % (1000 * 60)) / 1000);

                    // Update countdown numbers
                    document.getElementById('days').textContent = days.toString().padStart(2, '0');
                    document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
                    document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
                    document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');

                    // Update status and styling based on remaining time
                    var deadlineCard = document.querySelector('.deadline-card');
                    var statusIndicator = document.querySelector('.status-indicator');
                    var deadlineStatus = document.querySelector('.deadline-status');
                    var progressFill = document.querySelector('.progress-fill');
                    var deadlineIcon = document.querySelector('.deadline-icon');

                    if (remaining < 86400000) { // < 1 day (24 hours)
                        deadlineCard.className = 'deadline-card deadline-counter';
                        statusIndicator.className = 'status-indicator status-urgent';
                        deadlineStatus.innerHTML = '<span class="status-indicator status-urgent"></span>SEGERA DITUTUP';
                        progressFill.className = 'progress-fill urgent-fill';
                        progressFill.style.width = '15%';
                        deadlineIcon.className = 'fas fa-clock deadline-icon';
                    } else if (remaining < 259200000) { // < 3 days
                        deadlineCard.className = 'deadline-card deadline-warning';
                        statusIndicator.className = 'status-indicator status-warning';
                        deadlineStatus.innerHTML = '<span class="status-indicator status-warning"></span>MENDESAK';
                        progressFill.className = 'progress-fill warning-fill';
                        progressFill.style.width = '35%';
                        deadlineIcon.className = 'fas fa-exclamation-triangle deadline-icon';
                    } else {
                        deadlineCard.className = 'deadline-card deadline-safe';
                        statusIndicator.className = 'status-indicator status-safe';
                        deadlineStatus.innerHTML = '<span class="status-indicator status-safe"></span>MASIH TERSEDIA';
                        progressFill.className = 'progress-fill';
                        progressFill.style.width = '75%';
                        deadlineIcon.className = 'fas fa-check-circle deadline-icon';
                    }
                } else {
                    // Deadline expired
                    var deadlineCard = document.querySelector('.deadline-card');
                    deadlineCard.innerHTML = `
                        <div class="deadline-header">
                            <i class="fas fa-times-circle deadline-icon"></i>
                            <div class="deadline-status">
                                <span class="status-indicator status-expired"></span>
                                TENDER DITUTUP
                            </div>
                        </div>
                        <div class="countdown-container">
                            <div class="text-center py-3">
                                <i class="fas fa-ban fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Deadline Berakhir</h5>
                                <p class="text-muted mb-0">Tender telah ditutup pada:</p>
                                <p class="deadline-date mb-0"><?= date('d/m/Y H:i', strtotime($tender->submission_deadline)) ?></p>
                            </div>
                        </div>
                    `;
                    deadlineCard.className = 'deadline-card deadline-expired';
                    
                    // Stop the countdown
                    clearInterval(countdownInterval);
                }
            <?php endif; ?>
        }

        // Update every second
        var countdownInterval = setInterval(updateCountdown, 1000);
        updateCountdown();

        // Progress bar animation on load
        document.addEventListener('DOMContentLoaded', function() {
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 500);
            });
        });

        // Share function
        function shareThis() {
            if (navigator.share) {
                navigator.share({
                    title: '<?= $tender->title ?>',
                    text: 'Tender: <?= $tender->tender_number ?> - <?= $tender->title ?>',
                    url: window.location.href
                });
            } else {
                // Fallback - copy to clipboard
                var tempInput = document.createElement('input');
                tempInput.value = window.location.href;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);

                alert('Link tender telah disalin ke clipboard!');
            }
        }

        // Print styles
        var printStyles = `
            <style media="print">
                .navbar, footer, .btn, .alert { display: none !important; }
                .card { border: 1px solid #000 !important; page-break-inside: avoid; }
                .tender-header { background: #f8f9fa !important; color: #000 !important; }
                body { font-size: 12px; }
                h1, h2, h3, h4, h5, h6 { font-size: 14px; font-weight: bold; }
            </style>
        `;
        document.head.insertAdjacentHTML('beforeend', printStyles);

        // Highlight search terms if coming from search
        var urlParams = new URLSearchParams(window.location.search);
        var searchTerm = urlParams.get('highlight');
        if (searchTerm) {
            var content = document.body.innerHTML;
            var highlighted = content.replace(
                new RegExp(searchTerm, 'gi'),
                '<mark>$&</mark>'
            );
            document.body.innerHTML = highlighted;
        }

        // Document download tracking
        $('a[href*="download"]').on('click', function() {
            var docName = $(this).closest('.document-item').find('h6').text().trim();
            console.log('Document downloaded: ' + docName);
        });

        // Auto-refresh for deadline updates (every 5 minutes)
        setInterval(function() {
            <?php if ($tender->submission_deadline && $remaining_time > 0 && $remaining_time < 86400): ?>
                window.location.reload();
            <?php endif; ?>
        }, 300000);
    </script>
</body>

</html>