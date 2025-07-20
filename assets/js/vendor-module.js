/**
 * Vendor Module - JavaScript untuk manajemen vendor
 * File: vendor-module.js
 */

var VendorModule = (function() {
    'use strict';

    // Private variables
    var config = {
        baseUrl: window.APP_BASE_URL || '/',
        debug: false,
        table: null,
        endpoints: {
            ajax_list: 'daftar_vendor/ajax_list',
            get_by_id: 'daftar_vendor/get_by_id/',
            get_documents: 'daftar_vendor/get_vendor_documents/',
            approve: 'daftar_vendor/approve_vendor/',
            reject: 'daftar_vendor/reject_vendor/',
            download_doc: 'daftar_vendor/download_document/'
        }
    };

    // Private methods
    function log(message) {
        if (config.debug) {
            console.log('[VendorModule] ' + message);
        }
    }

    function showAlert(type, message) {
        var alertClass = 'alert-' + type;
        var alert = '<div class="alert ' + alertClass + ' alert-dismissible fade show alert-message" role="alert">' +
                   '<strong>' + (type === 'success' ? 'Success!' : 'Error!') + '</strong> ' + message +
                   '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                   '<span aria-hidden="true">&times;</span>' +
                   '</button>' +
                   '</div>';
        
        // Remove existing alerts
        $('.alert-message').remove();
        
        // Add new alert at the top of the page
        $('body').prepend(alert);
        
        // Auto hide success alerts after 5 seconds
        if (type === 'success') {
            setTimeout(function() {
                $('.alert-success').fadeOut();
            }, 5000);
        }
    }

    function initDataTable() {
        if ($.fn.DataTable.isDataTable('#table')) {
            $('#table').DataTable().destroy();
        }

        config.table = $('#table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            ajax: {
                url: config.baseUrl + config.endpoints.ajax_list,
                type: 'POST',
                beforeSend: function() {
                    log('AJAX URL: ' + config.baseUrl + config.endpoints.ajax_list);
                    log('Making AJAX request...');
                },
                data: function(d) {
                    d.status = $('#filter_status').val();
                },
                dataSrc: function(json) {
                    if (json.error) {
                        showAlert('danger', json.error);
                        return [];
                    }
                    return json.data;
                },
                error: function(xhr, error, thrown) {
                    log('DataTable Ajax Error: ' + error);
                    log('Response: ' + xhr.responseText);
                    showAlert('danger', 'Gagal memuat data vendor. Silakan refresh halaman. Error: ' + error);
                }
            },
            columns: [
                { data: 0, title: 'No', orderable: false, searchable: false, className: 'text-center', width: '5%' },
                { data: 1, title: 'Action', orderable: false, searchable: false, className: 'text-center', width: '15%' },
                { data: 2, title: 'Status', orderable: false, searchable: false, className: 'text-center', width: '10%' },
                { data: 3, title: 'Vendor', orderable: true, searchable: true, width: '20%' },
                { data: 4, title: 'Jenis Vendor', orderable: true, searchable: true, width: '15%' },
                { data: 5, title: 'Tanggal Bergabung', orderable: true, searchable: false, className: 'text-center', width: '12%' },
                { data: 6, title: 'Kontak', orderable: false, searchable: true, width: '15%' },
                { data: 7, title: 'Catatan', orderable: false, searchable: false, width: '8%' }
            ],
            order: [[5, 'desc']],
            language: {
                processing: 'Memuat data...',
                search: 'Pencarian:',
                lengthMenu: 'Tampilkan _MENU_ data per halaman',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
                infoFiltered: '(difilter dari _MAX_ total data)',
                loadingRecords: 'Memuat data...',
                zeroRecords: 'Tidak ada data yang ditemukan',
                emptyTable: 'Tidak ada data vendor',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        log('DataTable initialized');
    }

    function bindEvents() {
        // Reload button
        $('#reload').on('click', function() {
            log('Reloading table...');
            if (config.table) {
                config.table.ajax.reload();
            }
        });

        // Filter button
        $('#btn-filter').on('click', function() {
            log('Applying filter...');
            if (config.table) {
                config.table.ajax.reload();
            }
        });

        // Reset filter button
        $('#reset').on('click', function() {
            log('Resetting filter...');
            $('#filter_status').val('').trigger('change');
            if (config.table) {
                config.table.ajax.reload();
            }
        });

        // Filter on status change
        $('#filter_status').on('change', function() {
            if (config.table) {
                config.table.ajax.reload();
            }
        });

        log('Events bound');
    }

    // Public methods
    return {
        init: function(options) {
            // Merge options with config
            if (options) {
                $.extend(true, config, options);
            }

            log('Initializing VendorModule...');
            log('Config: ' + JSON.stringify(config));

            // Initialize components
            initDataTable();
            bindEvents();

            log('VendorModule initialized successfully');
        },

        reload: function() {
            if (config.table) {
                config.table.ajax.reload();
            }
        },

        getConfig: function() {
            return config;
        }
    };
})();

// Global functions untuk dipanggil dari DataTable actions
function view_vendor(id) {
    if (typeof VendorModule === 'undefined') {
        console.error('VendorModule not initialized');
        return;
    }

    var config = VendorModule.getConfig();
    
    // Show loading
    $('#modal-loading').show();
    $('#modal-content').hide();
    $('#modalViewVendor').modal('show');

    $.ajax({
        url: config.baseUrl + config.endpoints.get_by_id + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                var vendor = response.data;
                
                // Fill vendor info
                $('#dtl_company_name').text(vendor.company_name || '-');
                $('#dtl_email').text(vendor.email || '-');
                $('#dtl_contact_person').text(vendor.contact_person || '-');
                $('#dtl_phone').text(vendor.phone || '-');
                $('#dtl_business_category').text(vendor.business_category || '-');
                $('#dtl_address').text(vendor.address || '-');
                $('#dtl_npwp').text(vendor.npwp || '-');
                $('#dtl_business_license').text(vendor.business_license || '-');
                $('#dtl_website').text(vendor.website || '-');
                $('#dtl_created_at').text(vendor.created_at ? new Date(vendor.created_at).toLocaleDateString('id-ID') : '-');

                // Status badge
                var statusBadge = '';
                switch(vendor.registration_status) {
                    case 'pending':
                        statusBadge = '<span class="badge badge-warning">Pending</span>';
                        break;
                    case 'active':
                        statusBadge = '<span class="badge badge-success">Active</span>';
                        break;
                    case 'rejected':
                        statusBadge = '<span class="badge badge-danger">Rejected</span>';
                        break;
                    case 'suspended':
                        statusBadge = '<span class="badge badge-dark">Suspended</span>';
                        break;
                    default:
                        statusBadge = '<span class="badge badge-info">New</span>';
                }
                $('#dtl_status').html(statusBadge);

                // Show/hide action buttons based on status
                if (vendor.registration_status === 'pending') {
                    $('#btnApproveModal').show().data('vendor-id', id);
                    $('#btnRejectModal').show().data('vendor-id', id);
                } else {
                    $('#btnApproveModal').hide();
                    $('#btnRejectModal').hide();
                }

                // Load documents
                loadVendorDocuments(id);

                // Hide loading, show content
                $('#modal-loading').hide();
                $('#modal-content').show();
            } else {
                $('#modal-loading').hide();
                $('#modalViewVendor').modal('hide');
                showAlert('danger', response.message || 'Gagal memuat data vendor');
            }
        },
        error: function(xhr, status, error) {
            $('#modal-loading').hide();
            $('#modalViewVendor').modal('hide');
            showAlert('danger', 'Terjadi kesalahan saat memuat data vendor');
            console.error('Error loading vendor:', error);
        }
    });
}

