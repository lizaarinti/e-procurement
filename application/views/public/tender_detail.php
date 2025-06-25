<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>

    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>">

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

        .deadline-counter {
            background: linear-gradient(45deg, #ff6b6b, #ffa500);
            color: white;
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
        }

        .deadline-expired {
            background: linear-gradient(45deg, #dc3545, #6c757d);
        }

        .deadline-warning {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
        }

        .deadline-safe {
            background: linear-gradient(45deg, #28a745, #20c997);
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

                    if ($tender->submission_deadline) {
                        $deadline = strtotime($tender->submission_deadline);
                        $now = time();
                        $remaining = $deadline - $now;

                        if ($remaining < 0) {
                            $deadline_class = 'deadline-expired';
                            $deadline_text = 'TENDER DITUTUP';
                            $countdown_text = 'Deadline telah berakhir';
                        } elseif ($remaining < 86400) { // < 1 day
                            $deadline_class = 'deadline-counter';
                            $deadline_text = 'SEGERA DITUTUP';
                            $hours = floor($remaining / 3600);
                            $countdown_text = $hours . ' jam lagi';
                        } elseif ($remaining < 259200) { // < 3 days
                            $deadline_class = 'deadline-warning';
                            $deadline_text = 'MENDESAK';
                            $days = floor($remaining / 86400);
                            $countdown_text = $days . ' hari lagi';
                        } else {
                            $deadline_class = 'deadline-safe';
                            $deadline_text = 'MASIH TERSEDIA';
                            $days = floor($remaining / 86400);
                            $countdown_text = $days . ' hari lagi';
                        }
                    }
                    ?>

                    <div class="<?= $deadline_class ?>">
                        <h5 class="mb-1"><?= $deadline_text ?></h5>
                        <p class="mb-0"><?= $countdown_text ?></p>
                        <?php if ($tender->submission_deadline): ?>
                            <small>Deadline: <?= date('d/m/Y H:i', strtotime($tender->submission_deadline)) ?></small>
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
                                    <a href="<?= base_url('vendor/submit_quotation/' . $tender->id_tender) ?>"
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
                                <a href="<?= base_url('vendor/register') ?>" class="btn btn-outline-primary btn-block">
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
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <script>
        // Update countdown timer
        function updateCountdown() {
            <?php if ($tender->submission_deadline && $remaining_time > 0): ?>
                var deadline = new Date('<?= date('c', strtotime($tender->submission_deadline)) ?>').getTime();
                var now = new Date().getTime();
                var remaining = deadline - now;

                if (remaining > 0) {
                    var days = Math.floor(remaining / (1000 * 60 * 60 * 24));
                    var hours = Math.floor((remaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));

                    var countdownText = '';
                    if (days > 0) {
                        countdownText = days + ' hari ' + hours + ' jam ' + minutes + ' menit lagi';
                    } else if (hours > 0) {
                        countdownText = hours + ' jam ' + minutes + ' menit lagi';
                    } else {
                        countdownText = minutes + ' menit lagi';
                    }

                    $('.deadline-counter p, .deadline-warning p, .deadline-safe p').text(countdownText);
                } else {
                    $('.deadline-counter, .deadline-warning, .deadline-safe')
                        .removeClass('deadline-counter deadline-warning deadline-safe')
                        .addClass('deadline-expired');
                    $('.deadline-expired h5').text('TENDER DITUTUP');
                    $('.deadline-expired p').text('Deadline telah berakhir');
                }
            <?php endif; ?>
        }

        // Update every minute
        setInterval(updateCountdown, 60000);
        updateCountdown();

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
                '<mark>$&</mark>' // ✅ Benar: $& akan mengganti dengan kata yang ditemukan
            );
            document.body.innerHTML = highlighted;
        }

        // Document download tracking
        $('a[href*="download"]').on('click', function() {
            var docName = $(this).closest('.document-item').find('h6').text().trim();
            // You can send analytics event here
            console.log('Document downloaded: ' + docName);
        });

        // Auto-refresh for deadline updates (every 5 minutes)
        setInterval(function() {
            // Only refresh if deadline is within 24 hours
            <?php if ($tender->submission_deadline && $remaining_time > 0 && $remaining_time < 86400): ?>
                window.location.reload();
            <?php endif; ?>
        }, 300000);
    </script>
</body>

</html>