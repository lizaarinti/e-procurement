<!-- File: views/admin/dashboard.php -->
<!-- MINIMAL VERSION - Tidak conflict dengan sidebar/template -->

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Admin</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-xl-5">
        <div class="row">
            <div class="col-md-12">
                <!-- Welcome Card - SAMA SEPERTI ORIGINAL -->
                <div class="card card-border">
                    <div class="card-header border-primary pb-0">
                        <div class="card-body text-center mt-2 mb-2">
                            <h4 class="page-title">Selamat Datang <span class="text-primary"><?= isset($app['nama']) ? $app['nama'] : 'User' ?>!</span></h4>
                            <span>Anda login sebagai</span><br><br>
                            <strong class="text-primary">
                                <?php
                                if (isset($app['nm_unit_level'])) {
                                    echo $app['nm_unit_level'] . ' ' . ($app['nm_unit_kerja_sub'] ?? '') . ' ' . ($app['nm_unit_usaha'] ?? '');
                                } else {
                                    echo 'Staff System';
                                }
                                ?>
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Statistics Cards -->
        <div class="row">
            <?php if (isset($role_type) && $role_type == 'admin'): ?>
                <!-- ADMIN COMPREHENSIVE STATISTICS -->
                
                <!-- Row 1: Core System Stats -->
                <div class="col-md-6">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Tenders</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($total_tenders) ? $total_tenders : 0 ?></div>
                                    <small class="text-muted">Semua tender di sistem</small>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-file-contract fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Tenders</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($active_tenders) ? $active_tenders : 0 ?></div>
                                    <small class="text-muted">Tender sedang berjalan</small>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-play-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 2: Quotation Stats -->
                <div class="col-md-6">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Quotations</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($total_quotations) ? $total_quotations : 0 ?></div>
                                    <small class="text-muted">Penawaran masuk</small>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Evaluation</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($pending_evaluations) ? $pending_evaluations : 0 ?></div>
                                    <small class="text-muted">Menunggu evaluasi</small>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 3: Vendor & System Stats -->
                <div class="col-md-6">
                    <div class="card border-left-secondary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Total Vendors</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($total_vendors) ? $total_vendors : 0 ?></div>
                                    <small class="text-muted">Vendor terdaftar</small>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-left-danger shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Pending Approvals</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($pending_vendors) ? $pending_vendors : 0 ?></div>
                                    <small class="text-muted">Vendor menunggu approval</small>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-check fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif (isset($role_type) && $role_type == 'pengaju'): ?>
                <!-- PENGAJU STATISTICS -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Total Pengajuan</h5>
                            <h3 class="text-primary"><?= isset($my_total_pengajuan) ? $my_total_pengajuan : 0 ?></h3>
                            <small class="text-muted">Pengajuan saya</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Pending Approval</h5>
                            <h3 class="text-warning"><?= isset($my_pending_pengajuan) ? $my_pending_pengajuan : 0 ?></h3>
                            <small class="text-muted">Menunggu persetujuan</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Disetujui</h5>
                            <h3 class="text-success"><?= isset($my_approved_pengajuan) ? $my_approved_pengajuan : 0 ?></h3>
                            <small class="text-muted">Pengajuan disetujui</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Tender Tersedia</h5>
                            <h3 class="text-info"><?= isset($available_tenders) ? $available_tenders : 0 ?></h3>
                            <small class="text-muted">Tender aktif</small>
                        </div>
                    </div>
                </div>

            <?php elseif (isset($role_type) && $role_type == 'staff'): ?>
                <!-- STAFF STATISTICS -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Assigned Reviews</h5>
                            <h3 class="text-primary"><?= isset($assigned_reviews) ? $assigned_reviews : 0 ?></h3>
                            <small class="text-muted">Task yang ditugaskan</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Completed</h5>
                            <h3 class="text-success"><?= isset($completed_reviews) ? $completed_reviews : 0 ?></h3>
                            <small class="text-muted">Review selesai</small>
                        </div>
                    </div>
                </div>

            <?php elseif (isset($role_type) && $role_type == 'vendor'): ?>
                <!-- VENDOR REGISTRATION STATUS CHECK -->
                <?php if (isset($registration_pending) && $registration_pending): ?>
                    <div class="col-md-12">
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <h4 class="alert-heading"><i class="fas fa-hourglass-half"></i> Akun Vendor Belum Disetujui</h4>
                            <p>Registrasi vendor Anda masih dalam status <strong><?= ucfirst($registration_status) ?></strong> dan sedang menunggu persetujuan dari admin.</p>
                            <hr>
                            <p class="mb-0">
                                <strong>Status:</strong> <?= ucfirst($registration_status) ?><br>
                                <?php if (!empty($rejection_reason)): ?>
                                    <strong>Alasan:</strong> <?= $rejection_reason ?><br>
                                <?php endif; ?>
                                <small class="text-muted">Silakan tunggu atau hubungi admin untuk informasi lebih lanjut.</small>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- VENDOR STATISTICS -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Total Proposals</h5>
                            <h3 class="text-primary"><?= isset($total_proposals) ? $total_proposals : 0 ?></h3>
                            <small class="text-muted">Proposal disubmit</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Won Tenders</h5>
                            <h3 class="text-success"><?= isset($won_tenders) ? $won_tenders : 0 ?></h3>
                            <small class="text-muted">Tender dimenangkan</small>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <!-- DEFAULT STATISTICS -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <h4>Dashboard E-Procurement</h4>
                            <p class="text-muted">Selamat datang di sistem E-Procurement</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-xl-7">
        <?php if (isset($role_type) && $role_type == 'admin'): ?>
            <!-- Admin Quick Actions -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="<?= base_url('admin_tender') ?>" class="btn btn-outline-primary btn-sm btn-block">
                                <i class="fas fa-file-contract"></i><br>Manage Tenders
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?= base_url('tender_evaluation') ?>" class="btn btn-outline-success btn-sm btn-block">
                                <i class="fas fa-chart-line"></i><br>Evaluations
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?= base_url('tender_negotiation') ?>" class="btn btn-outline-warning btn-sm btn-block">
                                <i class="fas fa-handshake"></i><br>Negotiations
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?= base_url('admin/vendor') ?>" class="btn btn-outline-info btn-sm btn-block">
                                <i class="fas fa-users"></i><br>Vendor Mgmt
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Urgent Action Items -->
            <?php if (isset($urgent_actions) && !empty($urgent_actions)): ?>
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="card-title mb-0"><i class="fas fa-exclamation-triangle"></i> Urgent Actions Required</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($urgent_actions as $action): ?>
                        <div class="alert alert-warning d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= $action['count'] ?></strong> <?= $action['title'] ?>
                                <br><small class="text-muted"><?= $action['description'] ?></small>
                            </div>
                            <a href="<?= base_url($action['url']) ?>" class="btn btn-warning btn-sm">
                                Action <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Deadline Monitoring -->
            <?php if (isset($deadline_alerts) && !empty($deadline_alerts)): ?>
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0"><i class="fas fa-clock"></i> Deadline Alerts</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tender</th>
                                    <th>Type</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($deadline_alerts as $alert): ?>
                                <tr class="<?= $alert['urgency_class'] ?>">
                                    <td>
                                        <strong><?= $alert['tender_number'] ?></strong>
                                        <br><small><?= character_limiter($alert['title'], 30) ?></small>
                                    </td>
                                    <td><span class="badge badge-info"><?= $alert['deadline_type'] ?></span></td>
                                    <td>
                                        <small><?= $alert['deadline_formatted'] ?></small>
                                        <br><span class="text-<?= $alert['urgency_color'] ?>"><?= $alert['time_remaining'] ?></span>
                                    </td>
                                    <td><span class="badge badge-<?= $alert['status_color'] ?>"><?= $alert['status'] ?></span></td>
                                    <td>
                                        <a href="<?= base_url('admin_tender/edit_deadline/' . $alert['id_tender']) ?>" 
                                           class="btn btn-warning btn-xs" title="Edit Deadline">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        <?php endif; ?>
        
        <!-- Recent Activities -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="fas fa-history"></i> Recent Activities</h4>
            </div>
            <div class="card-body">
                <?php if (isset($role_type) && $role_type == 'admin'): ?>
                    <!-- ADMIN RECENT ACTIVITIES -->
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Recent Vendor Registrations</h6>
                            <?php if (isset($recent_vendor_registrations) && !empty($recent_vendor_registrations)): ?>
                                <?php foreach ($recent_vendor_registrations as $vendor): ?>
                                    <div class="border-bottom pb-2 mb-2">
                                        <small class="text-muted"><?= date('d/m/Y', strtotime($vendor['created_at'] ?? date('Y-m-d'))) ?></small>
                                        <p class="mb-1"><?= $vendor['company_name'] ?? 'Vendor Company' ?></p>
                                        <span class="badge badge-<?= ($vendor['registration_status'] ?? 'pending') == 'pending' ? 'warning' : 'success' ?>">
                                            <?= ucfirst($vendor['registration_status'] ?? 'pending') ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">Tidak ada registrasi vendor terbaru</p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h6>Recent Pengajuan</h6>
                            <?php if (isset($recent_pengajuan) && !empty($recent_pengajuan)): ?>
                                <?php foreach ($recent_pengajuan as $pengajuan): ?>
                                    <div class="border-bottom pb-2 mb-2">
                                        <small class="text-muted"><?= date('d/m/Y', strtotime($pengajuan['created_at'] ?? date('Y-m-d'))) ?></small>
                                        <p class="mb-1"><?= $pengajuan['nama_barang'] ?? 'Pengajuan Item' ?></p>
                                        <span class="badge badge-<?= ($pengajuan['status'] ?? 'pending') == 'pending' ? 'warning' : 'success' ?>">
                                            <?= ucfirst($pengajuan['status'] ?? 'pending') ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">Tidak ada pengajuan terbaru</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Pending Actions -->
                    <?php if (isset($pending_approvals) && !empty($pending_approvals)): ?>
                        <div class="mt-4">
                            <h6>Pending Actions</h6>
                            <?php foreach ($pending_approvals as $action): ?>
                                <div class="alert alert-warning">
                                    <strong><?= $action['count'] ?></strong> <?= $action['title'] ?>
                                    <a href="<?= base_url($action['url']) ?>" class="btn btn-sm btn-outline-primary ml-2">
                                        Lihat <i class="mdi mdi-arrow-right"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                <?php elseif (isset($role_type) && $role_type == 'pengaju'): ?>
                    <!-- PENGAJU RECENT ACTIVITIES -->
                    <h6>Pengajuan Terbaru Saya</h6>
                    <?php if (isset($my_recent_pengajuan) && !empty($my_recent_pengajuan)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>No. Pengajuan</th>
                                        <th>Nama Barang</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($my_recent_pengajuan as $pengajuan): ?>
                                        <tr>
                                            <td><?= $pengajuan['pr_number'] ?? $pengajuan['no_pengajuan'] ?? 'N/A' ?></td>
                                            <td><?= $pengajuan['nama_barang'] ?? 'Item pengajuan' ?></td>
                                            <td>
                                                <span class="badge badge-<?= ($pengajuan['status'] ?? 'pending') == 'pending' ? 'warning' : 'success' ?>">
                                                    <?= ucfirst($pengajuan['status'] ?? 'pending') ?>
                                                </span>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($pengajuan['created_at'] ?? $pengajuan['document_date'] ?? date('Y-m-d'))) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <p class="text-muted">Belum ada pengajuan</p>
                            <a href="<?= base_url('pengajuan/create') ?>" class="btn btn-primary btn-sm">
                                <i class="mdi mdi-plus"></i> Buat Pengajuan Baru
                            </a>
                        </div>
                    <?php endif; ?>

                <?php elseif (isset($role_type) && $role_type == 'vendor'): ?>
                    <!-- VENDOR RECENT ACTIVITIES -->
                    <?php if (isset($registration_pending) && $registration_pending): ?>
                        <!-- Vendor belum disetujui -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle"></i> Akses Terbatas</h6>
                                    <p>Akun vendor Anda belum disetujui admin. Fitur tender dan proposal belum dapat diakses.</p>
                                    <p class="mb-0">
                                        <strong>Yang bisa dilakukan saat ini:</strong>
                                        <ul class="mb-0">
                                            <li>Melengkapi profil vendor</li>
                                            <li>Mengupload dokumen yang diperlukan</li>
                                            <li>Menunggu konfirmasi dari admin</li>
                                        </ul>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Vendor sudah disetujui -->
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Tender Yang Dimenangkan</h6>
                                <?php if (isset($my_won_tenders) && !empty($my_won_tenders)): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>No. Tender</th>
                                                    <th>Judul Tender</th>
                                                    <th>Nilai Menang</th>
                                                    <th>Tanggal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($my_won_tenders as $tender): ?>
                                                    <tr>
                                                        <td><?= $tender->tender_number ?? 'N/A' ?></td>
                                                        <td>
                                                            <small><?= character_limiter($tender->tender_title ?? 'Tender', 30) ?></small>
                                                        </td>
                                                        <td>
                                                            <strong class="text-success">
                                                                Rp <?= number_format($tender->total_price ?? 0, 0, ',', '.') ?>
                                                            </strong>
                                                        </td>
                                                    <td>
                                                        <small><?= date('d/m/Y', strtotime($tender->awarded_date ?? date('Y-m-d'))) ?></small>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center mt-2">
                                    <a href="<?= base_url('vendor_quotation') ?>" class="btn btn-outline-success btn-sm">
                                        Lihat Semua Quotation
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="mdi mdi-trophy text-muted" style="font-size: 48px;"></i>
                                    <p class="text-muted">Belum ada tender yang dimenangkan</p>
                                    <a href="<?= base_url('vendors/tender') ?>" class="btn btn-primary btn-sm">
                                        <i class="mdi mdi-eye"></i> Lihat Tender Tersedia
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6">
                            <h6>Tender Tersedia</h6>
                            <?php if (isset($available_tender_list) && !empty($available_tender_list)): ?>
                                <?php foreach (array_slice($available_tender_list, 0, 3) as $tender): ?>
                                    <div class="border-bottom pb-2 mb-2">
                                        <small class="text-muted">
                                            Deadline: <?= date('d/m/Y', strtotime($tender->submission_deadline ?? date('Y-m-d'))) ?>
                                        </small>
                                        <p class="mb-1">
                                            <a href="<?= base_url('vendors/tender/detail/' . $tender->id_tender) ?>">
                                                <?= character_limiter($tender->tender_title ?? 'Tender', 40) ?>
                                            </a>
                                        </p>
                                        <span class="badge badge-info"><?= $tender->jenis_pengadaan ?? 'Umum' ?></span>
                                        <span class="badge badge-success">
                                            Rp <?= number_format($tender->total_estimation ?? 0, 0, ',', '.') ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                                <div class="text-center mt-2">
                                    <a href="<?= base_url('vendors/tender') ?>" class="btn btn-outline-primary btn-sm">
                                        Lihat Semua Tender
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <p class="text-muted">Tidak ada tender tersedia saat ini</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; // End registration_pending check ?>

                <?php else: ?>
                    <!-- DEFAULT CONTENT -->
                    <div class="text-center">
                        <p>Selamat datang di sistem E-Procurement</p>
                        <div class="row">
                            <div class="col-md-4">
                                <p><i class="mdi mdi-file-document text-primary"></i> Purchase Request</p>
                            </div>
                            <div class="col-md-4">
                                <p><i class="mdi mdi-gavel text-success"></i> Tender Management</p>
                            </div>
                            <div class="col-md-4">
                                <p><i class="mdi mdi-chart-line text-info"></i> Reports</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<!-- Enhanced Dashboard CSS -->
