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

        <!-- Statistics Cards -->
        <div class="row">
            <?php if (isset($role_type) && $role_type == 'admin'): ?>
                <!-- ADMIN STATISTICS -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Total Users</h5>
                            <h3 class="text-primary"><?= isset($total_users) ? $total_users : 0 ?></h3>
                            <small class="text-muted">Pengguna sistem aktif</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Total Vendors</h5>
                            <h3 class="text-success"><?= isset($total_vendors) ? $total_vendors : 0 ?></h3>
                            <small class="text-muted">Vendor terdaftar</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Pending Vendors</h5>
                            <h3 class="text-warning"><?= isset($pending_vendors) ? $pending_vendors : 0 ?></h3>
                            <small class="text-muted">Menunggu persetujuan</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-muted">Active Tenders</h5>
                            <h3 class="text-info"><?= isset($active_tenders) ? $active_tenders : 0 ?></h3>
                            <small class="text-muted">Tender aktif</small>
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
        <!-- Recent Activities -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Recent Activities</h4>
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