function loadVendorDocuments(vendorId) {
    var config = VendorModule.getConfig();
    
    $('#docs-loading').show();
    $('#docs-container').html('<div class="alert alert-info"><i class="fas fa-info-circle"></i> Memuat dokumen...</div>');

    $.ajax({
        url: config.baseUrl + config.endpoints.get_documents + vendorId,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            $('#docs-loading').hide();
            
            if (response.status === 'success') {
                var documents = response.data;
                var count = response.count || 0;
                
                // Update docs count badge
                $('#docs-count-badge').text(count);
                
                if (count > 0) {
                    var html = '<div class="row">';
                    
                    documents.forEach(function(doc) {
                        var fileIcon = getFileIcon(doc.file_path);
                        var fileSize = doc.file_size ? formatFileSize(doc.file_size) : '-';
                        
                        html += '<div class="col-md-6 mb-3">';
                        html += '<div class="card">';
                        html += '<div class="card-body">';
                        html += '<div class="d-flex align-items-center">';
                        html += '<div class="file-icon mr-3">';
                        html += '<i class="' + fileIcon + ' fa-2x text-primary"></i>';
                        html += '</div>';
                        html += '<div class="flex-grow-1">';
                        html += '<h6 class="card-title mb-1">' + (doc.document_type || 'Document') + '</h6>';
                        html += '<p class="card-text file-meta text-muted mb-2">';
                        html += 'Size: ' + fileSize + ' | ';
                        html += 'Upload: ' + (doc.created_at ? new Date(doc.created_at).toLocaleDateString('id-ID') : '-');
                        html += '</p>';
                        html += '<div class="file-actions">';
                        html += '<a href="' + config.baseUrl + 'daftar_vendor/download_document/' + doc.id_document + '" ';
                        html += 'class="btn btn-sm btn-outline-primary" target="_blank">';
                        html += '<i class="fas fa-download"></i> Download';
                        html += '</a>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                    });
                    
                    html += '</div>';
                    $('#docs-container').html(html);
                } else {
                    $('#docs-container').html('<div class="alert alert-info"><i class="fas fa-info-circle"></i> Tidak ada dokumen yang diupload.</div>');
                }
            } else {
                $('#docs-container').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Gagal memuat dokumen.</div>');
            }
        },
        error: function(xhr, status, error) {
            $('#docs-loading').hide();
            $('#docs-container').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan saat memuat dokumen.</div>');
            console.error('Error loading documents:', error);
        }
    });
}

function approve_vendor(id) {
        Swal.fire({
            title: 'Konfirmasi Approval',
            text: 'Apakah Anda yakin ingin menyetujui vendor ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-check"></i> Ya, Setujui',
            cancelButtonText: '<i class="fas fa-times"></i> Batal',
            reverseButtons: true
        }).then((result) => {
            // Support both old and new SweetAlert2 versions
            if (result.value === true || result.isConfirmed) {
                var config = VendorModule.getConfig();
                
                // Show loading
                Swal.fire({
                title: 'Memproses...',
                text: 'Mohon tunggu sebentar',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            
            $.ajax({
                url: config.baseUrl + config.endpoints.approve + id,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response.message || 'Vendor berhasil disetujui',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                        VendorModule.reload();
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: response.message || 'Gagal menyetujui vendor',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat menyetujui vendor',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                    console.error('Error approving vendor:', error);
                }
            });
            } // End if (result.isConfirmed)
        });
}

function reject_vendor(id) {
    Swal.fire({
            title: 'Konfirmasi Penolakan',
            text: 'Apakah Anda yakin ingin menolak vendor ini?',
            icon: 'warning',
            input: 'textarea',
            inputLabel: 'Alasan Penolakan',
            inputPlaceholder: 'Masukkan alasan penolakan vendor...',
            inputAttributes: {
                'aria-label': 'Masukkan alasan penolakan'
            },
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-times"></i> Ya, Tolak',
            cancelButtonText: '<i class="fas fa-arrow-left"></i> Batal',
            reverseButtons: true,
            inputValidator: (value) => {
                if (!value || value.trim() === '') {
                    return 'Alasan penolakan harus diisi!';
                }
                if (value.trim().length < 10) {
                    return 'Alasan penolakan minimal 10 karakter!';
                }
            }
        }).then((result) => {
            // Support both old and new SweetAlert2 versions
            if ((result.value && result.value !== '') || (result.isConfirmed && result.value)) {
                var config = VendorModule.getConfig();
                
                // Show loading
                Swal.fire({
                title: 'Memproses...',
                text: 'Mohon tunggu sebentar',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            
            $.ajax({
                url: config.baseUrl + config.endpoints.reject + id,
                type: 'POST',
                data: {
                    rejection_reason: result.value.trim()
                },
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response.message || 'Vendor berhasil ditolak',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                        VendorModule.reload();
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: response.message || 'Gagal menolak vendor',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat menolak vendor',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                    console.error('Error rejecting vendor:', error);
                }
            });
            } // End if (result.isConfirmed)
        });
}

// Helper functions
function getFileIcon(filePath) {
    var extension = filePath.split('.').pop().toLowerCase();
    
    switch(extension) {
        case 'pdf':
            return 'fas fa-file-pdf';
        case 'doc':
        case 'docx':
            return 'fas fa-file-word';
        case 'xls':
        case 'xlsx':
            return 'fas fa-file-excel';
        case 'jpg':
        case 'jpeg':
        case 'png':
        case 'gif':
            return 'fas fa-file-image';
        case 'zip':
        case 'rar':
            return 'fas fa-file-archive';
        default:
            return 'fas fa-file';
    }
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    var k = 1024;
    var sizes = ['Bytes', 'KB', 'MB', 'GB'];
    var i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Modal action button handlers
$(document).ready(function() {
    // Approve button in modal
    $('#btnApproveModal').on('click', function() {
        var vendorId = $(this).data('vendor-id');
        if (vendorId) {
            approve_vendor(vendorId);
            $('#modalViewVendor').modal('hide');
        }
    });

    // Reject button in modal
    $('#btnRejectModal').on('click', function() {
        var vendorId = $(this).data('vendor-id');
        if (vendorId) {
            reject_vendor(vendorId);
            $('#modalViewVendor').modal('hide');
        }
    });
});