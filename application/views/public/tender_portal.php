<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Portal Tender Publik' ?></title>
    
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= base_url('templates/') ?>assets/images/favicon.ico">

    <!-- App css -->
    <link href="<?= base_url('templates/') ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('templates/') ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('templates/') ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />

    <!-- Table datatable css -->
    <link href="<?= base_url('templates/') ?>assets/libs/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('templates/') ?>assets/libs/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    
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
        .hero-modern {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 70vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.8) 0%, rgba(139, 92, 246, 0.8) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            font-weight: 400;
        }

        .btn-hero {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.875rem 2rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .btn-hero:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
            transform: translateY(-2px);
        }

        /* Modern Stats Cards */
        .stats-modern {
            margin-top: -4rem;
            position: relative;
            z-index: 3;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            text-align: center;
            box-shadow: var(--box-shadow);
            border: none;
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-lg);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: white;
        }

        .stat-icon.primary { background: linear-gradient(135deg, #3b82f6, #1e40af); }
        .stat-icon.warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .stat-icon.success { background: linear-gradient(135deg, #10b981, #059669); }
        .stat-icon.info { background: linear-gradient(135deg, #06b6d4, #0891b2); }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--secondary-color);
            font-weight: 500;
        }

        /* Modern Filter Section */
        .filter-modern {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--box-shadow);
            margin: 3rem 0;
        }

        .form-control-modern {
            border: 1px solid #d1d5db !important;
            border-radius: 6px !important;
            padding: 0.875rem 1rem !important;
            transition: all 0.2s ease !important;
            font-weight: 400 !important;
            background-color: white !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
            font-size: 0.875rem !important;
            line-height: 1.5 !important;
            width: 100% !important;
            height: auto !important;
            min-height: 42px !important;
        }

        .form-control-modern:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
            outline: none !important;
        }

        /* Select specific styling */
        select.form-control-modern {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12"><path fill="%23374151" d="M6 9L2 5h8z"/></svg>') !important;
            background-repeat: no-repeat !important;
            background-position: right 0.75rem center !important;
            background-size: 12px !important;
            padding-right: 2.5rem !important;
            vertical-align: middle !important;
        }

        select.form-control-modern option {
            padding: 0.75rem 0.5rem !important;
            background-color: white !important;
            color: var(--dark-color) !important;
            line-height: 1.5 !important;
        }

        /* Input text styling */
        input.form-control-modern {
            background-image: none !important;
            padding-right: 1rem !important;
            vertical-align: middle !important;
        }

        input.form-control-modern::placeholder {
            color: #9ca3af !important;
            opacity: 1 !important;
            font-size: 0.875rem !important;
        }

        /* Label styling */
        .font-weight-600 {
            font-weight: 500 !important;
            color: #374151 !important;
            margin-bottom: 0.5rem !important;
            display: block !important;
            font-size: 0.875rem !important;
        }

        /* Filter form container */
        .filter-modern {
            background: white !important;
            border-radius: 8px !important;
            padding: 2rem !important;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important;
            border: 1px solid #f3f4f6 !important;
        }

        .btn-primary-modern {
            background: var(--primary-color);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary-modern:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-secondary-modern {
            background: transparent !important;
            border: 2px solid #e2e8f0 !important;
            color: var(--secondary-color) !important;
            padding: 0.75rem 2rem !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }

        .btn-secondary-modern:hover {
            border-color: var(--secondary-color) !important;
            color: var(--dark-color) !important;
            background: rgba(100, 116, 139, 0.1) !important;
        }

        /* Hero Button Styling */
        .btn-hero-outline {
            background: transparent !important;
            border: 2px solid rgba(255, 255, 255, 0.3) !important;
            color: white !important;
            padding: 0.75rem 2rem !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
        }

        .btn-hero-outline:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            border-color: rgba(255, 255, 255, 0.5) !important;
            color: white !important;
            text-decoration: none !important;
            transform: translateY(-1px);
        }

        .btn-hero {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
        }

        /* Hero Button Container */
        .hero-buttons {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 1rem !important;
            align-items: center !important;
        }

        @supports not (gap: 1rem) {
            .hero-buttons > * {
                margin-right: 1rem !important;
                margin-bottom: 0.5rem !important;
            }
            .hero-buttons > *:last-child {
                margin-right: 0 !important;
            }
        }

        /* Modern Table */
        .table-modern {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }

        .table-modern .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            padding: 1.5rem 2rem;
        }

        .table-modern thead th {
            background: #f8fafc;
            border: none;
            padding: 1rem;
            font-weight: 600;
            color: var(--dark-color);
        }

        .table-modern tbody td {
            padding: 1rem;
            border-color: #f1f5f9;
            vertical-align: middle;
        }

        .tender-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: var(--box-shadow);
            transition: all 0.3s ease;
            border: 1px solid #f1f5f9;
        }

        .tender-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--box-shadow-lg);
        }

        .tender-number {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .tender-title {
            color: var(--dark-color);
            font-weight: 500;
            margin: 0.5rem 0;
        }

        .badge-modern {
            padding: 0.375rem 0.75rem !important;
            border-radius: 6px !important;
            font-weight: 500 !important;
            font-size: 0.75rem !important;
            text-transform: uppercase !important;
            letter-spacing: 0.025em !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 0.25rem !important;
        }

        .badge-primary-modern {
            background: rgba(59, 130, 246, 0.1) !important;
            color: var(--primary-color) !important;
            border: 1px solid rgba(59, 130, 246, 0.2) !important;
        }

        .badge-success-modern {
            background: rgba(16, 185, 129, 0.1) !important;
            color: var(--success-color) !important;
            border: 1px solid rgba(16, 185, 129, 0.2) !important;
        }

        .badge-warning-modern {
            background: rgba(245, 158, 11, 0.1) !important;
            color: var(--warning-color) !important;
            border: 1px solid rgba(245, 158, 11, 0.2) !important;
        }

        .badge-danger-modern {
            background: rgba(239, 68, 68, 0.1) !important;
            color: var(--danger-color) !important;
            border: 1px solid rgba(239, 68, 68, 0.2) !important;
        }

        .badge-secondary-modern {
            background: rgba(100, 116, 139, 0.1) !important;
            color: var(--secondary-color) !important;
            border: 1px solid rgba(100, 116, 139, 0.2) !important;
        }

        /* Modern Buttons */
        .btn-group-modern .btn {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 500;
            margin: 0 0.25rem;
            transition: all 0.3s ease;
        }

        .btn-info-modern {
            background: rgba(6, 182, 212, 0.1);
            color: #0891b2;
            border: 1px solid rgba(6, 182, 212, 0.2);
        }

        .btn-info-modern:hover {
            background: #0891b2;
            color: white;
        }

        .btn-success-modern {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .btn-success-modern:hover {
            background: var(--success-color);
            color: white;
        }

        /* Info Section */
        .info-section {
            background: var(--light-color);
            padding: 4rem 0;
        }

        .info-card {
            background: white !important;
            border-radius: var(--border-radius) !important;
            padding: 2rem !important;
            text-align: center !important;
            height: 100% !important;
            box-shadow: var(--box-shadow) !important;
            transition: all 0.3s ease !important;
            border: 1px solid #f1f5f9 !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
        }

        .info-card:hover {
            transform: translateY(-5px) !important;
            box-shadow: var(--box-shadow-lg) !important;
            border-color: var(--primary-color) !important;
        }

        .info-icon {
            width: 80px !important;
            height: 80px !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 auto 1.5rem !important;
            font-size: 2rem !important;
            color: white !important;
        }

        .info-icon.primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
        }

        .info-icon.success {
            background: linear-gradient(135deg, var(--success-color), #059669) !important;
        }

        .info-icon.info {
            background: linear-gradient(135deg, #06b6d4, #0891b2) !important;
        }

        /* Footer */
        .footer-modern {
            background: var(--dark-color);
            color: white;
            padding: 2rem 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .stats-modern {
                margin-top: -2rem;
            }
            
            .tender-card {
                padding: 1rem;
            }
        }

        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Deadline Animations */
        .deadline-urgent {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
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
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-modern" href="<?= base_url('tender') ?>">
                            <i class="fas fa-list mr-2"></i> Daftar Tender
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-modern" href="<?= base_url('vendors/register') ?>">
                            <i class="fas fa-user-plus mr-2"></i> Daftar Vendor
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-modern" href="<?= base_url('auth') ?>">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Modern Hero Section -->
    <section class="hero-modern">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <h1 class="hero-title text-white">Portal Tender Digital Terdepan</h1>
                        <p class="hero-subtitle">
                            Temukan peluang bisnis terbaik melalui sistem tender yang transparan, 
                            efisien, dan terpercaya untuk kemajuan usaha Anda.
                        </p>
                        <div class="hero-buttons">
                            <a href="#tender-list" class="btn btn-hero">
                                <i class="fas fa-search mr-2"></i> Jelajahi Tender
                            </a>
                            <a href="<?= base_url('vendors/register') ?>" class="btn btn-hero-outline">
                                <i class="fas fa-rocket mr-2"></i> Mulai Berbisnis
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="text-center">
                        <i class="fas fa-award" style="font-size: 8rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Statistics Section -->
    <section class="stats-modern">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="stat-number" data-target="<?= isset($stats['total_active']) ? $stats['total_active'] : '0' ?>">0</div>
                        <div class="stat-label">Tender Aktif</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-number" data-target="<?= isset($stats['closing_soon']) ? $stats['closing_soon'] : '0' ?>">0</div>
                        <div class="stat-label">Tutup Dalam 7 Hari</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-number" data-target="<?= isset($stats['new_this_week']) ? $stats['new_this_week'] : '0' ?>">0</div>
                        <div class="stat-label">Tender Baru</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-number">
                            <?php 
                            if (isset($stats['total_budget']) && $stats['total_budget'] > 0) {
                                echo number_format($stats['total_budget'] / 1000000000, 1) . 'M';
                            } else {
                                echo '0';
                            }
                            ?>
                        </div>
                        <div class="stat-label">Total Nilai (Milyar)</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Filter Section -->
    <section id="tender-list" class="py-5">
        <div class="container">
            <div class="filter-modern">
                <div class="row align-items-center mb-4">
                    <div class="col-lg-8">
                        <h3 class="mb-0"><i class="fas fa-filter mr-2 text-primary"></i> Filter & Pencarian Tender</h3>
                        <p class="text-muted mb-0">Temukan tender yang sesuai dengan kebutuhan bisnis Anda</p>
                    </div>
                    <div class="col-lg-4 text-right">
                        <span class="badge badge-primary-modern">
                            <i class="fas fa-list mr-1"></i>
                            <?= isset($tenders) && is_array($tenders) ? count($tenders) : '0' ?> Tender Tersedia
                        </span>
                    </div>
                </div>
                
                <form id="filterForm" method="GET">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="font-weight-600">
                                <i class="fas fa-tags mr-1 text-primary"></i> Kategori Pengadaan
                            </label>
                            <select class="form-control form-control-modern" id="category" name="category">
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
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="font-weight-600">
                                <i class="fas fa-search mr-1 text-primary"></i> Cari Tender
                            </label>
                            <input type="text" class="form-control form-control-modern" id="search" name="search" 
                                   placeholder="Nomor tender atau judul..." 
                                   value="<?= isset($current_filters['search']) ? $current_filters['search'] : '' ?>">
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="font-weight-600">
                                <i class="fas fa-flag mr-1 text-primary"></i> Status
                            </label>
                            <select class="form-control form-control-modern" id="status" name="status">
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
                            <button type="submit" class="btn btn-primary-modern mr-2">
                                <i class="fas fa-search mr-2"></i> Cari Tender
                            </button>
                            <a href="<?= base_url('tender') ?>" class="btn btn-secondary-modern">
                                <i class="fas fa-redo mr-2"></i> Reset Filter
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Modern Tender List Section -->
    <section class="pb-5">
        <div class="container">
            <div class="table-modern">
                <div class="card-header text-white">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h4 class="mb-0 d-flex align-items-center text-white">
                                <i class="fas fa-list-ul mr-2"></i>Daftar Tender Aktif
                            </h4>
                            <small>Pilih tender yang sesuai dengan keahlian dan kapasitas perusahaan Anda</small>
                        </div>
                        <div class="col-lg-4 text-right">
                            <div class="btn-group">
                                <button class="btn btn-outline-light btn-sm" onclick="refreshTenders()">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                                <button class="btn btn-outline-light btn-sm" onclick="exportTenders()">
                                    <i class="fas fa-download"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if (isset($tenders) && !empty($tenders)): ?>
                        <!-- Desktop View -->
                        <div class="d-none d-md-block">
                            <div class="table-responsive">
                                <table id="tenderTable" class="table table-modern mb-0">
                                    <thead>
                                        <tr>
                                            <th><i class="fas fa-file-contract mr-1"></i> Tender & Judul</th>
                                            <th><i class="fas fa-tags mr-1"></i> Kategori</th>
                                            <th><i class="fas fa-flag mr-1"></i> Status</th>
                                            <th><i class="fas fa-clock mr-1"></i> Deadline</th>
                                            <th><i class="fas fa-cogs mr-1"></i> Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tenders as $tender): ?>
                                            <tr>
                                                <td>
                                                    <div>
                                                        <div class="tender-number"><?= isset($tender->tender_number) ? $tender->tender_number : 'N/A' ?></div>
                                                        <div class="tender-title"><?= isset($tender->title) ? $tender->title : 'No Title' ?></div>
                                                        <small class="text-muted">
                                                            <i class="fas fa-calendar mr-1"></i>
                                                            Dibuat: <?= isset($tender->created_at) ? date('d M Y', strtotime($tender->created_at)) : '-' ?>
                                                        </small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-modern badge-primary-modern">
                                                        <i class="fas fa-tag"></i>
                                                        <?= isset($tender->jenis_pengadaan) ? ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan)) : 'N/A' ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if (isset($tender->status)): ?>
                                                        <?php if ($tender->status == 'published'): ?>
                                                            <span class="badge badge-modern badge-primary-modern">
                                                                <i class="fas fa-megaphone"></i> Dipublikasi
                                                            </span>
                                                        <?php elseif ($tender->status == 'submission_open'): ?>
                                                            <span class="badge badge-modern badge-success-modern">
                                                                <i class="fas fa-door-open"></i> Buka Penawaran
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge badge-modern badge-secondary-modern"><?= ucfirst($tender->status) ?></span>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="badge badge-modern badge-secondary-modern">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (isset($tender->submission_deadline) && $tender->submission_deadline): ?>
                                                        <?php
                                                        $deadline = strtotime($tender->submission_deadline);
                                                        $now = time();
                                                        $diff_days = floor(($deadline - $now) / (24 * 60 * 60));
                                                        
                                                        if ($diff_days < 0) {
                                                            echo '<span class="badge badge-modern badge-danger-modern"><i class="fas fa-times"></i>TUTUP</span>';
                                                        } elseif ($diff_days <= 3) {
                                                            echo '<span class="badge badge-modern badge-warning-modern deadline-urgent"><i class="fas fa-exclamation-triangle"></i>' . $diff_days . ' hari lagi</span>';
                                                        } else {
                                                            echo '<span class="badge badge-modern badge-success-modern"><i class="fas fa-check"></i>' . $diff_days . ' hari lagi</span>';
                                                        }
                                                        echo '<br><small class="text-muted">' . date('d/m/Y H:i', $deadline) . '</small>';
                                                        ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="btn-group-modern">
                                                        <a href="<?= base_url('public_tender/detail/' . (isset($tender->id_tender) ? $tender->id_tender : '0')) ?>" 
                                                           class="btn btn-info-modern btn-sm">
                                                            <i class="fas fa-eye"></i> Detail
                                                        </a>
                                                        <?php if (isset($tender->has_documents) && $tender->has_documents): ?>
                                                            <a href="<?= base_url('public_tender/download_documents/' . (isset($tender->id_tender) ? $tender->id_tender : '0')) ?>" 
                                                               class="btn btn-success-modern btn-sm">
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
                        </div>

                        <!-- Mobile Card View -->
                        <div class="d-md-none p-3">
                            <?php foreach ($tenders as $tender): ?>
                                <div class="tender-card">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="tender-number"><?= isset($tender->tender_number) ? $tender->tender_number : 'N/A' ?></div>
                                        <?php if (isset($tender->status)): ?>
                                            <?php if ($tender->status == 'published'): ?>
                                                <span class="badge badge-modern badge-primary-modern">Dipublikasi</span>
                                            <?php elseif ($tender->status == 'submission_open'): ?>
                                                <span class="badge badge-modern badge-success-modern">Buka Penawaran</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="tender-title mb-2"><?= isset($tender->title) ? $tender->title : 'No Title' ?></div>
                                    <div class="mb-2">
                                        <span class="badge badge-modern badge-primary-modern mr-2">
                                            <?= isset($tender->jenis_pengadaan) ? ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan)) : 'N/A' ?>
                                        </span>
                                        <?php if (isset($tender->submission_deadline) && $tender->submission_deadline): ?>
                                            <?php
                                            $deadline = strtotime($tender->submission_deadline);
                                            $now = time();
                                            $diff_days = floor(($deadline - $now) / (24 * 60 * 60));
                                            
                                            if ($diff_days < 0) {
                                                echo '<span class="badge badge-modern badge-danger-modern">TUTUP</span>';
                                            } elseif ($diff_days <= 3) {
                                                echo '<span class="badge badge-modern badge-warning-modern">' . $diff_days . ' hari lagi</span>';
                                            } else {
                                                echo '<span class="badge badge-modern badge-success-modern">' . $diff_days . ' hari lagi</span>';
                                            }
                                            ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <?= isset($tender->submission_deadline) ? date('d/m/Y H:i', strtotime($tender->submission_deadline)) : '-' ?>
                                        </small>
                                        <div class="btn-group-modern">
                                            <a href="<?= base_url('public_tender/detail/' . (isset($tender->id_tender) ? $tender->id_tender : '0')) ?>" 
                                               class="btn btn-info-modern btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if (isset($tender->has_documents) && $tender->has_documents): ?>
                                                <a href="<?= base_url('public_tender/download_documents/' . (isset($tender->id_tender) ? $tender->id_tender : '0')) ?>" 
                                                   class="btn btn-success-modern btn-sm">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-inbox" style="font-size: 4rem; color: #e2e8f0;"></i>
                            </div>
                            <h5 class="text-muted mb-3">Belum Ada Tender Aktif</h5>
                            <p class="text-muted mb-4">
                                Saat ini belum ada tender yang tersedia. Silahkan periksa kembali secara berkala 
                                atau hubungi tim procurement untuk informasi lebih lanjut.
                            </p>
                            <div>
                                <button class="btn btn-primary-modern mr-2" onclick="refreshTenders()">
                                    <i class="fas fa-sync-alt mr-2"></i> Refresh
                                </button>
                                <a href="<?= base_url('vendors/register') ?>" class="btn btn-secondary-modern">
                                    <i class="fas fa-user-plus mr-2"></i> Daftar Vendor
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Info Section -->
    <section class="info-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="font-weight-bold mb-3">Mulai Perjalanan Bisnis Anda</h2>
                <p class="text-muted lead">Bergabunglah dengan ribuan vendor terpercaya dan raih peluang bisnis terbaik</p>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="info-card">
                        <div class="info-icon primary">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h5 class="font-weight-bold mb-3">Registrasi Mudah</h5>
                        <p class="text-muted mb-4">
                            Proses pendaftaran vendor yang cepat dan mudah. Verifikasi instan untuk akses penuh ke platform tender.
                        </p>
                        <a href="<?= base_url('vendors/register') ?>" class="btn btn-primary-modern">
                            <i class="fas fa-rocket mr-2"></i> Daftar Sekarang
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="info-card">
                        <div class="info-icon success">
                            <i class="fas fa-file-download"></i>
                        </div>
                        <h5 class="font-weight-bold mb-3">Akses Dokumen Lengkap</h5>
                        <p class="text-muted mb-4">
                            Download dokumen tender meliputi spesifikasi teknis, syarat ketentuan, dan formulir penawaran secara gratis.
                        </p>
                        <a href="#tender-list" class="btn btn-success-modern">
                            <i class="fas fa-download mr-2"></i> Lihat Dokumen
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="info-card">
                        <div class="info-icon info">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h5 class="font-weight-bold mb-3">Support 24/7</h5>
                        <p class="text-muted mb-4">
                            Tim support profesional siap membantu proses tender, persyaratan vendor, dan pertanyaan teknis kapan saja.
                        </p>
                        <a href="mailto:procurement@company.com" class="btn btn-info-modern">
                            <i class="fas fa-envelope mr-2"></i> Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Footer -->
    <footer class="footer-modern">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">
                        <i class="fas fa-copyright mr-1"></i>
                        <?= date('Y') ?> Portal Tender Publik. Semua hak dilindungi.
                    </p>
                </div>
                <div class="col-md-6 text-md-right">
                    <p class="mb-0">
                        <i class="fas fa-code mr-1"></i>
                        E-Procurement System v2.0
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?= base_url('templates/') ?>assets/js/jquery.min.js"></script>
    <script src="<?= base_url('templates/') ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('templates/') ?>assets/libs/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('templates/') ?>assets/libs/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url('templates/') ?>assets/libs/datatables/responsive.bootstrap4.min.js"></script>
    <script src="<?= base_url('templates/') ?>assets/js/app.min.js"></script>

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
                    "order": [[3, 'asc']], // Order by deadline
                    "columnDefs": [
                        { "orderable": false, "targets": 4 } // Disable ordering on action column
                    ]
                });
            }

            // Smooth scroll for anchor links
            $('a[href^="#"]').on('click', function(e) {
                e.preventDefault();
                var target = $($(this).attr('href'));
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 80
                    }, 500);
                }
            });

            // Animated counters for statistics
            $('.stat-number[data-target]').each(function() {
                var $this = $(this);
                var target = parseInt($this.data('target'));
                var current = 0;
                var increment = target / 50;
                var timer = setInterval(function() {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    $this.text(Math.floor(current).toLocaleString());
                }, 40);
            });

            // Auto-refresh countdown for deadlines
            setInterval(function() {
                updateDeadlineCountdowns();
            }, 60000); // Update every minute

            // Search functionality
            $('#search').on('keyup', function(e) {
                if (e.keyCode === 13) { // Enter key
                    $('#filterForm').submit();
                }
            });
        });

        // Refresh tenders function
        function refreshTenders() {
            var btn = $('[onclick="refreshTenders()"]');
            btn.html('<div class="loading-spinner"></div>');
            location.reload();
        }

        // Export tenders function
        function exportTenders() {
            // Implementation for export functionality
            alert('Fitur export akan segera tersedia!');
        }

        // Update deadline countdowns
        function updateDeadlineCountdowns() {
            $('.deadline-urgent').each(function() {
                // Add logic to update countdown in real-time
            });
        }

        // Add loading states for buttons
        $('form').on('submit', function() {
            $(this).find('button[type="submit"]').prop('disabled', true).html(
                '<div class="loading-spinner mr-2"></div>Mencari...'
            );
        });

        // Lazy loading for images (if any added later)
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    </script>
</body>
</html>