<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | Vendor Portal</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .dashboard-card {
            border-radius: 10px;
            transition: transform 0.2s;
        }
        .dashboard-card:hover {
            transform: translateY(-2px);
        }
        .status-pending {
            background: linear-gradient(45deg, #ffc107, #fd7e14);
        }
        .status-active {
            background: linear-gradient(45deg, #28a745, #20c997);
        }
        .status-rejected {
            background: linear-gradient(45deg, #dc3545, #e83e8c);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-building"></i> Vendor Portal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= base_url('vendor/dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('vendor/profile') ?>">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('tender/public_list') ?>">Available Tenders</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?= $vendor->company_name ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= base_url('vendor/profile') ?>">Edit Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= base_url('auth/logout') ?>">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Welcome Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h3 mb-1">Selamat Datang, <?= $vendor->company_name ?>!</h1>
                        <p class="text-muted mb-0">User ID: <?= $vendor->user_id ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Card -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card dashboard-card status-<?= $vendor->registration_status ?>">
                    <div class="card-body text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Status Registrasi</h5>
                                <h2 class="mb-0">
                                    <?php
                                    switch($vendor->registration_status) {
                                        case 'pending':
                                            echo '<i class="fas fa-clock"></i> Pending';
                                            break;
                                        case 'active':
                                            echo '<i class="fas fa-check-circle"></i> Active';
                                            break;
                                        case 'rejected':
                                            echo '<i class="fas fa-times-circle"></i> Rejected';
                                            break;
                                        default:
                                            echo ucfirst($vendor->registration_status);
                                    }
                                    ?>
                                </h2>
                            </div>
                            <div>
                                <i class="fas fa-certificate fa-3x opacity-50"></i>
                            </div>
                        </div>
                        
                        <?php if ($vendor->registration_status == 'pending'): ?>
                            <hr class="my-3">
                            <p class="mb-0">
                                <i class="fas fa-info-circle"></i> 
                                Registrasi Anda sedang dalam proses review. Kami akan mengirim notifikasi via email setelah proses selesai.
                            </p>
                        <?php elseif ($vendor->registration_status == 'rejected'): ?>
                            <hr class="my-3">
                            <p class="mb-0">
                                <i class="fas fa-exclamation-triangle"></i> 
                                Registrasi ditolak. Silakan hubungi admin untuk informasi lebih lanjut.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <h5 class="card-title">Informasi Perusahaan</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Contact Person:</strong></td>
                                <td><?= $vendor->contact_person ?></td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td><?= $vendor->email ?></td>
                            </tr>
                            <tr>
                                <td><strong>Telepon:</strong></td>
                                <td><?= $vendor->phone ?></td>
                            </tr>
                            <tr>
                                <td><strong>Kategori Bisnis:</strong></td>
                                <td><?= str_replace(',', ', ', $vendor->business_category) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('vendor/profile') ?>" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-edit"></i><br>
                                    Edit Profile
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('tender/public_list') ?>" class="btn btn-outline-success w-100">
                                    <i class="fas fa-search"></i><br>
                                    Browse Tenders
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('vendor/my_quotations') ?>" class="btn btn-outline-info w-100">
                                    <i class="fas fa-file-alt"></i><br>
                                    My Quotations
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('vendor/documents') ?>" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-folder"></i><br>
                                    Documents
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Tenders -->
        <?php if ($vendor->registration_status == 'active'): ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-bullhorn"></i> Tender Tersedia</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($available_tenders)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Tender Number</th>
                                            <th>Judul</th>
                                            <th>Jenis Pengadaan</th>
                                            <th>Deadline</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($available_tenders as $tender): ?>
                                        <tr>
                                            <td><?= $tender->tender_number ?></td>
                                            <td><?= $tender->title ?></td>
                                            <td><?= ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan)) ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($tender->submission_deadline)) ?></td>
                                            <td>
                                                <span class="badge bg-success">Open</span>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('tender/detail/' . $tender->id_tender) ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5>Tidak ada tender tersedia saat ini</h5>
                                <p class="text-muted">Tender baru akan muncul di sini ketika tersedia untuk kategori bisnis Anda.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>