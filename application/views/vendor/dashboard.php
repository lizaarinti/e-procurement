<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .vendor-sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .vendor-nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 8px;
            margin: 5px 0;
            transition: all 0.3s;
        }
        .vendor-nav-link:hover, .vendor-nav-link.active {
            color: white;
            background: rgba(255,255,255,0.2);
        }
        .status-badge {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-active {
            background: #d1edff;
            color: #0c5460;
        }
        .card-hover {
            transition: transform 0.2s;
        }
        .card-hover:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block vendor-sidebar sidebar">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <i class="fas fa-store text-white" style="font-size: 3rem;"></i>
                        <h5 class="text-white mt-2">Vendor Portal</h5>
                        <small class="text-white-50">e-Procurement System</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link vendor-nav-link active" href="<?= base_url('vendor/dashboard') ?>">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link vendor-nav-link" href="<?= base_url('vendor/profile') ?>">
                                <i class="fas fa-user-edit me-2"></i>
                                Profile Perusahaan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link vendor-nav-link" href="<?= base_url('vendor/tenders') ?>">
                                <i class="fas fa-clipboard-list me-2"></i>
                                Tender Tersedia
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link vendor-nav-link" href="<?= base_url('vendor/quotations') ?>">
                                <i class="fas fa-file-invoice-dollar me-2"></i>
                                Quotation Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link vendor-nav-link" href="<?= base_url('vendor/documents') ?>">
                                <i class="fas fa-folder-open me-2"></i>
                                Dokumen
                            </a>
                        </li>
                        <hr class="text-white-50">
                        <li class="nav-item">
                            <a class="nav-link vendor-nav-link" href="<?= base_url('auth/logout') ?>">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard Vendor</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="badge bg-secondary"><?= date('d M Y, H:i') ?></span>
                    </div>
                </div>

                <!-- Status Alert -->
                <?php if (isset($vendor) && $vendor): ?>
                <div class="alert alert-info">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="alert-heading mb-1">
                                <i class="fas fa-info-circle me-2"></i>
                                Selamat Datang, <?= $vendor['company_name'] ?>!
                            </h5>
                            <p class="mb-0">Status registrasi Anda: 
                                <span class="status-badge <?= $vendor['registration_status'] == 'active' ? 'status-active' : 'status-pending' ?>">
                                    <?= ucfirst($vendor['registration_status']) ?>
                                </span>
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <small class="text-muted">ID: <?= $vendor['user_id'] ?></small>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary card-hover">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Tender Tersedia</h6>
                                        <h4><?= isset($available_tenders) ? count($available_tenders) : '0' ?></h4>
                                    </div>
                                    <i class="fas fa-clipboard-list fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success card-hover">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Quotation Submitted</h6>
                                        <h4>0</h4>
                                    </div>
                                    <i class="fas fa-paper-plane fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning card-hover">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Pending Review</h6>
                                        <h4>0</h4>
                                    </div>
                                    <i class="fas fa-clock fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info card-hover">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Kontrak Aktif</h6>
                                        <h4>0</h4>
                                    </div>
                                    <i class="fas fa-handshake fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Available Tenders -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>
                            Tender Terbaru
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (isset($available_tenders) && !empty($available_tenders)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nomor Tender</th>
                                            <th>Judul</th>
                                            <th>Jenis</th>
                                            <th>Status</th>
                                            <th>Deadline</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($available_tenders as $tender): ?>
                                        <tr>
                                            <td><code><?= $tender['tender_number'] ?></code></td>
                                            <td><?= $tender['title'] ?></td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <?= ucfirst($tender['jenis_pengadaan']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">
                                                    <?= ucfirst($tender['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if (isset($tender['submission_deadline'])): ?>
                                                    <small class="text-muted">
                                                        <?= date('d M Y', strtotime($tender['submission_deadline'])) ?>
                                                    </small>
                                                <?php else: ?>
                                                    <small class="text-muted">TBA</small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('vendor/tender_detail/'.$tender['id_tender']) ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i>Detail
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum Ada Tender Tersedia</h5>
                                <p class="text-muted">Tender baru akan muncul di sini ketika tersedia</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-bolt me-2"></i>
                                    Quick Actions
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="<?= base_url('vendor/profile') ?>" class="btn btn-outline-primary">
                                        <i class="fas fa-user-edit me-2"></i>
                                        Update Profile Perusahaan
                                    </a>
                                    <a href="<?= base_url('vendor/documents') ?>" class="btn btn-outline-secondary">
                                        <i class="fas fa-upload me-2"></i>
                                        Upload Dokumen
                                    </a>
                                    <a href="<?= base_url('vendor/tenders') ?>" class="btn btn-outline-info">
                                        <i class="fas fa-search me-2"></i>
                                        Cari Tender
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Informasi Penting
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning">
                                    <small>
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        <strong>Reminder:</strong> Pastikan dokumen perusahaan Anda selalu up to date untuk kelancaran proses tender.
                                    </small>
                                </div>
                                
                                <?php if (isset($vendor) && $vendor['registration_status'] == 'pending'): ?>
                                <div class="alert alert-info">
                                    <small>
                                        <i class="fas fa-clock me-1"></i>
                                        <strong>Status:</strong> Akun Anda sedang dalam proses verifikasi. Anda akan mendapat notifikasi via email.
                                    </small>
                                </div>
                                <?php endif; ?>
                                
                                <div class="text-center">
                                    <small class="text-muted">
                                        Butuh bantuan? Hubungi: 
                                        <a href="mailto:procurement@company.com">procurement@company.com</a>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto refresh setiap 5 menit untuk update tender terbaru
        setTimeout(function(){
            location.reload();
        }, 300000);
        
        // Welcome message untuk first time login
        <?php if (isset($vendor) && $vendor['registration_status'] == 'pending'): ?>
        document.addEventListener('DOMContentLoaded', function() {
            // Show welcome modal for new vendors
            if (!localStorage.getItem('vendor_welcomed_<?= $vendor["user_id"] ?>')) {
                // Could add a welcome modal here
                localStorage.setItem('vendor_welcomed_<?= $vendor["user_id"] ?>', 'true');
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>