<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.border-left-danger {
    border-left: 0.25rem solid #e74a3b !important;
}

.border-left-secondary {
    border-left: 0.25rem solid #858796 !important;
}

.text-xs {
    font-size: 0.7rem;
}

.text-gray-800 {
    color: #5a5c69 !important;
}

.text-gray-300 {
    color: #dddfeb !important;
}

.shadow {
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
}

.py-2 {
    padding-top: 0.5rem !important;
    padding-bottom: 0.5rem !important;
}

.no-gutters {
    margin-right: 0;
    margin-left: 0;
}

.no-gutters > .col,
.no-gutters > [class*="col-"] {
    padding-right: 0;
    padding-left: 0;
}

.btn-xs {
    padding: 0.125rem 0.25rem;
    font-size: 0.75rem;
    line-height: 1.5;
    border-radius: 0.15rem;
}

.card-border {
    border: 1px solid #e3e6f0;
}

.bg-gradient-primary {
    background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
}

.bg-gradient-success {
    background: linear-gradient(180deg, #1cc88a 10%, #13855c 100%);
}

.bg-gradient-info {
    background: linear-gradient(180deg, #36b9cc 10%, #258391 100%);
}

.bg-gradient-warning {
    background: linear-gradient(180deg, #f6c23e 10%, #dda20a 100%);
}

.bg-gradient-danger {
    background: linear-gradient(180deg, #e74a3b 10%, #be2617 100%);
}

.quick-action-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.2) !important;
    transition: all 0.3s;
}

.alert-compact {
    padding: 0.75rem 1rem;
    margin-bottom: 0.5rem;
}

.deadline-urgent {
    border-left: 4px solid #e74a3b;
}

.deadline-warning {
    border-left: 4px solid #f6c23e;
}

.deadline-normal {
    border-left: 4px solid #1cc88a;
}

.activity-item {
    border-bottom: 1px solid #e3e6f0;
    padding: 0.75rem 0;
}

.activity-item:last-child {
    border-bottom: none;
}

.stat-icon {
    opacity: 0.3;
}

@media (max-width: 768px) {
    .h5 {
        font-size: 1rem;
    }
    
    .quick-actions .btn {
        font-size: 0.75rem;
        padding: 0.5rem;
    }
}

.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    0% { opacity: 0; transform: translateY(10px); }
    100% { opacity: 1; transform: translateY(0); }
}

.refresh-btn {
    cursor: pointer;
    transition: transform 0.3s;
}

.refresh-btn:hover {
    transform: rotate(180deg);
}
</style>

<!-- Dashboard Auto-refresh Script -->
<script>
$(document).ready(function() {
    // Auto-refresh dashboard data every 5 minutes for admin
    <?php if (isset($role_type) && $role_type == 'admin'): ?>
    setInterval(function() {
        refreshDashboardStats();
    }, 300000); // 5 minutes
    <?php endif; ?>
    
    // Add fade-in animation to cards
    $('.card').addClass('fade-in');
    
    // Add hover effects to quick action buttons
    $('.btn-outline-primary, .btn-outline-success, .btn-outline-warning, .btn-outline-info').hover(
        function() {
            $(this).addClass('quick-action-card');
        },
        function() {
            $(this).removeClass('quick-action-card');
        }
    );
});

function refreshDashboardStats() {
    // Only refresh if page is visible
    if (document.hidden) return;
    
    $.ajax({
        url: '<?= base_url("dashboard/ajax_quotation_stats") ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // Update quotation stats
                updateStatCards(response.statistics);
                
                // Show refresh indicator
                showRefreshIndicator();
            }
        },
        error: function() {
            console.log('Dashboard refresh failed');
        }
    });
}

function updateStatCards(stats) {
    // Update stats cards with new data
    if (stats.total_quotations !== undefined) {
        $('.total-quotations-count').text(stats.total_quotations);
    }
    if (stats.pending_quotations !== undefined) {
        $('.pending-evaluations-count').text(stats.pending_quotations);
    }
}

function showRefreshIndicator() {
    // Show a subtle refresh indicator
    $('.refresh-indicator').show().fadeOut(2000);
}

// Manual refresh function
function manualRefresh() {
    $('.refresh-btn').addClass('fa-spin');
    refreshDashboardStats();
    setTimeout(function() {
        $('.refresh-btn').removeClass('fa-spin');
    }, 1000);
}
</script>