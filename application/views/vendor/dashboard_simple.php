<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Dashboard Vendor - E-Procurement</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="E-Procurement System" name="description" />
    <meta content="BTM" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= base_url('templates/assets/images/favicon.ico') ?>">

    <!-- Bootstrap Css -->
    <link href="<?= base_url('templates/assets/css/bootstrap.min.css') ?>" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?= base_url('templates/assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?= base_url('templates/assets/css/app.min.css') ?>" id="app-style" rel="stylesheet" type="text/css" />
</head>

<body data-sidebar="dark">
    <!-- Begin page -->
    <div id="layout-wrapper">
        <!-- Header -->
        <header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box">
                        <a href="<?= base_url('vendors/dashboard') ?>" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="<?= base_url('templates/assets/images/logo.svg') ?>" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="<?= base_url('templates/assets/images/logo-dark.png') ?>" alt="" height="17">
                            </span>
                        </a>

                        <a href="<?= base_url('vendors/dashboard') ?>" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="<?= base_url('templates/assets/images/logo-light.svg') ?>" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="<?= base_url('templates/assets/images/logo-light.png') ?>" alt="" height="19">
                            </span>
                        </a>
                    </div>

                    <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect" id="vertical-menu-btn">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                </div>

                <div class="d-flex">
                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="rounded-circle header-profile-user" src="<?= base_url('templates/assets/images/default.jpg') ?>"
                                alt="Header Avatar">
                            <span class="d-none d-xl-inline-block ms-1" key="t-henry"><?= isset($vendor->contact_person) ? $vendor->contact_person : 'Vendor' ?></span>
                            <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a class="dropdown-item" href="<?= base_url('vendors/profile') ?>"><i class="bx bx-user font-size-16 align-middle me-1"></i> <span key="t-profile">Profile</span></a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="bx bx-power-off font-size-16 align-middle me-1 text-danger"></i> <span key="t-logout">Logout</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Sidebar -->
        <div class="vertical-menu">
            <div data-simplebar class="h-100">
                <div id="sidebar-menu">
                    <ul class="metismenu list-unstyled" id="side-menu">
                        <li class="menu-title" key="t-menu">Menu</li>

                        <li>
                            <a href="<?= base_url('vendors/dashboard') ?>" class="waves-effect">
                                <i class="bx bx-home-circle"></i>
                                <span key="t-dashboard">Dashboard</span>
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('vendors/tender') ?>" class="waves-effect">
                                <i class="bx bx-receipt"></i>
                                <span key="t-tender">Tender</span>
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('vendors/quotation') ?>" class="waves-effect">
                                <i class="bx bx-file"></i>
                                <span key="t-quotation">Quotation</span>
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('vendors/profile') ?>" class="waves-effect">
                                <i class="bx bx-user-circle"></i>
                                <span key="t-profile">Profile</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0 font-size-18">Dashboard Vendor</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <!-- Registration Status Alert -->
                    <?php if (isset($registration_pending) && $registration_pending): ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <i class="mdi mdi-alert-outline me-2"></i>
                                <strong>Registrasi Pending!</strong> 
                                Status registrasi Anda: <strong><?= ucfirst($registration_status ?? 'pending') ?></strong>
                                <?php if (!empty($rejection_reason)): ?>
                                    <br><small>Alasan: <?= html_escape($rejection_reason) ?></small>
                                <?php endif; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Statistics Cards -->
                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-1 overflow-hidden">
                                            <p class="text-truncate font-size-14 mb-2">Total Proposals</p>
                                            <h4 class="mb-0"><?= isset($total_proposals) ? $total_proposals : 0 ?></h4>
                                        </div>
                                        <div class="text-primary">
                                            <i class="bx bx-file font-size-24"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-1 overflow-hidden">
                                            <p class="text-truncate font-size-14 mb-2">Active Proposals</p>
                                            <h4 class="mb-0"><?= isset($active_proposals) ? $active_proposals : 0 ?></h4>
                                        </div>
                                        <div class="text-success">
                                            <i class="bx bx-check-circle font-size-24"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-1 overflow-hidden">
                                            <p class="text-truncate font-size-14 mb-2">Won Tenders</p>
                                            <h4 class="mb-0"><?= isset($won_tenders) ? $won_tenders : 0 ?></h4>
                                        </div>
                                        <div class="text-warning">
                                            <i class="bx bx-trophy font-size-24"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-1 overflow-hidden">
                                            <p class="text-truncate font-size-14 mb-2">Available Tenders</p>
                                            <h4 class="mb-0"><?= isset($available_tenders) ? $available_tenders : 0 ?></h4>
                                        </div>
                                        <div class="text-info">
                                            <i class="bx bx-receipt font-size-24"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Quick Actions</h4>
                                    <p class="card-title-desc">
                                        Akses cepat ke fitur-fitur utama vendor
                                    </p>
                                    
                                    <div class="row">
                                        <div class="col-lg-3 col-md-6">
                                            <div class="text-center">
                                                <a href="<?= base_url('vendors/tender') ?>" class="btn btn-primary btn-lg waves-effect waves-light mb-2">
                                                    <i class="bx bx-receipt font-size-18"></i>
                                                </a>
                                                <h5 class="font-size-15"><a href="<?= base_url('vendors/tender') ?>" class="text-dark">Lihat Tender</a></h5>
                                                <p class="text-muted">Jelajahi tender yang tersedia</p>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-md-6">
                                            <div class="text-center">
                                                <a href="<?= base_url('vendors/quotation') ?>" class="btn btn-success btn-lg waves-effect waves-light mb-2">
                                                    <i class="bx bx-file font-size-18"></i>
                                                </a>
                                                <h5 class="font-size-15"><a href="<?= base_url('vendors/quotation') ?>" class="text-dark">Quotation</a></h5>
                                                <p class="text-muted">Kelola penawaran Anda</p>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-md-6">
                                            <div class="text-center">
                                                <a href="<?= base_url('vendors/profile') ?>" class="btn btn-info btn-lg waves-effect waves-light mb-2">
                                                    <i class="bx bx-user-circle font-size-18"></i>
                                                </a>
                                                <h5 class="font-size-15"><a href="<?= base_url('vendors/profile') ?>" class="text-dark">Profile</a></h5>
                                                <p class="text-muted">Update informasi vendor</p>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-md-6">
                                            <div class="text-center">
                                                <a href="<?= base_url('public_tender') ?>" class="btn btn-warning btn-lg waves-effect waves-light mb-2">
                                                    <i class="bx bx-globe font-size-18"></i>
                                                </a>
                                                <h5 class="font-size-15"><a href="<?= base_url('public_tender') ?>" class="text-dark">Public Tender</a></h5>
                                                <p class="text-muted">Tender terbuka untuk umum</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activities -->
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Recent Proposals</h4>
                                    <p class="card-title-desc">
                                        Proposal terbaru yang Anda submit
                                    </p>
                                    
                                    <?php if (isset($my_recent_proposals) && !empty($my_recent_proposals)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-borderless table-centered mb-0">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Tender</th>
                                                        <th>Status</th>
                                                        <th>Tanggal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($my_recent_proposals as $proposal): ?>
                                                    <tr>
                                                        <td><?= html_escape($proposal->title ?? 'N/A') ?></td>
                                                        <td>
                                                            <span class="badge badge-pill badge-soft-success">
                                                                <?= ucfirst($proposal->status ?? 'submitted') ?>
                                                            </span>
                                                        </td>
                                                        <td><?= date('d M Y', strtotime($proposal->created_at ?? date('Y-m-d'))) ?></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-4">
                                            <i class="bx bx-file font-size-48 text-muted mb-3"></i>
                                            <p class="text-muted">Belum ada proposal yang disubmit</p>
                                            <a href="<?= base_url('vendors/tender') ?>" class="btn btn-primary btn-sm">Lihat Tender</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Available Tenders</h4>
                                    <p class="card-title-desc">
                                        Tender yang dapat Anda ikuti
                                    </p>
                                    
                                    <?php if (isset($available_tender_list) && !empty($available_tender_list)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-borderless table-centered mb-0">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Tender</th>
                                                        <th>Deadline</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($available_tender_list as $tender): ?>
                                                    <tr>
                                                        <td><?= html_escape($tender->title ?? 'N/A') ?></td>
                                                        <td>
                                                            <small class="text-muted">
                                                                <?= date('d M Y', strtotime($tender->submission_deadline ?? date('Y-m-d'))) ?>
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <a href="<?= base_url('vendors/tender/detail/' . ($tender->id_tender ?? '0')) ?>" 
                                                               class="btn btn-outline-primary btn-sm">Detail</a>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-4">
                                            <i class="bx bx-receipt font-size-48 text-muted mb-3"></i>
                                            <p class="text-muted">Tidak ada tender yang tersedia saat ini</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script> © E-Procurement BTM.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Dibuat dengan <i class="mdi mdi-heart text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="<?= base_url('templates/assets/libs/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('templates/assets/libs/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('templates/assets/libs/metismenu/metisMenu.min.js') ?>"></script>
    <script src="<?= base_url('templates/assets/libs/simplebar/simplebar.min.js') ?>"></script>
    <script src="<?= base_url('templates/assets/libs/node-waves/waves.min.js') ?>"></script>

    <!-- App js -->
    <script src="<?= base_url('templates/assets/js/app.js') ?>"></script>
</body>
</html>

<?php $this->load->view('templates/includes/footer') ?>