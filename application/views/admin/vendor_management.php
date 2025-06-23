<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | Admin Panel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <style>
        .stats-card {
            border-radius: 10px;
            transition: transform 0.2s;
        }
        .stats-card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-3"><i class="fas fa-building"></i> <?= $title ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Manajemen Vendor</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Pending</h5>
                                <h2><?= isset($vendor_stats['status_counts']) ? count(array_filter($vendor_stats['status_counts'], function($item) { return $item->registration_status == 'pending'; })) : 0 ?></h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Active</h5>
                                <h2><?= isset($vendor_stats['status_counts']) ? count(array_filter($vendor_stats['status_counts'], function($item) { return $item->registration_status == 'active'; })) : 0 ?></h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Rejected</h5>
                                <h2><?= isset($vendor_stats['status_counts']) ? count(array_filter($vendor_stats['status_counts'], function($item) { return $item->registration_status == 'rejected'; })) : 0 ?></h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-times-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5>Total</h5>
                                <h2><?= isset($vendor_stats['total_vendors']) ? $vendor_stats['total_vendors'] : 0 ?></h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-building fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Quick Actions</h5>
                        <div class="btn-group" role="group">
                            <a href="<?= base_url('admin_vendor/pending_list') ?>" class="btn btn-warning">
                                <i class="fas fa-clock"></i> Pending Approval
                            </a>
                            <a href="<?= base_url('vendor/register') ?>" class="btn btn-primary" target="_blank">
                                <i class="fas fa-plus"></i> Preview Registration Form
                            </a>
                            <button type="button" class="btn btn-info" onclick="refreshTable()">
                                <i class="fas fa-sync"></i> Refresh Data
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vendor List Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list"></i> Daftar Vendor
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="vendorTable" class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>User ID</th>
                                        <th>Nama Perusahaan</th>
                                        <th>Contact Person</th>
                                        <th>Email</th>
                                        <th>Kategori Bisnis</th>
                                        <th>Status</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be loaded via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Tolak Vendor</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="rejectForm">
                    <div class="modal-body">
                        <input type="hidden" id="reject-vendor-id" name="vendor_id">
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" required 
                                placeholder="Jelaskan alasan penolakan registrasi vendor ini..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Tolak Vendor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        let vendorTable;

        $(document).ready(function() {
            // Initialize DataTable
            vendorTable = $('#vendorTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '<?= base_url("admin_vendor/ajax_list") ?>',
                    type: 'POST'
                },
                columns: [
                    { data: 0, orderable: false, searchable: false }, // No
                    { data: 1 }, // User ID
                    { data: 2 }, // Company Name
                    { data: 3 }, // Contact Person
                    { data: 4 }, // Email
                    { data: 5 }, // Business Category
                    { data: 6, orderable: false }, // Status
                    { data: 7 }, // Created Date
                    { data: 8, orderable: false, searchable: false } // Actions
                ],
                order: [[7, 'desc']], // Order by created date
                pageLength: 25,
                language: {
                    processing: 'Memuat data...',
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data per halaman',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(difilter dari _MAX_ total data)',
                    paginate: {
                        first: 'Pertama',
                        last: 'Terakhir',
                        next: 'Selanjutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });

            // Reject form submission
            $('#rejectForm').on('submit', function(e) {
                e.preventDefault();
                
                const vendorId = $('#reject-vendor-id').val();
                const formData = $(this).serialize();

                $.ajax({
                    url: '<?= base_url("admin_vendor/reject") ?>/' + vendorId,
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        $('#rejectModal').modal('hide');
                        
                        if (response.status === 'success') {
                            alert('Vendor berhasil ditolak');
                            vendorTable.ajax.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Terjadi kesalahan sistem');
                    }
                });
            });
        });

        // Approve vendor function
        function approveVendor(vendorId) {
            if (confirm('Apakah Anda yakin ingin menyetujui vendor ini?')) {
                $.ajax({
                    url: '<?= base_url("admin_vendor/approve") ?>/' + vendorId,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            alert('Vendor berhasil disetujui');
                            vendorTable.ajax.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Terjadi kesalahan sistem');
                    }
                });
            }
        }

        // Reject vendor function
        function rejectVendor(vendorId) {
            $('#reject-vendor-id').val(vendorId);
            $('#rejection_reason').val('');
            $('#rejectModal').modal('show');
        }

        // Suspend vendor function
        function suspendVendor(vendorId) {
            if (confirm('Apakah Anda yakin ingin menangguhkan vendor ini?')) {
                // Implementation for suspend functionality
                alert('Fitur suspend akan segera tersedia');
            }
        }

        // Refresh table function
        function refreshTable() {
            vendorTable.ajax.reload();
        }
    </script>
</body>
</html>