<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Portal Tender Publik' ?></title>
    
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 2rem;
        }
        .stats-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            margin-bottom: 2rem;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .filter-section {
            background-color: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .btn-custom {
            border-radius: 20px;
            padding: 0.5rem 1.5rem;
        }
        .tender-card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }
        .deadline-urgent { color: #dc3545 !important; font-weight: bold; }
        .deadline-warning { color: #ffc107 !important; font-weight: bold; }
        .deadline-safe { color: #28a745 !important; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('public_tender') ?>">
                <i class="fas fa-gavel"></i> Portal Tender Publik
            </a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('public_tender') ?>">
                            <i class="fas fa-list"></i> Daftar Tender
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('public_tender/calendar') ?>">
                            <i class="fas fa-calendar"></i> Kalender
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('vendors/register') ?>">
                            <i class="fas fa-user-plus"></i> Daftar Vendor
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('auth') ?>">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 mb-3"><?= isset($page_title) ? $page_title : 'Portal Tender Publik' ?></h1>
                    <p class="lead mb-4">Temukan peluang bisnis melalui tender pengadaan yang transparan dan terpercaya</p>
                    <a href="#tender-list" class="btn btn-light btn-lg btn-custom">
                        <i class="fas fa-search"></i> Lihat Tender Aktif
                    </a>
                </div>
                <div class="col-lg-4">
                    <div class="text-center">
                        <i class="fas fa-handshake fa-5x mb-3" style="opacity: 0.7;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="card stats-card text-center">
                        <div class="card-body">
                            <i class="fas fa-clipboard-list fa-3x text-primary mb-3"></i>
                            <h3 class="font-weight-bold">
                                <?= isset($stats['total_active']) ? number_format($stats['total_active']) : '0' ?>
                            </h3>
                            <p class="text-muted mb-0">Tender Aktif</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card stats-card text-center">
                        <div class="card-body">
                            <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                            <h3 class="font-weight-bold">
                                <?= isset($stats['closing_soon']) ? number_format($stats['closing_soon']) : '0' ?>
                            </h3>
                            <p class="text-muted mb-0">Tutup Dalam 7 Hari</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card stats-card text-center">
                        <div class="card-body">
                            <i class="fas fa-star fa-3x text-success mb-3"></i>
                            <h3 class="font-weight-bold">
                                <?= isset($stats['new_this_week']) ? number_format($stats['new_this_week']) : '0' ?>
                            </h3>
                            <p class="text-muted mb-0">Tender Baru Minggu Ini</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card stats-card text-center">
                        <div class="card-body">
                            <i class="fas fa-money-bill-wave fa-3x text-info mb-3"></i>
                            <h3 class="font-weight-bold">
                                <?php 
                                if (isset($stats['total_budget']) && $stats['total_budget'] > 0) {
                                    echo 'Rp ' . number_format($stats['total_budget'], 0, ',', '.');
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </h3>
                            <p class="text-muted mb-0">Total Estimasi Nilai</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section id="tender-list" class="py-4">
        <div class="container">
            <div class="filter-section">
                <h4 class="mb-3"><i class="fas fa-filter"></i> Filter Tender</h4>
                <form id="filterForm" method="GET">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="category">Kategori Pengadaan</label>
                            <select class="form-control" id="category" name="category">
                                <option value="all">Semua Kategori</option>
                                <?php if (isset($categories) && is_array($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['value'] ?>" 
                                                <?= (isset($current_filters['category']) && $current_filters['category'] == $cat['value']) ? 'selected' : '' ?>>
                                            <?= $cat['label'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="search">Cari Tender</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   placeholder="Nomor tender atau judul..." 
                                   value="<?= isset($current_filters['search']) ? $current_filters['search'] : '' ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="all">Semua Status</option>
                                <option value="published" <?= (isset($current_filters['status']) && $current_filters['status'] == 'published') ? 'selected' : '' ?>>
                                    Dipublikasi
                                </option>
                                <option value="submission_open" <?= (isset($current_filters['status']) && $current_filters['status'] == 'submission_open') ? 'selected' : '' ?>>
                                    Buka Penawaran
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary btn-custom">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="<?= base_url('public_tender') ?>" class="btn btn-secondary btn-custom ml-2">
                                <i class="fas fa-undo"></i> Reset
                            </a>
                            <div class="float-right">
                                <a href="<?= base_url('public_tender/calendar') ?>" class="btn btn-info btn-custom">
                                    <i class="fas fa-calendar"></i> Lihat Kalender
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Tender List Section -->
    <section class="pb-5">
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list"></i> Daftar Tender Aktif
                        <span class="badge badge-primary ml-2">
                            <?= isset($tenders) && is_array($tenders) ? count($tenders) : '0' ?> tender
                        </span>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (isset($tenders) && !empty($tenders)): ?>
                        <div class="table-responsive">
                            <table id="tenderTable" class="table table-striped table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Tender & Judul</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                        <th>Deadline</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tenders as $tender): ?>
                                        <tr>
                                            <td>
                                                <div class="tender-info">
                                                    <h6 class="mb-1"><strong><?= isset($tender->tender_number) ? $tender->tender_number : 'N/A' ?></strong></h6>
                                                    <p class="mb-0 text-muted"><?= isset($tender->title) ? $tender->title : 'No Title' ?></p>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-primary">
                                                    <?= isset($tender->jenis_pengadaan) ? ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan)) : 'N/A' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if (isset($tender->status)): ?>
                                                    <?php if ($tender->status == 'published'): ?>
                                                        <span class="badge badge-info">Dipublikasi</span>
                                                    <?php elseif ($tender->status == 'submission_open'): ?>
                                                        <span class="badge badge-success">Buka Penawaran</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-secondary"><?= ucfirst($tender->status) ?></span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (isset($tender->submission_deadline) && $tender->submission_deadline): ?>
                                                    <?php
                                                    $deadline = strtotime($tender->submission_deadline);
                                                    $now = time();
                                                    $diff_days = floor(($deadline - $now) / (24 * 60 * 60));
                                                    
                                                    if ($diff_days < 0) {
                                                        echo '<span class="text-danger"><strong>CLOSED</strong></span>';
                                                    } elseif ($diff_days <= 3) {
                                                        echo '<span class="text-warning"><strong>' . $diff_days . ' hari lagi</strong></span>';
                                                    } else {
                                                        echo '<span class="text-success">' . $diff_days . ' hari lagi</span>';
                                                    }
                                                    echo '<br><small>' . date('d/m/Y H:i', $deadline) . '</small>';
                                                    ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="<?= base_url('public_tender/detail/' . (isset($tender->id_tender) ? $tender->id_tender : '0')) ?>" 
                                                       class="btn btn-info btn-sm">
                                                        <i class="fas fa-eye"></i> Detail
                                                    </a>
                                                    <?php if (isset($tender->has_documents) && $tender->has_documents): ?>
                                                        <a href="<?= base_url('public_tender/download_documents/' . (isset($tender->id_tender) ? $tender->id_tender : '0')) ?>" 
                                                           class="btn btn-success btn-sm">
                                                            <i class="fas fa-download"></i> Dokumen
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada tender aktif</h5>
                            <p class="text-muted">Silahkan cek kembali nanti atau hubungi admin untuk informasi lebih lanjut.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Info Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-info-circle fa-3x text-primary mb-3"></i>
                            <h5>Cara Mengikuti Tender</h5>
                            <p class="text-muted">
                                Daftar sebagai vendor, verifikasi akun, lalu submit penawaran sesuai spesifikasi tender.
                            </p>
                            <a href="<?= base_url('vendors/register') ?>" class="btn btn-primary btn-custom">
                                Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-download fa-3x text-success mb-3"></i>
                            <h5>Download Dokumen</h5>
                            <p class="text-muted">
                                Unduh dokumen tender meliputi spesifikasi teknis, syarat & ketentuan, dan formulir.
                            </p>
                            <a href="#tender-list" class="btn btn-success btn-custom">
                                Lihat Dokumen
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-headset fa-3x text-info mb-3"></i>
                            <h5>Bantuan & Support</h5>
                            <p class="text-muted">
                                Tim kami siap membantu pertanyaan tentang proses tender dan persyaratan vendor.
                            </p>
                            <a href="mailto:procurement@company.com" class="btn btn-info btn-custom">
                                Hubungi Kami
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable only if table exists and has data
            if ($('#tenderTable tbody tr').length > 0) {
                $('#tenderTable').DataTable({
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                    },
                    "pageLength": 10,
                    "responsive": true,
                    "order": [[3, 'asc']] // Order by deadline
                });
            }

            // Smooth scroll
            $('a[href="#tender-list"]').on('click', function(e) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: $($(this).attr('href')).offset().top - 70
                }, 500);
            });
        });
    </script>
</body>
</html>